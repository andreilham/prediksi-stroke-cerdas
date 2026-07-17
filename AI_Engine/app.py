from flask import Flask, request, jsonify
import pickle
import numpy as np

app = Flask(__name__)

# 1. Load "Bungkus" Model dan Scaler
with open('model_stroke.pkl', 'rb') as f:
    data = pickle.load(f)
    model = data['model_ai']   # Mengambil model
    scaler = data['scaler_ai'] # Mengambil scaler

@app.route('/predict', methods=['POST'])
def predict():
    try:
        # Menangkap data JSON yang dikirim oleh Laravel
        req_data = request.json
        
        # 2. Susun data input (10 fitur sesuai urutan asli)
        data_input = np.array([[
            float(req_data['gender']),
            float(req_data['age']),
            float(req_data['hypertension']),
            float(req_data['heart_disease']),
            float(req_data['ever_married']),
            float(req_data['work_type']),
            float(req_data['residence']),
            float(req_data['glucose']),
            float(req_data['bmi']),
            float(req_data['smoking'])
        ]])
        
        # 3. NORMALISASI (Wajib agar tidak eror/salah prediksi)
        data_input_scaled = scaler.transform(data_input)
        
        # 4. PREDIKSI
        prediksi = model.predict(data_input_scaled)
        
        # 5. Kembalikan hasil
        if prediksi[0] == 1:
            status = "⚠️ Berisiko Stroke!"
        else:
            status = "✅ Aman dari Risiko"

        return jsonify({'status': 'success', 'prediksi': status})

    except Exception as e:
        return jsonify({'status': 'error', 'message': str(e)})

if __name__ == '__main__':
    # Menjalankan API di localhost port 5000
    app.run(debug=True, port=5000)