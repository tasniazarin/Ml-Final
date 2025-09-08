from flask import Flask, render_template, request 
import pickle
import numpy as np 
from tensorflow.keras.models import load_model 
from tensorflow.keras.preprocessing.sequence import pad_sequences 

app = Flask(__name__)

# CNN model + tokenizer
cnn_model = load_model("models/cnn.keras")
with open("models/tokenizer.pkl", "rb") as f:
    tokenizer = pickle.load(f)

# TF-IDF vectorizer
with open("models/tfidf_vectorizer.pkl", "rb") as f:
    tfidf_vectorizer = pickle.load(f)

# Other ML models
with open("models/NB.pkl", "rb") as f:
    nb_model = pickle.load(f)

with open("models/SVM.pkl", "rb") as f:
    svm_model = pickle.load(f)

with open("models/logistic_model.pkl", "rb") as f:
    logistic_model = pickle.load(f)

with open("models/RandomForest.pkl", "rb") as f:
    rf_model = pickle.load(f)

def predict_model(model_choice, text):
    if model_choice == "cnn":
        seq = tokenizer.texts_to_sequences([text])
        padded = pad_sequences(seq, maxlen=100)
        prediction = cnn_model.predict(padded)
        return "Spam" if prediction[0][0] > 0.5 else "Safe"
    else:
        X = tfidf_vectorizer.transform([text])
        if model_choice == "nb":
            pred = nb_model.predict(X)[0]
        elif model_choice == "svm":
            pred = svm_model.predict(X)[0]
        elif model_choice == "logistic":
            pred = logistic_model.predict(X)[0]
        elif model_choice == "rf":
            pred = rf_model.predict(X)[0]
        else:
            return "Unknown Model"
        return "Spam" if pred == 0 else "Safe"

@app.route("/", methods=["GET", "POST"])
def detection():
    result = None
    selected_model = None
    if request.method == "POST":
        text = request.form["message"]
        model_choice = request.form["model"]
        result = predict_model(model_choice, text)
        selected_model = model_choice
    return render_template("Detection_page.html", result=result, model=selected_model)

if __name__ == "__main__":
    app.run(debug=True)