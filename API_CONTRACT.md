# Contrat d'API (v1) — Darija

Base : http://localhost:8090  (CORS autorisé pour http://localhost:3060). JSON, UTF-8.

## Vocabulaire
- GET  /api/categories -> [{ "code": "mots1", "label": "Mots 1", "wordCount": 46 }]
- GET  /api/words?category=&q=&hasAudio=true|false&page=1&perPage=50
  -> { "items": [Word], "total": 380, "page": 1, "perPage": 50 }
- GET  /api/words/{id} -> Word            (404 si inconnu)
- POST /api/words  { "french", "phonetic", "arabic", "category" } -> 201 Word (422 { "errors": {champ: message} })
- PUT  /api/words/{id}  mêmes champs -> Word
- DELETE /api/words/{id} -> 204

Word = { "id": "uuid", "french": "Bonjour", "phonetic": "Sba7 elkhir", "arabic": "صْباح الخير",
         "category": "expr2", "audio": AudioClip | null }
AudioClip = { "id": "uuid", "url": "http://localhost:8090/audio/<fichier>.mp3", "voice": "ar-MA-MounaNeural",
              "source": "generated" | "recorded" | "legacy" }
Le clip exposé dans Word.audio est le clip préféré : recorded > generated > legacy.

## Voix
- GET  /api/voices -> [{ "code": "ar-MA-MounaNeural", "label": "Mouna (féminin, marocain)", "gender": "female" }, { "code": "ar-MA-JamalNeural", ... "male" }]
- POST /api/words/{id}/audio/generate  { "voice": "ar-MA-MounaNeural" } -> 201 AudioClip
- POST /api/words/{id}/audio  (multipart/form-data, champ "file": audio webm/ogg/mp3/wav ≤ 2 Mo) -> 201 AudioClip (source "recorded")
- POST /api/audio/generate-missing { "voice": "...", "limit": 20 } -> 200 { "generated": 20, "failed": 0, "remaining": 318 }
- GET  /audio/{fichier} -> le fichier audio (Content-Type audio/mpeg etc.)

## Divers
- GET /api/stats -> { "words": 380, "withAudio": 42, "byCategory": [{ "code": "mots1", "words": 46, "withAudio": 6 }] }
- GET /api/health -> { "status": "ok" }
Erreurs : { "error": "message" } ou { "errors": {...} } avec le bon code HTTP.
Ports hôte : api 8090, front 3060. Projet docker compose : `darija`.
