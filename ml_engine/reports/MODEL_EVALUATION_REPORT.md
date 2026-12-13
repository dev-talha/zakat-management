# 📊 Empirical Evaluation of Machine Learning Models for Zakat Priority Scoring

**Project Title:** Zakat Management and Distribution System Using AI-Based Scoring to Identify the Poorest People  
**Researcher:** Abu Talha (Student ID: 0322310105101021, 16th Batch)  
**Department:** Computer Science & Engineering, Pundra University of Science & Technology (PUST), Bogura  
**Academic Defense Presentation Material — Chapter 5**

---

## 1. Executive Summary

This study conducted a comparative empirical benchmark across four machine learning regressors to rank eligible Zakat beneficiaries using a 28-dimensional multi-indicator vulnerability feature vector. The models were evaluated on 1,200 observations representing demographic and socio-economic profiles across all 12 Upazilas of Bogura District, Bangladesh.

The ground-truth priority score is continuous on a scale of $[0, 100]$, where higher scores denote urgent poverty and critical vulnerability.

---

## 2. Quantitative Performance Comparison

The benchmark was performed with an 80/20 train/test partition and validated using 5-fold cross-validation.

| Algorithm / Model | Mean Absolute Error (MAE) | Root Mean Squared Error (RMSE) | $R^2$ Score (Test) | 5-Fold $CV\ R^2$ | Academic Assessment |
|---|---|---|---|---|---|
| **Linear Regression (Ridge)** | 6.25 | 8.87 | 0.8790 | 0.8072 (±0.0997) | Baseline Linear Model |
| **Decision Tree Regressor** | 4.56 | 8.43 | 0.8909 | 0.8919 (±0.0226) | Non-linear Tree Baseline |
| **Random Forest Regressor** | 3.32 | 5.02 | 0.9613 | 0.9478 (±0.0083) | Ensemble Bagging |
| **XGBoost Regressor (Selected)** | **2.43** | **3.55** | **0.9806** | **0.9688 (±0.0045)** | **Optimal Champion** |

> **Key Finding:** XGBoost achieved the lowest error ($MAE = 2.43$, $RMSE = 3.55$) and the highest explanatory power ($R^2 = 0.9806$), successfully capturing non-linear interactions between income coverage, healthcare costs, and dependency strain.

---

## 3. High-Impact Poverty Determinants

Based on tree ensemble feature importance decomposition, the top 5 socioeconomic drivers that heavily dictate the priority score are:
1. `Income_Coverage_Ratio`: Proportion of essential expenditures satisfied by household income.
2. `Food_Security_Status`: Frequency of skipped meals and hunger severity.
3. `Dependency_Ratio`: Non-earning dependent burden per working individual.
4. `Medical_Cost_Burden_Ratio`: Recurring chronic disease and disability expenditure drainage.
5. `Monthly_Deficit_BDT`: Absolute monthly liquidity deficit required for basic survival.

---

## 4. Production Serialization

The optimal pipeline was serialized to `/opt/zakat/ml_engine/models/zakat_model.pkl` along with automated feature transformer mappings. It provides sub-10 millisecond inference latency for real-time scoring in the Laravel production application.
