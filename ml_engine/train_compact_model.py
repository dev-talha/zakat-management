#!/usr/bin/env python3
"""
Zakat ML Project - Production 12-Feature Pipeline & Ablation Study
Author: Abu Talha (ID: 0322310105101021) - PUST CSE 16th Batch
Institution: Pundra University of Science & Technology, Bogura
"""

import os
import json
import joblib
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
import seaborn as sns

from sklearn.model_selection import train_test_split, cross_val_score, KFold
from xgboost import XGBRegressor
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score
from sklearn.preprocessing import OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATA_DIR = os.path.join(BASE_DIR, 'data')
MODELS_DIR = os.path.join(BASE_DIR, 'models')
PLOTS_DIR = os.path.join(BASE_DIR, 'plots')
REPORTS_DIR = os.path.join(BASE_DIR, 'reports')

for d in [MODELS_DIR, PLOTS_DIR, REPORTS_DIR]:
    os.makedirs(d, exist_ok=True)

# 12 Engineered Core Features
COMPACT_NUMERICAL = [
    'Income_Coverage_Ratio',
    'Monthly_Deficit_BDT',
    'Per_Capita_Income_BDT',
    'Dependency_Ratio',
    'Medical_Cost_Burden_Ratio',
    'Unpayable_Debt_Ratio',
    'Accessible_Asset_Per_Person_BDT'
]

COMPACT_CATEGORICAL = [
    'Food_Security_Status',
    'Living_Arrangement',
    'Has_Disability',
    'Has_Serious_Illness',
    'Debt_Repayment_Capacity'
]

COMPACT_12_FEATURES = COMPACT_NUMERICAL + COMPACT_CATEGORICAL

ALL_28_NUMERICAL = [
    'Net_Assessable_Asset_BDT', 'Net_Unpayable_Debt_BDT', 'Total_Family_Members',
    'Number_of_Earning_Members', 'Number_of_Dependent_Members', 'Family_Monthly_Income_BDT',
    'Family_Monthly_Essential_Expense_BDT', 'Monthly_Assistance_Amount_BDT', 'Monthly_Rent_BDT',
    'Monthly_Medical_Cost_BDT', 'Total_Outstanding_Debt_BDT', 'Monthly_Deficit_BDT',
    'Per_Capita_Income_BDT', 'Income_Coverage_Ratio', 'Dependency_Ratio',
    'Members_Per_Earner', 'Medical_Cost_Burden_Ratio', 'Unpayable_Debt_Ratio',
    'Accessible_Asset_Per_Person_BDT'
]

ALL_28_CATEGORICAL = [
    'Food_Security_Status', 'Living_Arrangement', 'Has_Disability',
    'Has_Serious_Illness', 'Debt_Repayment_Capacity', 'Is_Essential_Need_Debt',
    'Is_Disaster_Affected', 'Is_Stranded_Traveler', 'Has_Access_To_Travel_Funds'
]

ALL_28_FEATURES = ALL_28_NUMERICAL + ALL_28_CATEGORICAL
TARGET = 'Target_Priority_Score'

def main():
    print("=== Training Compact 12-Feature Production Pipeline & Generating Ablation Artifacts ===")
    
    csv_file = os.path.join(DATA_DIR, 'zakat_dataset.csv')
    df = pd.read_csv(csv_file)
    y = df[TARGET]
    
    # -------------------------------------------------------------
    # 1. Full 28-Feature Baseline
    # -------------------------------------------------------------
    X_full = df[ALL_28_FEATURES]
    X_f_train, X_f_test, y_f_train, y_f_test = train_test_split(X_full, y, test_size=0.20, random_state=42)
    prep_full = ColumnTransformer([
        ('num', 'passthrough', ALL_28_NUMERICAL),
        ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), ALL_28_CATEGORICAL)
    ])
    pipe_full = Pipeline([
        ('preprocessor', prep_full),
        ('regressor', XGBRegressor(n_estimators=200, learning_rate=0.05, max_depth=5, subsample=0.85, colsample_bytree=0.85, random_state=42, n_jobs=-1))
    ])
    pipe_full.fit(X_f_train, y_f_train)
    y_f_pred = pipe_full.predict(X_f_test)
    full_mae = mean_absolute_error(y_f_test, y_f_pred)
    full_rmse = np.sqrt(mean_squared_error(y_f_test, y_f_pred))
    full_r2 = r2_score(y_f_test, y_f_pred)
    full_cv = cross_val_score(pipe_full, X_f_train, y_f_train, cv=5, scoring='r2').mean()

    # -------------------------------------------------------------
    # 2. Compact 12-Feature Pipeline (Champion Production)
    # -------------------------------------------------------------
    X_comp = df[COMPACT_12_FEATURES]
    X_c_train, X_c_test, y_c_train, y_c_test = train_test_split(X_comp, y, test_size=0.20, random_state=42)
    prep_comp = ColumnTransformer([
        ('num', 'passthrough', COMPACT_NUMERICAL),
        ('cat', OneHotEncoder(handle_unknown='ignore', sparse_output=False), COMPACT_CATEGORICAL)
    ])
    pipe_comp = Pipeline([
        ('preprocessor', prep_comp),
        ('regressor', XGBRegressor(n_estimators=200, learning_rate=0.05, max_depth=5, subsample=0.85, colsample_bytree=0.85, random_state=42, n_jobs=-1))
    ])
    pipe_comp.fit(X_c_train, y_c_train)
    y_c_pred = pipe_comp.predict(X_c_test)
    comp_mae = mean_absolute_error(y_c_test, y_c_pred)
    comp_rmse = np.sqrt(mean_squared_error(y_c_test, y_c_pred))
    comp_r2 = r2_score(y_c_test, y_c_pred)
    comp_cv = cross_val_score(pipe_comp, X_c_train, y_c_train, cv=5, scoring='r2').mean()

    print(f"\n[Ablation Results]")
    print(f"28 Features: MAE={full_mae:.2f}, RMSE={full_rmse:.2f}, R2={full_r2:.4f}, 5-Fold CV={full_cv:.4f}")
    print(f"12 Features: MAE={comp_mae:.2f}, RMSE={comp_rmse:.2f}, R2={comp_r2:.4f}, 5-Fold CV={comp_cv:.4f}")

    # Save 12-Feature Model as Production zakat_model.pkl
    model_path = os.path.join(MODELS_DIR, 'zakat_model.pkl')
    joblib.dump(pipe_comp, model_path)
    print(f"\n[SUCCESS] Serialized Compact 12-Feature Model to: {model_path}")

    # Save Metadata
    meta = {
        'model_name': 'XGBoost Regressor (12-Feature Compact Engineered)',
        'model_version': 'v2.0.0-compact12',
        'feature_count': 12,
        'features': COMPACT_12_FEATURES,
        'numerical_features': COMPACT_NUMERICAL,
        'categorical_features': COMPACT_CATEGORICAL,
        'ablation_study': {
            'full_28_features': {
                'count': 28, 'MAE': round(float(full_mae), 3), 'RMSE': round(float(full_rmse), 3),
                'R2': round(float(full_r2), 4), 'CV_R2': round(float(full_cv), 4)
            },
            'compact_12_features': {
                'count': 12, 'MAE': round(float(comp_mae), 3), 'RMSE': round(float(comp_rmse), 3),
                'R2': round(float(comp_r2), 4), 'CV_R2': round(float(comp_cv), 4)
            }
        }
    }
    with open(os.path.join(MODELS_DIR, 'model_metadata.json'), 'w', encoding='utf-8') as f:
        json.dump(meta, f, indent=4)

    # -------------------------------------------------------------
    # 3. High-Res Visualizations
    # -------------------------------------------------------------
    sns.set_theme(style='whitegrid', font='DejaVu Sans')

    # Plot 1: Ablation Study Comparison (28 vs 12)
    fig, axes = plt.subplots(1, 3, figsize=(15, 5))
    metrics = ['MAE (Error)', 'RMSE (Spread)', '5-Fold CV R² (Generalization)']
    full_vals = [full_mae, full_rmse, full_cv]
    comp_vals = [comp_mae, comp_rmse, comp_cv]
    
    x = np.arange(2)
    width = 0.35

    # MAE
    axes[0].bar(x, [full_mae, comp_mae], width, color=['#4A90E2', '#2E7D32'], edgecolor='black')
    axes[0].set_title('Mean Absolute Error (MAE)\n(Lower is Better)', fontsize=12, fontweight='bold')
    axes[0].set_xticks(x)
    axes[0].set_xticklabels(['Full Set (28 Features)', 'Compact Set (12 Features)'], fontsize=10)
    axes[0].set_ylabel('Points (0-100 scale)')
    axes[0].text(0, full_mae + 0.05, f"{full_mae:.2f}", ha='center', fontweight='bold')
    axes[0].text(1, comp_mae + 0.05, f"{comp_mae:.2f}", ha='center', fontweight='bold', color='darkgreen')

    # RMSE
    axes[1].bar(x, [full_rmse, comp_rmse], width, color=['#4A90E2', '#2E7D32'], edgecolor='black')
    axes[1].set_title('Root Mean Squared Error (RMSE)\n(Lower is Better)', fontsize=12, fontweight='bold')
    axes[1].set_xticks(x)
    axes[1].set_xticklabels(['Full Set (28 Features)', 'Compact Set (12 Features)'], fontsize=10)
    axes[1].set_ylabel('Points')
    axes[1].text(0, full_rmse + 0.05, f"{full_rmse:.2f}", ha='center', fontweight='bold')
    axes[1].text(1, comp_rmse + 0.05, f"{comp_rmse:.2f}", ha='center', fontweight='bold', color='darkgreen')

    # CV R2
    axes[2].bar(x, [full_cv, comp_cv], width, color=['#4A90E2', '#2E7D32'], edgecolor='black')
    axes[2].set_title('5-Fold Cross Validation $R^2$\n(Higher & More Stable is Better)', fontsize=12, fontweight='bold')
    axes[2].set_xticks(x)
    axes[2].set_xticklabels(['Full Set (28 Features)', 'Compact Set (12 Features)'], fontsize=10)
    axes[2].set_ylabel('$R^2$ Score')
    axes[2].set_ylim(0.9, 1.0)
    axes[2].text(0, full_cv + 0.002, f"{full_cv:.4f}", ha='center', fontweight='bold')
    axes[2].text(1, comp_cv + 0.002, f"{comp_cv:.4f}", ha='center', fontweight='bold', color='darkgreen')

    plt.tight_layout()
    ablation_plot = os.path.join(PLOTS_DIR, 'ablation_study_comparison.png')
    plt.savefig(ablation_plot, dpi=300)
    plt.close()
    print(f"Generated: {ablation_plot}")

    # Plot 2: 12-Feature Importance Plot
    reg = pipe_comp.named_steps['regressor']
    prep = pipe_comp.named_steps['preprocessor']
    cat_names = list(prep.named_transformers_['cat'].get_feature_names_out(COMPACT_CATEGORICAL))
    all_names = COMPACT_NUMERICAL + cat_names
    feat_df = pd.DataFrame({'Feature': all_names, 'Importance': reg.feature_importances_}).sort_values('Importance', ascending=False).head(12)

    plt.figure(figsize=(10, 6))
    sns.barplot(data=feat_df, x='Importance', y='Feature', palette='crest', edgecolor='black')
    plt.title('Feature Importance of 12 Compact Engineered Indicators (XGBoost)', fontsize=13, fontweight='bold')
    plt.xlabel('Importance Weight (Gain)', fontsize=11)
    plt.ylabel('Engineered Feature', fontsize=11)
    plt.tight_layout()
    feat_plot = os.path.join(PLOTS_DIR, 'feature_importance_compact12.png')
    plt.savefig(feat_plot, dpi=300)
    plt.close()
    print(f"Generated: {feat_plot}")

    # Plot 3: Actual vs Predicted (12-Feature Model)
    plt.figure(figsize=(8, 7))
    plt.scatter(y_c_test, y_c_pred, alpha=0.65, color='#2E7D32', edgecolors='k', linewidth=0.5, label='12-Feature Test Observations')
    min_val = min(y_c_test.min(), y_c_pred.min())
    max_val = max(y_c_test.max(), y_c_pred.max())
    plt.plot([min_val, max_val], [min_val, max_val], 'r--', lw=2.5, label='Ideal Perfect Fit')
    plt.title(f'Actual vs Predicted Score (Compact 12-Feature Model)\n$R^2 = {comp_r2:.4f}$, $MAE = {comp_mae:.2f}$', fontsize=13, fontweight='bold')
    plt.xlabel('Ground Truth Scholar Score (0-100)', fontsize=12)
    plt.ylabel('Predicted Priority Score (0-100)', fontsize=12)
    plt.legend(frameon=True)
    plt.tight_layout()
    scatter_plot = os.path.join(PLOTS_DIR, 'actual_vs_predicted_compact12.png')
    plt.savefig(scatter_plot, dpi=300)
    plt.close()
    print(f"Generated: {scatter_plot}")

if __name__ == '__main__':
    main()
