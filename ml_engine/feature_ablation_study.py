import json
import joblib
import os
import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split, cross_val_score
from xgboost import XGBRegressor
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score
from sklearn.preprocessing import OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline

def run_study():
    csv_path = '/opt/zakat/ml_engine/data/zakat_dataset.csv'
    if not os.path.exists(csv_path):
        csv_path = 'F:/zakat/ml_engine/data/zakat_dataset.csv'
    df = pd.read_csv(csv_path)

    # 1. Full 28 features
    all_num = [
        'Net_Assessable_Asset_BDT', 'Net_Unpayable_Debt_BDT', 'Total_Family_Members',
        'Number_of_Earning_Members', 'Number_of_Dependent_Members', 'Family_Monthly_Income_BDT',
        'Family_Monthly_Essential_Expense_BDT', 'Monthly_Assistance_Amount_BDT', 'Monthly_Rent_BDT',
        'Monthly_Medical_Cost_BDT', 'Total_Outstanding_Debt_BDT', 'Monthly_Deficit_BDT',
        'Per_Capita_Income_BDT', 'Income_Coverage_Ratio', 'Dependency_Ratio',
        'Members_Per_Earner', 'Medical_Cost_Burden_Ratio', 'Unpayable_Debt_Ratio',
        'Accessible_Asset_Per_Person_BDT'
    ]
    all_cat = [
        'Food_Security_Status', 'Living_Arrangement', 'Has_Disability',
        'Has_Serious_Illness', 'Debt_Repayment_Capacity', 'Is_Essential_Need_Debt',
        'Is_Disaster_Affected', 'Is_Stranded_Traveler', 'Has_Access_To_Travel_Funds'
    ]

    # 2. Compact 12 features (Engineering Ratios + Core Drivers)
    # Ratios compress raw numbers:
    # (Income + Family_Members) -> Per_Capita_Income_BDT
    # (Income + Expense) -> Income_Coverage_Ratio & Monthly_Deficit_BDT
    # (Dependents + Earners) -> Dependency_Ratio
    # (Medical + Income) -> Medical_Cost_Burden_Ratio
    # (Unpayable_Debt + Annual_Income) -> Unpayable_Debt_Ratio
    # (Asset + Members) -> Accessible_Asset_Per_Person_BDT
    compact_num = [
        'Income_Coverage_Ratio',
        'Monthly_Deficit_BDT',
        'Per_Capita_Income_BDT',
        'Dependency_Ratio',
        'Medical_Cost_Burden_Ratio',
        'Unpayable_Debt_Ratio',
        'Accessible_Asset_Per_Person_BDT'
    ]
    compact_cat = [
        'Food_Security_Status',
        'Living_Arrangement',
        'Has_Disability',
        'Has_Serious_Illness',
        'Debt_Repayment_Capacity'
    ]

    y = df['Target_Priority_Score']

    def evaluate(num_cols, cat_cols, label):
        X = df[num_cols + cat_cols]
        X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.20, random_state=42)
        prep = ColumnTransformer([
            ('num', 'passthrough', num_cols),
            ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), cat_cols)
        ])
        pipe = Pipeline([
            ('preprocessor', prep),
            ('regressor', XGBRegressor(n_estimators=200, learning_rate=0.05, max_depth=5, subsample=0.85, colsample_bytree=0.85, random_state=42, n_jobs=-1))
        ])
        pipe.fit(X_train, y_train)
        y_pred = pipe.predict(X_test)
        mae = mean_absolute_error(y_test, y_pred)
        rmse = np.sqrt(mean_squared_error(y_test, y_pred))
        r2 = r2_score(y_test, y_pred)
        cv = cross_val_score(pipe, X_train, y_train, cv=5, scoring='r2').mean()
        print(f"[{label:30s}] Features: {len(num_cols)+len(cat_cols):2d} | MAE: {mae:.2f} | RMSE: {rmse:.2f} | R2: {r2:.4f} | 5-Fold R2: {cv:.4f}")

    print("=== FEATURE REDUCTION EXPERIMENT (ABLATION STUDY) ===")
    evaluate(all_num, all_cat, "Full Model (Baseline)")
    evaluate(compact_num, compact_cat, "Compact Engineered Model")

if __name__ == '__main__':
    run_study()
