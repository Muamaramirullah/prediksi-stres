import joblib
import traceback
import os

MODEL_PATH = "models/stress_level_model.joblib"

print("=== PEMERIKSAAN MODEL ===")

if not os.path.exists(MODEL_PATH):
    print("FILE MODEL TIDAK DITEMUKAN!")
else:
    print("File ditemukan.")
    print("Ukuran:", os.path.getsize(MODEL_PATH), "bytes")

    try:
        model = joblib.load(MODEL_PATH)
        print("MODEL BERHASIL DIBACA!")
        print("Tipe model:", type(model))

        if hasattr(model, "named_steps"):
            print("Pipeline:")
            for nama, langkah in model.named_steps.items():
                print(nama, type(langkah))

    except Exception:
        print("MODEL GAGAL DIBACA!")
        traceback.print_exc()
