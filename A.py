<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Générateur de QCM - Université Norbert ZONGO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #2c3e50;
        }
        label, input, button {
            display: block;
            margin: 10px 0;
        }
        .qcm {
            background: #fff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <h1>📘 Générateur Automatique de QCM</h1>

    <form id="qcmForm">
        <label for="file">Importer votre cours (.txt) :</label>
        <input type="file" id="file" accept=".txt" required>

        <label for="nb_qcm">Nombre de QCM à générer :</label>
        <input type="number" id="nb_qcm" value="2" min="1" required>

        <button type="submit">Générer les QCM</button>
    </form>

    <div id="results"></div>

    <script>
        document.getElementById("qcmForm").addEventListener("submit", async function(e) {
            e.preventDefault();

            const fileInput = document.getElementById("file");
            const nbQcm = document.getElementById("nb_qcm").value;
            const results = document.getElementById("results");
            results.innerHTML = "⏳ Génération en cours...";

            const formData = new FormData();
            formData.append("file", fileInput.files[0]);
            formData.append("nb_qcm", nbQcm);

            try {
                const response = await fetch("http://localhost:8000/generate-qcm/", {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();
                results.innerHTML = "";

                if (data.qcms) {
                    data.qcms.forEach((qcm, index) => {
                        const div = document.createElement("div");
                        div.className = "qcm";
                        div.innerHTML = `<strong>QCM ${index + 1} :</strong><pre>${qcm.raw}</pre>`;
                        results.appendChild(div);
                    });
                } else {
                    results.innerHTML = "<p>❌ Erreur lors de la génération des QCM.</p>";
                }
            } catch (error) {
                console.error("Erreur :", error);
                results.innerHTML = "<p>❌ Une erreur est survenue lors de l'envoi.</p>";
            }
        });
    </script>
</body>
</html>

















from fastapi import FastAPI, UploadFile, Form
from fastapi.responses import JSONResponse
from fastapi.middleware.cors import CORSMiddleware
from fastapi.staticfiles import StaticFiles
import ollama
import os

app = FastAPI()

# Autoriser l'accès depuis une interface web locale
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # à adapter pour plus de sécurité
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Monter le dossier statique
if not os.path.exists("static"):
    os.makedirs("static")

app.mount("/static", StaticFiles(directory="static"), name="static")


def generate_qcm_from_text(text, nb_qcm):
    prompt = f"""
Tu es un expert en pédagogie. Génère {nb_qcm} QCM à partir du cours suivant, au format :
Question : ...
a. ...
b. ...
c. ...
d. ...
Réponse correcte : ...

Cours :
{text}
"""
    output = ollama.chat(model="llama3.2:latest", messages=[
        {"role": "user", "content": prompt}
    ])
    return output["message"]["content"]


@app.post("/generate-qcm/")
async def generate_qcm(file: UploadFile, nb_qcm: int = Form(...)):
    contents = await file.read()
    try:
        text = contents.decode("utf-8")
    except UnicodeDecodeError:
        return JSONResponse(content={"error": "Format de fichier non valide"}, status_code=400)

    # Appel à la génération
    try:
        qcm_text = generate_qcm_from_text(text, nb_qcm)
        qcm_list = [{"raw": bloc.strip()} for bloc in qcm_text.strip().split("\n\n") if bloc.strip()]
        return {"qcms": qcm_list}
    except Exception as e:
        return JSONResponse(content={"error": str(e)}, status_code=500)
