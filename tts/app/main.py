"""Petit service HTTP autour d'edge-tts : texte + voix -> MP3.

edge-tts est un client non officiel du service de lecture a voix haute de Microsoft Edge.
Le service peut changer ou etre indisponible sans preavis : l'API appelante gere l'echec.
"""

import edge_tts
from fastapi import FastAPI, HTTPException, Response
from pydantic import BaseModel, Field

ALLOWED_VOICES = {"ar-MA-MounaNeural", "ar-MA-JamalNeural"}

app = FastAPI(title="Darija TTS", docs_url=None, redoc_url=None, openapi_url=None)


class SynthesizeRequest(BaseModel):
    text: str = Field(min_length=1, max_length=500)
    voice: str


@app.get("/health")
async def health() -> dict[str, str]:
    return {"status": "ok"}


@app.post("/synthesize")
async def synthesize(request: SynthesizeRequest) -> Response:
    if request.voice not in ALLOWED_VOICES:
        raise HTTPException(status_code=422, detail="Voix inconnue.")

    text = request.text.strip()
    if not text:
        raise HTTPException(status_code=422, detail="Texte vide.")

    audio = bytearray()
    try:
        async for chunk in edge_tts.Communicate(text, request.voice).stream():
            if chunk["type"] == "audio":
                audio.extend(chunk["data"])
    except Exception as error:  # le client edge-tts leve des erreurs reseau/protocole variees
        raise HTTPException(status_code=502, detail=f"Synthese indisponible : {type(error).__name__}") from error

    if not audio:
        raise HTTPException(status_code=502, detail="Synthese vide.")

    return Response(content=bytes(audio), media_type="audio/mpeg")
