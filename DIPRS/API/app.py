from flask import Flask, request, jsonify
import joblib  
import pandas as pd
import numpy as np
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

print("Loading latest models...")
try:
    # insert pkl files
    ensemble_model = joblib.load('diabetes_model_ensemble.pkl')
    le_gender = joblib.load('label_encoder_gender.pkl')
    scaler = joblib.load('scaler_diabetes.pkl')
    print("Latest models loaded successfully!")
except Exception as e:
    print(f"Error loading models: {e}")

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.json
        
        # data from user
        print("\n=== getting the data from user ===")
        print(data)
        
        # getting the input data
        gender = data['gender'] 
        age = float(data['age'])
        bmi = float(data['bmi'])
        sleep_hours = float(data['sleep_hours'])
        daily_steps = float(data['daily_steps'])
        water_intake_l = float(data['water_intake_l'])
        resting_hr = float(data['resting_hr'])
        calories_consumed = float(data['calories_consumed'])
        smoker = int(data['smoker'])
        alcohol = int(data['alcohol'])
        family_history = int(data['family_history'])
        high_blood_pressure = int(data['high_blood_pressure']) # 0: Normal, 1: High, 2: Unknown
        high_cholesterol = int(data['high_cholesterol'])       # 0: Normal, 1: High, 2: Unknown

        if str(gender).isdigit() or isinstance(gender, int):
            gender_encoded = int(gender)
        else:
            gender_encoded = le_gender.transform([gender])[0]
        
        # ==========================================================================
        #  INPUT INTEGRITY
        # ==========================================================================
        print("\n=== VERIFYING INPUT INTEGRITY WITH ML VARIABLE MAPPING ===")
        print(f"[-] Patient Age Mapping        -> Input PHP: {data['age']} | ML Variable: {age}")
        print(f"[-] Patient Gender Mapping     -> Input PHP: {data['gender']} | ML Encoded: {gender_encoded}")
        print(f"[-] Calculated BMI Mapping     -> Input PHP: {data['bmi']} | ML Variable: {bmi}")
        print(f"[-] Nocturnal Sleep Mapping    -> Input PHP: {data['sleep_hours']} | ML Variable: {sleep_hours}")
        print(f"[-] Daily Steps Mapping        -> Input PHP: {data['daily_steps']} | ML Variable: {daily_steps}")
        print(f"[-] Hydration Ingestion (L)    -> Input PHP: {data['water_intake_l']} | ML Variable: {water_intake_l}")
        print(f"[-] Resting Heart Rate (BPM)   -> Input PHP: {data['resting_hr']} | ML Variable: {resting_hr}")
        print(f"[-] Caloric Consumption        -> Input PHP: {data['calories_consumed']} | ML Variable: {calories_consumed}")
        print(f"[-] Tobacco Smoking Exposure   -> Input PHP: {data['smoker']} | ML Variable: {smoker}")
        print(f"[-] Alcohol Intoxication Log   -> Input PHP: {data['alcohol']} | ML Variable: {alcohol}")
        print(f"[-] Genetic Family History     -> Input PHP: {data['family_history']} | ML Variable: {family_history}")
        print(f"[-] Hypertension Proxy (BP)    -> Input PHP: {data['high_blood_pressure']} | ML Variable: {high_blood_pressure}")
        print(f"[-] Hypercholesterolemia Log   -> Input PHP: {data['high_cholesterol']} | ML Variable: {high_cholesterol}")
        print("==============================================================\n")

        # attribute list
        features_list = [
            age, gender_encoded, bmi, daily_steps, sleep_hours, 
            water_intake_l, calories_consumed, smoker, alcohol, 
            resting_hr, family_history, high_blood_pressure, high_cholesterol
        ]
        
        # numpy array
        features_array = np.array([features_list], dtype=float)
        
        # --- checking ---
        print("\n=== before scaling ===")
        print(features_array)
        
        # Preprocess
        indices_to_scale = [0, 2, 3, 4, 5, 6, 9]
        features_array[:, indices_to_scale] = scaler.transform(features_array[:, indices_to_scale])
        
        #checking
        print("\n=== checking ===")
        print(features_array)
        
        #ensemble machine learning
        prediction = ensemble_model.predict(features_array)[0]
        probability = ensemble_model.predict_proba(features_array)[0][1]
        
        print(f"\n---> ML result: {prediction} <---")
        print(f"---> PROBABILITY OF HIGH RISK: {probability * 100:.2f}% <---")
        
        #high risk = 1, low risk = 0
        risk_result = "High Risk" if int(prediction) == 1 else "Low Risk"
        print(f"result to website: {risk_result}\n")
        
        return jsonify({
            'status': 'success', 
            'risk_level': risk_result,
            'probability': round(probability * 100, 2)
        })

    except Exception as e:
        print(f"Error when predicting: {str(e)}")
        return jsonify({'status': 'error', 'message': str(e)})

if __name__ == '__main__':
    app.run(debug=True, port=5000)