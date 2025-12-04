# DRG Classification System

A machine learning system for predicting Medicare Diagnosis Related Group (DRG) codes based on patient and claim data using a K-Nearest Neighbors classifier.

## Overview

This system predicts DRG codes for Medicare inpatient claims using patient demographics, procedure codes, length of stay, and payment information. The model is trained on the 2008 BSA Inpatient Claims Public Use File from CMS.

## Features

- **Web Interface**: User-friendly HTML/JavaScript frontend with Pico CSS styling
- **REST API**: Flask-based API for programmatic access
- **ML Model**: K-Nearest Neighbors classifier (k=20) for DRG prediction
- **Real-time Prediction**: Instant DRG code and description lookup

## Setup

### Environment Setup
```bash
conda env create -f hhs-puf.yml
conda activate hhs-puf
```

### Dependencies
- scikit-learn
- Flask
- Flask-CORS
- pandas
- numpy
- joblib

## Running the Application

### Start the API Server
```bash
python main.py <port>
# Example: python main.py 9999
```

### Web Interface
Open `html/index.php` in your browser to access the DRG calculator interface.

## API Endpoints

### /predict (POST)
Predicts DRG codes given patient and claim data.

**Request Format:**
```json
[
    {
        "BENE_SEX_IDENT_CD": 2,
        "BENE_AGE_CAT_CD": 4,
        "IP_CLM_ICD9_PRCDR_CD": 31,
        "IP_CLM_DAYS_CD": 4,
        "IP_DRG_QUINT_PMT_AVG": 86240.00,
        "IP_DRG_QUINT_PMT_CD": 4
    }
]
```

**Response Format:**
```json
{
    "prediction": ["159 - OTHER BRONCHIAL/LUNG OPS"]
}
```

### /train (GET)
Trains or retrains the KNN model using the CMS claims dataset.

### /wipe (GET)
Removes the trained model and resets the system.

## Data Fields

- **BENE_SEX_IDENT_CD**: Patient gender (1=Male, 2=Female)
- **BENE_AGE_CAT_CD**: Age category (1=Under 65, 2=65-69, 3=70-74, 4=75-79, 5=80-84, 6=85+)
- **IP_CLM_ICD9_PRCDR_CD**: Primary ICD-9 procedure code
- **IP_CLM_DAYS_CD**: Length of stay category
- **IP_DRG_QUINT_PMT_AVG**: Average payment amount
- **IP_DRG_QUINT_PMT_CD**: Payment quintile

## Testing

Run the example commands:
```bash
bash examples.bash
```

## Data Source

- **Dataset**: 2008 BSA Inpatient Claims Public Use File
- **Provider**: Centers for Medicare & Medicaid Services (CMS)
- **License**: Public Use File

## Technology Stack

- **Backend**: Python, Flask, scikit-learn
- **Frontend**: HTML, JavaScript, Pico CSS
- **ML Algorithm**: K-Nearest Neighbors (k=20)
- **Data Processing**: pandas, numpy
