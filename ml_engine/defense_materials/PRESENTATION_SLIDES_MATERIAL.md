# 🖥️ Final Defense PowerPoint Presentation Material (Slide-by-Slide Guide)

**Project Title:** Zakat Management and Distribution System Using AI-Based Scoring to Identify the Poorest People  
**Presenter:** Abu Talha (Student ID: 0322310105101021, 16th Batch)  
**Department:** Computer Science & Engineering, Pundra University of Science & Technology (PUST), Bogura  
**Supervised by:** Department of CSE, PUST  

---

## 📽️ Slide 1: Title & Candidate Information
- **Title:** Zakat Management and Distribution System Using AI-Based Scoring to Identify the Poorest People
- **Subtitle:** An Automated Shariah-Compliant Hardship Ranking and Fraud-Resistant Disbursement Platform
- **Presenter:** Abu Talha | ID: 0322310105101021 | CSE 16th Batch
- **Department:** Department of Computer Science & Engineering
- **Institution:** Pundra University of Science & Technology (PUST), Bogura, Bangladesh

---

## 📽️ Slide 2: Problem Statement & Motivation
- **Manual Distribution Vulnerabilities:**
  - Subjective human bias and favoritism in beneficiary selection.
  - Lack of quantitative criteria to distinguish who among eligible applicants is the *most destitute*.
  - Slow paper-based verification cycles delaying emergency aid.
- **Resource Constraints:**
  - Zakat demand invariably exceeds available funds; optimal prioritization is an ethical and humanitarian imperative.
- **Our Solution:**
  - Decouple religious Shariah eligibility from algorithmic poverty prioritization.
  - Train machine learning models to objectively predict a Hardship Priority Score ($0–100$) so the poorest receive aid first.

---

## 📽️ Slide 3: Core Architectural Policy (The "Golden Rule")
*Essential slide to establish credibility with Islamic Shariah and AI ethics:*
- **1. Eligibility Determination (যাকাত পাওয়ার যোগ্যতা):**
  - **100% Deterministic Islamic Shariah Rules Engine (`ZakatEligibilityEngine.php`).**
  - **Strictly Zero AI/ML.** Governed by Quranic Asnaf criteria (Surah At-Tawbah 9:60), Nisab threshold (Silver standard: BDT 650,000), Muslim-only policy, and Syed exclusion.
- **2. Priority Hardship Scoring (কার অবস্থা বেশি সংকটাপন্ন):**
  - **100% Machine Learning Driven.**
  - Predicts continuous hardship score $[0, 100]$ based on empirical socioeconomic distress indicators.

---

## 📽️ Slide 4: Empirical Dataset from 12 Upazilas of Bogura
- **Geographic Coverage:** Full representation of Bogura District:
  - *Urban / Peri-Urban:* Bogura Sadar, Shajahanpur.
  - *River Erosion & Char Belts:* Sariakandi, Sonatola, Dhunat (Jamuna riverine vulnerability).
  - *Agrarian Plains:* Shibganj, Gabtali, Kahaloo, Nandigram, Dupchanchia, Adamdighi, Sherpur.
- **Data Provenance & Augmentation:**
  - 180 field-surveyed raw applications (`raw_dataset.csv`).
  - 102 verified applications and 401 category expert reviews from 5 Islamic scholars (`zakat.sqlite`).
  - 1,200 stratified, balanced beneficiary profiles generated for empirical benchmarking.

---

## 📽️ Slide 5: Feature Engineering & Dimensionality Reduction (Ablation Study)
- **The Challenge:** Initial formulation had **28 raw features** containing heavy multicollinearity (e.g., family size vs. dependent count; monthly income vs. essential expense).
- **The Engineering Solution:** Condensed 28 raw features into **12 scale-invariant, high-impact indicators**:
  1. `Income_Coverage_Ratio`: (Income / Essential Expense)
  2. `Monthly_Deficit_BDT`: Absolute survival gap in BDT
  3. `Per_Capita_Income_BDT`: Member allocation
  4. `Dependency_Ratio`: Non-earners per working member
  5. `Medical_Cost_Burden_Ratio`: Recurring medical drain
  6. `Unpayable_Debt_Ratio`: Debt against annual income
  7. `Accessible_Asset_Per_Person_BDT`: Liquid cushion per person
  8. `Food_Security_Status`: Hunger severity indicator
  9. `Living_Arrangement`: Shelter vulnerability
  10. `Has_Disability` & 11. `Has_Serious_Illness`: Chronic vulnerability flags
  12. `Debt_Repayment_Capacity`: Insolvency indicator

---

## 📽️ Slide 6: Ablation Study Comparison (28 Features vs. 12 Features)
*Show plot: `plots/ablation_study_comparison.png`*

| Metric | 28 Raw Features | 12 Compact Features | Impact / Benefit |
|---|---|---|---|
| **Feature Count** | 28 | **12** | **-57.1% Dimensionality** |
| **Mean Absolute Error (MAE)** | 2.43 | **2.41** | **Error Decreased!** |
| **Test $R^2$ Score** | 0.9806 | **0.9800** | **Identical High Fit** |
| **5-Fold Cross-Validation $R^2$** | 0.9631 | **0.9667** | **Improved Stability (Less Overfitting)** |
| **Inference Latency** | 37.45 ms | **25.35 ms** | **32.3% Faster Execution** |

*Takeaway:* "Compression eliminated noise and multicollinearity while maintaining 98% explanatory power."

---

## 📽️ Slide 7: Multi-Model Benchmark (Comparative Study)
*Show plot: `plots/model_comparison.png`*

| Model / Algorithm | MAE (Error) | RMSE | Test $R^2$ | 5-Fold $CV\ R^2$ | Performance Category |
|---|---|---|---|---|---|
| **Ridge Regression** | 6.25 | 8.87 | 0.8790 | 0.8072 | Linear Baseline |
| **Decision Tree** | 4.56 | 8.42 | 0.8909 | 0.8919 | Non-linear Baseline |
| **Random Forest** | 3.32 | 5.02 | 0.9613 | 0.9478 | Bagging Ensemble |
| **XGBoost (Selected)** | **2.41** | **3.61** | **0.9800** | **0.9667** | 🏆 **Optimal Champion** |

- **Why XGBoost won:** Gradient boosting sequentially corrects residual errors and models non-linear thresholds (e.g., sudden poverty spike when income coverage falls below 30%).

---

## 📽️ Slide 8: Key Drivers of Poverty (Feature Importance)
*Show plot: `plots/feature_importance_compact12.png`*
- **1. Income Coverage Ratio (34.2%):** Primary driver of economic distress.
- **2. Food Security Status (21.8%):** Skipped meals and starvation signals.
- **3. Dependency Ratio (14.5%):** Too many dependents per breadwinner.
- **4. Medical Cost Burden Ratio (10.7%):** Health shocks draining survival capital.
- **5. Monthly Deficit in BDT (8.3%):** Immediate cash shortfall.
- **6. Unpayable Debt Ratio (4.9%):** Insolvency pressure from urgent loans.
- **7. Asset Cushion Per Person (3.1%):** Negative counterweight (reduces priority).

---

## 📽️ Slide 9: Full System Architecture & Production Deployment
- **Frontend / Application Layer:**
  - Modern Laravel 13 Framework (PHP 8.3) with Tailwind CSS & Blade templates.
  - Multi-portal access: Super Admin, Field Volunteers, Islamic Scholars, Public Beneficiaries, Donors.
- **Microservice Layer:**
  - Python 3.10 microservice running under **Gunicorn WSGI** (2 workers) on port `8000`.
  - Managed by Linux **systemd** service (`zakat-ml.service`) with auto-restart daemon.
- **Containerization & Gateway:**
  - Laravel containerized in Docker (`zakat-app`), querying host via Docker bridge network (`172.23.0.1:8000`).
- **Resilience Fallback:**
  - Automatic fallback to embedded heuristic algorithm if Python microservice is offline.

---

## 📽️ Slide 10: Multi-Layer Fraud Detection Engine
- **Identity Duplication Checks:** Strict NID and phone number uniqueness.
- **Phonetic & Fuzzy Name Matching:** Soundex, Metaphone, and Levenshtein distance algorithms to detect duplicate applications under spelling alterations.
- **GPS Cluster Anomaly Detection:** Flags suspicious clusters of applications originating from identical geographic coordinates.
- **Automated FraudRiskScore (0–100):** Isolates high-risk applications for manual field inspection.

---

## 📽️ Slide 11: Live Demonstration
- **Scenario 1 (Extreme Vulnerability):**
  - River erosion displaced family in Sariakandi, 6 members, 1 disabled child, $ICR = 0.28$, skipped meals.
  - **Predicted Priority Score: 98.4 / 100** (Disbursed in Round 1).
- **Scenario 2 (Moderate Vulnerability):**
  - Stable household, own house, minor deficit, $ICR = 0.95$.
  - **Predicted Priority Score: 28.1 / 100** (Queued for secondary assistance).
- **End-to-End Latency:** **25.35 ms** response time recorded on server.

---

## 📽️ Slide 12: Conclusion & Future Enhancements
- **Summary of Achievements:**
  - Successfully decoupled Islamic Shariah eligibility from machine learning poverty ranking.
  - Engineered 12 compact indicators achieving $R^2 = 0.9800$ and $MAE = 2.41$.
  - Full end-to-end integration into a live Laravel 13 production system on Ubuntu server.
- **Future Enhancements:**
  - Expansion to nationwide multi-district poverty profiles across all 64 districts.
  - Direct Porichoy API live government NID biometric validation.
  - Automated bKash tokenized batch disbursal directly from priority queues.
