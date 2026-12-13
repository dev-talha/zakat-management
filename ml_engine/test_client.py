import urllib.request
import json

payload = {
    'category': 'fakir',
    'feature_vector': {
        'Net_Assessable_Asset_BDT': 1500.0,
        'Net_Unpayable_Debt_BDT': 45000.0,
        'Total_Family_Members': 6,
        'Number_of_Earning_Members': 1,
        'Number_of_Dependent_Members': 5,
        'Family_Monthly_Income_BDT': 6500.0,
        'Family_Monthly_Essential_Expense_BDT': 16000.0,
        'Monthly_Assistance_Amount_BDT': 0.0,
        'Food_Security_Status': 'no_reliable_food',
        'Living_Arrangement': 'disaster_shelter',
        'Monthly_Rent_BDT': 0.0,
        'Has_Disability': 'yes',
        'Monthly_Medical_Cost_BDT': 3500.0,
        'Has_Serious_Illness': 'yes',
        'Total_Outstanding_Debt_BDT': 50000.0,
        'Debt_Repayment_Capacity': 'no',
        'Is_Essential_Need_Debt': 'yes',
        'Is_Disaster_Affected': 'yes',
        'Is_Stranded_Traveler': 'no',
        'Has_Access_To_Travel_Funds': 'not_applicable',
        'Monthly_Deficit_BDT': 9500.0,
        'Per_Capita_Income_BDT': 1083.33,
        'Income_Coverage_Ratio': 0.4062,
        'Dependency_Ratio': 5.0,
        'Members_Per_Earner': 6.0,
        'Medical_Cost_Burden_Ratio': 0.5385,
        'Unpayable_Debt_Ratio': 0.5769,
        'Accessible_Asset_Per_Person_BDT': 250.0
    }
}

req = urllib.request.Request(
    'http://127.0.0.1:8000/predict',
    data=json.dumps(payload).encode('utf-8'),
    headers={'Content-Type': 'application/json'}
)

with urllib.request.urlopen(req) as resp:
    print('Response Code:', resp.status)
    print('Response Body:', resp.read().decode('utf-8'))
