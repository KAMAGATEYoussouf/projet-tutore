import requests

def generate_qcm(cours: str, num_questions: int = 5):
    prompt = (
        f"Génère {num_questions} QCM avec 4 choix de réponse chacun à partir du texte suivant :\n\n"
        f"{cours}\n\n"
        "Format attendu :\n"
        "Question : ...\n"
        "❍ a. ...\n❍ b. ...\n❍ c. ...\n❍ d. ...\n"
        "Réponse correcte : ...\n\n"
    )

    try:
        response = requests.post(
            "http://localhost:11434/api/generate",
            json={"model": "llama3.2:latest", "prompt": prompt, "stream": False}
        )
        data = response.json()
        return data["response"]
    except Exception as e:
        return f"Erreur de génération : {e}"
