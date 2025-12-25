from flask import Flask, request, jsonify
import joblib
import numpy as np

app = Flask(__name__)

# Charger modèle + features
model = joblib.load("model.pkl")
features = joblib.load("features.pkl")

@app.route("/predict", methods=["POST"])
def predict():
    data = request.json

    # Vérification
    if not all(f in data for f in features):
        return jsonify({"error": "Missing features"}), 400

    # Transformation
    values = np.array([data[f] for f in features]).reshape(1, -1)

    # Prédiction
    prediction = model.predict(values)[0]

    return jsonify({"prediction": float(prediction)})

if __name__ == "__main__":
    app.run(debug=True)
