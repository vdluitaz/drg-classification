#!/bin/bash
#
# Start conda env
conda activate hhs-puf
# Starting API
python main.py 9999 &
sleep 2
#
# POST method predict
curl -d '[{"BENE_SEX_IDENT_CD": 2, "BENE_AGE_CAT_CD": 4, "IP_CLM_ICD9_PRCDR_CD": "31", "IP_CLM_DAYS_CD": 4, "IP_DRG_QUINT_PMT_AVG": 86240.00, "IP_DRG_QUINT_PMT_CD": 4},{"BENE_SEX_IDENT_CD": 1, "BENE_AGE_CAT_CD": 3, "IP_CLM_ICD9_PRCDR_CD": -1, "IP_CLM_DAYS_CD": 2, "IP_DRG_QUINT_PMT_AVG": 5234.00, "IP_DRG_QUINT_PMT_CD": 3}]' -H "Content-Type: application/json" -X POST http://localhost:9999/predict

curl -d '[{"BENE_SEX_IDENT_CD": 2, "BENE_AGE_CAT_CD": 5, "IP_CLM_ICD9_PRCDR_CD": 31,   "IP_CLM_DAYS_CD": 4, "IP_DRG_QUINT_PMT_AVG": 86240.00, "IP_DRG_QUINT_PMT_CD": 4}]' -H "Content-Type: application/json" -X POST http://localhost:9999/predict


# GET method wipe
curl -X GET http://localhost:9999/wipe && \
    echo -e "\n -> wipe OK"

# GET method train
curl -X GET http://localhost:9999/train && \
    echo -e "\n -> train OK"

# kill runing API
for i in $(ps -elf | grep "python main.py 9999" | grep -v grep | cut -d " " -f 4); do
    kill -9 $i
done
