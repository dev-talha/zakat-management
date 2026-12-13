import urllib.request
import json

payload = {
    'category': 'miskin',
    'feature_vector': {
        'Net_Assessable_Asset_BDT': 65000.0,
        'Net_Unpayable_Debt_BDT': 0.0,
        'Total_Family_Members': 3,
        'Number_of_Earning_Members': 2,
        'Number_of_Dependent_Members': 1,
        'Family_Monthly_Income_BDT': 24000.0,
        'Family_Monthly_Essential_Expense_BDT': 20000.0,
        'Monthly_Assistance_Amount_BDT': 0.0,
        'Food_Security_Status': 'enough',
        'Living_Arrangement': 'own_house',
        'Monthly_Rent_BDT': 0.0,
        'Has_Disability': 'no',
        'Monthly_Medical_Cost_BDT': 500.0,
        'Has_Serious_Illness': 'no',
        'Total_Outstanding_Debt_BDT': 5000.0,
        'Debt_Repayment_Capacity': 'yes',
        'Is_Essential_Need_Debt': 'no',
        'Is_Disaster_Affected': 'no',
        'Is_Stranded_Traveler': 'no',
        'Has_Access_To_Travel_Funds': 'not_applicable',
        'Monthly_Deficit_BDT': 0.0,
        'Per_Capita_Income_BDT': 8000.0,
        'Income_Coverage_Ratio': 1.20,
        'Dependency_Ratio': 0.5,
        'Members_Per_Earner': 1.5,
        'Medical_Cost_Burden_Ratio': 0.02,
        'Unpayable_Debt_Ratio': 0.0,
        'Accessible_Asset_Per_Person_BDT': 21666.67
    }
}

req = urllib.request.Request(
    'http://127.0.0.1:8000/predict',
    data=json.dumps(payload).encode('utf-8'),
    headers={'Content-Type': 'application/json'}
)

with urllib.request.urlopen(req) as resp:
    print('Moderate Profile Response Body:', resp.read().decode('utf-8'))
