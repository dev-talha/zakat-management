#!/usr/bin/env python3
"""
Zakat ML Project - High-Performance Real-Time Inference Microservice (Compact 12-Feature Edition)
Author: Abu Talha (ID: 0322310105101021) - PUST CSE 16th Batch
Institution: Pundra University of Science & Technology, Bogura

Exposes HTTP API for Laravel 13 MLScoringService integration:
- GET  /health   -> Health check & active model version (v2.0.0-compact12)
- POST /predict  -> Predicts 0-100 Poverty Priority Score from 12-feature engineered vector
"""

import os
import time
import json
import joblib
import pandas as pd
from flask import Flask, request, jsonify

app = Flask(__name__)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_FILE = os.path.join(BASE_DIR, 'models', 'zakat_model.pkl')
METADATA_FILE = os.path.join(BASE_DIR, 'models', 'model_metadata.json')

COMPACT_12_FEATURES = [
    'Income_Coverage_Ratio',
    'Monthly_Deficit_BDT',
    'Per_Capita_Income_BDT',
    'Dependency_Ratio',
    'Medical_Cost_Burden_Ratio',
    'Unpayable_Debt_Ratio',
    'Accessible_Asset_Per_Person_BDT',
    'Food_Security_Status',
    'Living_Arrangement',
    'Has_Disability',
    'Has_Serious_Illness',
    'Debt_Repayment_Capacity'
]

model_pipeline = None
model_version = "v2.0.0-compact12"
features_list = COMPACT_12_FEATURES

def load_model():
    global model_pipeline, model_version, features_list
    try:
        if os.path.exists(MODEL_FILE):
            model_pipeline = joblib.load(MODEL_FILE)
            print(f"[ML Service] Loaded model pipeline from: {MODEL_FILE}")
        if os.path.exists(METADATA_FILE):
            with open(METADATA_FILE, 'r', encoding='utf-8') as f:
                meta = json.load(f)
                model_version = meta.get('model_version', model_version)
                features_list = meta.get('features', COMPACT_12_FEATURES)
    except Exception as e:
        print(f"[ML Service ERROR] Load error: {e}")

load_model()

@app.route('/health', methods=['GET'])
def health_check():
    return jsonify({
        'status': 'healthy' if model_pipeline is not None else 'degraded_no_model',
        'model_loaded': model_pipeline is not None,
        'model_version': model_version,
        'feature_architecture': 'compact_12_engineered_indicators',
        'feature_count': len(features_list),
        'timestamp': int(time.time()),
        'institution': 'PUST CSE 16th Batch - Abu Talha'
    }), 200

@app.route('/predict', methods=['POST'])
def predict():
    start_time = time.time()
    payload = request.get_json(silent=True)
    
    if not payload:
        return jsonify({'error': 'Invalid or empty JSON body', 'status': 'failed'}), 400

    feature_vector = payload.get('feature_vector')
    category = payload.get('category', 'fakir')

    if not feature_vector or not isinstance(feature_vector, dict):
        return jsonify({'error': 'Missing or invalid feature_vector object', 'status': 'failed'}), 422

    if model_pipeline is None:
        return jsonify({
            'error': 'ML model is not loaded in service memory',
            'status': 'fallback_recommended'
        }), 503

    try:
        # Prepare 12 compact indicators
        # Auto-compute ratios if missing in input but raw numbers exist
        tot_members = max(1, int(feature_vector.get('Total_Family_Members', 4)))
        earners = max(1, int(feature_vector.get('Number_of_Earning_Members', 1)))
        dependents = max(0, int(feature_vector.get('Number_of_Dependent_Members', tot_members - earners)))
        income = float(feature_vector.get('Family_Monthly_Income_BDT', 0.0))
        expense = float(feature_vector.get('Family_Monthly_Essential_Expense_BDT', 12000.0))
        assistance = float(feature_vector.get('Monthly_Assistance_Amount_BDT', 0.0))
        medical = float(feature_vector.get('Monthly_Medical_Cost_BDT', 500.0))
        unpayable = float(feature_vector.get('Net_Unpayable_Debt_BDT', 0.0))
        asset = float(feature_vector.get('Net_Assessable_Asset_BDT', 20000.0))

        cov_ratio = float(feature_vector.get('Income_Coverage_Ratio', round(income / max(1.0, expense), 4)))
        deficit = float(feature_vector.get('Monthly_Deficit_BDT', round(max(0.0, expense - (income + assistance)), 2)))
        per_capita = float(feature_vector.get('Per_Capita_Income_BDT', round(income / max(1, tot_members), 2)))
        dep_ratio = float(feature_vector.get('Dependency_Ratio', round(dependents / max(1.0, earners), 2)))
        med_burden = float(feature_vector.get('Medical_Cost_Burden_Ratio', round(medical / max(1.0, income), 4)))
        unpay_ratio = float(feature_vector.get('Unpayable_Debt_Ratio', round(unpayable / max(1.0, income * 12), 4)))
        asset_per_person = float(feature_vector.get('Accessible_Asset_Per_Person_BDT', round(asset / max(1, tot_members), 2)))

        food_sec = str(feature_vector.get('Food_Security_Status', 'enough'))
        living = str(feature_vector.get('Living_Arrangement', 'own_house'))
        disability = str(feature_vector.get('Has_Disability', 'no'))
        illness = str(feature_vector.get('Has_Serious_Illness', 'no'))
        repay_cap = str(feature_vector.get('Debt_Repayment_Capacity', 'unknown'))

        input_row = {
            'Income_Coverage_Ratio': cov_ratio,
            'Monthly_Deficit_BDT': deficit,
            'Per_Capita_Income_BDT': per_capita,
            'Dependency_Ratio': dep_ratio,
            'Medical_Cost_Burden_Ratio': med_burden,
            'Unpayable_Debt_Ratio': unpay_ratio,
            'Accessible_Asset_Per_Person_BDT': asset_per_person,
            'Food_Security_Status': food_sec,
            'Living_Arrangement': living,
            'Has_Disability': disability,
            'Has_Serious_Illness': illness,
            'Debt_Repayment_Capacity': repay_cap
        }

        df_input = pd.DataFrame([input_row])
        pred = model_pipeline.predict(df_input)
        raw_score = float(pred[0])
        score = float(max(0.0, min(100.0, round(raw_score, 2))))
        latency_ms = round((time.time() - start_time) * 1000, 2)

        return jsonify({
            'priority_score': score,
            'model_version': model_version,
            'feature_architecture': 'compact_12',
            'features_evaluated': len(input_row),
            'category': category,
            'inference_latency_ms': latency_ms,
            'status': 'success'
        }), 200

    except Exception as e:
        return jsonify({
            'error': str(e),
            'status': 'error',
            'message': 'Compact inference execution failed'
        }), 500

if __name__ == '__main__':
    port = int(os.environ.get('PORT', 8000))
    app.run(host='0.0.0.0', port=port, debug=False)
