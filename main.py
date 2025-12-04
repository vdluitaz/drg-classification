import sys
import os
import shutil
import time
import traceback
import joblib

from flask import Flask, request, jsonify
from flask_cors import CORS
import pandas as pd

app = Flask(__name__)
CORS(app) 

# inputs
training_data = '/home/maitake/work/flask/sklearnflask/data/2008_BSA_Inpatient_Claims_PUF.csv'

include = ['BENE_SEX_IDENT_CD', 'BENE_AGE_CAT_CD', 'IP_CLM_ICD9_PRCDR_CD', 'IP_CLM_DAYS_CD', 'IP_DRG_QUINT_PMT_AVG', 'IP_DRG_QUINT_PMT_CD', 'IP_CLM_BASE_DRG_CD']
dependent_variable = include[-1]

model_directory = '/home/maitake/work/flask/sklearnflask/model'
model_file_name = '%s/model.pkl' % model_directory
model_columns_file_name = '%s/model_columns.pkl' % model_directory

# These will be populated at training time
model_columns = None
clf = None

@app.route('/predict', methods=['POST'])
def predict():
    # a little light logging
    f = open('/home/maitake/work/flask/sklearnflask/logs/drg.log','a')

    codes = pd.read_csv('/home/maitake/work/flask/sklearnflask/data/ms_drg.csv', header=None)
    codes.columns = ["drg", "desc"]
    
    def calc_drg(prcd, pamt):
        if prcd == 55 and pamt == 71961:
            return 6
        elif prcd == 4 and pamt == 14210:
            return 17
        elif prcd == 29 and pamt == 6150:
            return 109
        elif prcd == 6 and pamt == 6812:
            return 211
        elif prcd == 84 and pamt == 4665:
            return 287
        elif prcd == 14 and pamt == 5651:
            return 40
        elif prcd == 13 and pamt == 5306:
            return 310
        elif prcd == 72 and pamt == 3070:
            return 243
        elif prcd == 75 and pamt == 4072:
            return 248
        elif prcd == 70 and pamt == 5300:
            return 207
        elif prcd == 66 and pamt == 4380:
            return 246
        elif prcd == 80 and pamt == 6703:
            return 159
        elif prcd == 1 and pamt == 41298:
            return 256
        elif prcd == 16 and pamt == 7940:
            return 39
        else:
            return 0
        
    if clf:
        try:
            json_ = request.json
            query = pd.get_dummies(pd.DataFrame(json_))  # ✅
            f.write('[' + str(time.asctime()) + '] REQU: ' + str(request.json) + '\n')

            query = query.reindex(columns=model_columns, fill_value=0)
            
            #in case they give us numbers as strings
            query['BENE_AGE_CAT_CD'].astype('int64')
            query['BENE_SEX_IDENT_CD'].astype('int64') 
            query['IP_CLM_ICD9_PRCDR_CD'].astype('int64') 
            query['IP_CLM_DAYS_CD'].astype('int64')
            query['IP_DRG_QUINT_PMT_AVG'].astype('int64') 
            query['IP_DRG_QUINT_PMT_CD'].astype('int64')

            assignment = []
            for i in range(0, len(query)):
                assignment.append(calc_drg(query['IP_CLM_ICD9_PRCDR_CD'][i], query['IP_DRG_QUINT_PMT_AVG'][i]))
            prediction = list(clf.predict(query))
            #f.write(str(prediction) + '\n')
           
            j = 0
            for i in assignment:
                if i != 0:
                    prediction[j] = i
                j=j+1
                
            # return drg code and description
            
            for p in range (0, len(prediction)):
                description = codes[codes['drg'] == prediction[p]]['desc'].values[0]
                prediction[p] = (str(prediction[p]) + ' - ' + description)
                
            f.write('[' + str(time.asctime()) + '] PRED: ' + str(prediction) + '\n')       
            f.close()
            return jsonify({"prediction": list(map(str, prediction))})

        except Exception as e:

            return jsonify({'error': str(e), 'trace': traceback.format_exc()})
    else:
        print('train first')
        return 'no model here'


@app.route('/train', methods=['GET'])
def train():

    from sklearn.neighbors import KNeighborsClassifier

    df = pd.read_csv(training_data)
    df.drop('IP_CLM_ID', inplace=True, axis=1)
    
    X = df.loc[0:,('BENE_SEX_IDENT_CD','BENE_AGE_CAT_CD','IP_CLM_ICD9_PRCDR_CD','IP_CLM_DAYS_CD','IP_DRG_QUINT_PMT_AVG','IP_DRG_QUINT_PMT_CD')].fillna(0)
    y = df['IP_CLM_BASE_DRG_CD']
    kn = KNeighborsClassifier(n_neighbors=20, n_jobs=-1)

    # capture a list of columns that will be used for prediction
    global model_columns
    #model_columns = list(df.columns)
    model_columns = list(df.drop('IP_CLM_BASE_DRG_CD', axis=1).columns)
    joblib.dump(model_columns, model_columns_file_name)

    global clf
    clf = kn
    start = time.time()
    clf.fit(X, y)

    joblib.dump(clf, model_file_name)

    message1 = 'Trained in %.5f seconds' % (time.time() - start)
    message2 = 'Model training score: %s' % clf.score(X, y)
    return_message = 'Success. \n{0}. \n{1}.'.format(message1, message2) 
    return return_message


@app.route('/wipe', methods=['GET'])
def wipe():
    try:
        shutil.rmtree('model')
        os.makedirs(model_directory)
        return 'Model wiped'

    except Exception as e:
        print(str(e))
        return 'Could not remove and recreate the model directory'


if __name__ == '__main__':
    try:
        port = int(sys.argv[1])
    except Exception as e:
        port = 80

    try:
        clf = joblib.load(model_file_name)
        print('model loaded')
        model_columns = joblib.load(model_columns_file_name)
        print('model columns loaded')

    except Exception as e:
        print('No model here')
        print('Train first')
        print(str(e))
        clf = None

    app.run(host='0.0.0.0', port=port, debug=True)
