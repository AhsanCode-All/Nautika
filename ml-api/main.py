
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field
import numpy as np
import joblib
import os

app = FastAPI(
    title="API Prediksi Banjir ROB",
    description="API prediksi banjir ROB menggunakan model SVM Calibrated",
    version="1.0.0"
)

# Memuat model SVM
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model_svm_calibrated.pkl")

try:
    model = joblib.load(MODEL_PATH)
    print("Model SVM Calibrated berhasil dimuat!")
except Exception as e:
    model = None
    print(f"Gagal memuat model: {e}")


# Struktur input data
class DataPrediksi(BaseModel):
    elevasi: float
    curah_hujan: float
    pasang_tertinggi: float
    gelombang_tertinggi: float
    jarak_pantai: float

# Struktur input untuk prediksi banyak data
class DataPrediksiBatch(BaseModel):
    data: list[DataPrediksi]

# Endpoint utama
@app.get("/")
def home():
    return {
        "message": "API Prediksi Banjir ROB aktif",
        "model": "SVM Calibrated"
    }


# Endpoint pemeriksaan model
@app.get("/health")
def health():
    return {
        "status": "active",
        "model_loaded": model is not None
    }


# Endpoint prediksi
@app.post("/predict")
def predict(data: DataPrediksi):

    if model is None:
        raise HTTPException(
            status_code=500,
            detail="Model SVM belum berhasil dimuat"
        )

    try:
        # Urutan fitur harus sama dengan saat training
        input_data = np.array([[
            data.elevasi,
            data.curah_hujan,
            data.pasang_tertinggi,
            data.gelombang_tertinggi,
            data.jarak_pantai
        ]])

        # Prediksi kelas
        prediction = int(model.predict(input_data)[0])

        # Mengambil probabilitas kelas 1 (Banjir)
        class_index = list(model.classes_).index(1)

        probability = float(
            model.predict_proba(input_data)[0][class_index]
        )

        return {
            "prediction": prediction,
            "status": "Banjir" if prediction == 1 else "Tidak Banjir",
            "probability": probability
        }

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=str(e)
        )

# Endpoint prediksi banyak data
@app.post("/predict/batch")
def predict_batch(request: DataPrediksiBatch):

    if model is None:
        raise HTTPException(
            status_code=500,
            detail="Model SVM belum berhasil dimuat"
        )

    try:
        if len(request.data) == 0:
            raise HTTPException(
                status_code=400,
                detail="Data prediksi tidak boleh kosong"
            )

        # Mengubah seluruh data menjadi array
        input_data = np.array([
            [
                item.elevasi,
                item.curah_hujan,
                item.pasang_tertinggi,
                item.gelombang_tertinggi,
                item.jarak_pantai
            ]
            for item in request.data
        ])

        # Prediksi seluruh data sekaligus
        predictions = model.predict(input_data)

        # Mengambil probabilitas kelas 1 (Banjir)
        class_index = list(model.classes_).index(1)

        probabilities = model.predict_proba(input_data)[:, class_index]

        # Menyusun hasil prediksi
        hasil = []

        for i in range(len(request.data)):
            prediction = int(predictions[i])

            hasil.append({
                "prediction": prediction,
                "status": "Banjir" if prediction == 1 else "Tidak Banjir",
                "probability": float(probabilities[i])
            })

        return {
            "total_data": len(hasil),
            "results": hasil
        }

    except HTTPException:
        raise

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=str(e)
        )