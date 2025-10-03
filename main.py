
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
Tu es un expert en pédagogie. Génère exactement {nb_qcm} questions à choix multiple (QCM) basées uniquement sur les faits, définitions et concepts clés du texte suivant. Chaque QCM doit suivre strictement ce format :

Question : [Formule une question claire et concise basée sur le texte]  
a. [Première option]  
b. [Deuxième option]  
c. [Troisième option]  
d. [Quatrième option]  
Réponses correctes : [Indique les lettres des options correctes (ex. : a ou a, b, c), séparées par des virgules]

Règles :  
- Numérote chaque QCM exemple: "Question 1" .  
- Ne génère aucun texte supplémentaire hormis la numérotation et le QCM lui-même (pas d'introduction, de résumé, etc.).  
- Chaque question doit être précise, pertinente et basée sur un fait, une définition ou un concept clé du texte.  
- Les options a, b, c, d doivent être plausibles.  
- Alterne les types de QCM : environ la moitié des questions doivent avoir une seule réponse correcte, et l'autre moitié au moins deux réponses correctes (par exemple, a, b ou a, c, d). Si {nb_qcm} est impair, privilégie une répartition équilibrée (ex. : 3 questions à une réponse, 2 à plusieurs pour 5 QCM).  
- Évite les détails trop techniques ou spécifiques (ex. : dimensions exactes, fréquences précises) et concentre-toi sur les concepts généraux.  
- Sépare chaque QCM par exactement deux sauts de ligne (\n\n).  

Texte du cours :  
{text}
"""
    output = ollama.chat(model="gemma2:2b", messages=[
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
