
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import Dict, Any
import joblib
import json
import pandas as pd
import os
import traceback

app = FastAPI(
    title="API Prediksi Tingkat Stres Mahasiswa",
    description="API penghubung Machine Learning dengan Laravel",
    version="1.1.0"
)

# =====================================
# KONFIGURASI MODEL
# =====================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

MODEL_PATH = os.path.join(
    BASE_DIR, "models", "stress_level_model.joblib"
)

METADATA_PATH = os.path.join(
    BASE_DIR, "models", "model_metadata.json"
)

model = None
metadata = None
model_error = None


# =====================================
# MEMUAT MODEL
# =====================================

def load_model():
    global model, metadata, model_error

    try:
        if not os.path.exists(MODEL_PATH):
            raise FileNotFoundError("File model tidak ditemukan")

        if not os.path.exists(METADATA_PATH):
            raise FileNotFoundError("Metadata tidak ditemukan")

        model = joblib.load(MODEL_PATH)

        with open(METADATA_PATH, "r", encoding="utf-8") as file:
            metadata = json.load(file)

        model_error = None
        print("MODEL BERHASIL DIMUAT")

    except Exception as e:
        model = None
        model_error = str(e)
        print("GAGAL MEMUAT MODEL:", model_error)


@app.on_event("startup")
def startup_event():
    load_model()


# =====================================
# FORMAT INPUT PREDIKSI
# =====================================

class PredictionInput(BaseModel):
    features: Dict[str, Any]


# =====================================
# HALAMAN UTAMA
# =====================================

@app.get("/")
def home():
    return {
        "status": "success",
        "message": "API Prediksi Stres berhasil dijalankan"
    }


# =====================================
# HEALTH CHECK
# =====================================

@app.get("/health")
def health():
    return {
        "status": "healthy",
        "message": "API berjalan dengan baik",
        "model_loaded": model is not None,
        "model_error": model_error
    }


# =====================================
# INFORMASI MODEL
# =====================================

@app.get("/model-info")
def model_info():

    if model is None:
        raise HTTPException(
            status_code=503,
            detail=f"Model belum tersedia: {model_error}"
        )

    return {
        "status": "success",
        "target": metadata["target"],
        "selection_method": metadata["selection_method"],
        "input_features": metadata["input_features"],
        "selected_features": metadata["selected_features"],
        "classes": metadata["classes"],
        "model_type": type(model).__name__,
        "n_features_in": getattr(
            model, "n_features_in_", None
        ),
        "feature_names_in": getattr(
            model, "feature_names_in_", None
        )
    }


# =====================================
# PREDIKSI TINGKAT STRES
# =====================================

@app.post("/predict")
def predict(data: PredictionInput):

    if model is None:
        raise HTTPException(
            status_code=503,
            detail=f"Model belum tersedia: {model_error}"
        )

    input_features = metadata["input_features"]

    # Periksa kelengkapan input
    missing_features = [
        feature for feature in input_features
        if feature not in data.features
    ]

    if missing_features:
        raise HTTPException(
            status_code=422,
            detail={
                "message": "Fitur input belum lengkap",
                "missing_features": missing_features
            }
        )

    try:
        # Susun input sesuai urutan metadata
        input_data = {
            feature: data.features[feature]
            for feature in input_features
        }

        df = pd.DataFrame([input_data])

        # Prediksi
        prediction = model.predict(df)[0]

        result = {
            "status": "success",
            "prediction": str(prediction),
            "target": metadata["target"]
        }

        # Probabilitas jika model mendukung
        if hasattr(model, "predict_proba"):
            probabilities = model.predict_proba(df)[0]

            result["probabilities"] = {
                str(label): round(float(prob), 4)
                for label, prob in zip(
                    model.classes_, probabilities
                )
            }

        return result

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail={
                "message": "Gagal melakukan prediksi",
                "error": str(e)
            }
        )
