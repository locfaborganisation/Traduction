# Darija

Application d'apprentissage du **darija** (arabe marocain) : vocabulaire par catégories (mots, expressions, verbes, sons...), prononciation en arabe, phonétique et traduction française, avec un clip audio par mot (voix générée, enregistrement personnel ou ancien clip importé).

Ce dépôt est une réécriture complète, « de la cave au grenier » : back-end en architecture propre, base de données, synthèse vocale et pile Docker. Le front vit dans `front/`.

| Dossier | Rôle |
|---|---|
| `api/` | API Symfony 8.2 / PHP 8.4, Doctrine ORM + Migrations, MySQL 8.4 |
| `tts/` | Petit service Python (FastAPI + `edge-tts`) qui transforme un texte arabe en MP3 |
| `front/` | Interface web (port 3060) |
| `docker-compose.yml` | Toute la pile, projet compose `darija` |
| `API_CONTRACT.md` | Contrat HTTP (routes et formes JSON) |

## Démarrer

```bash
make up                     # db + tts + api ; migrations et import des 380 mots au premier démarrage
curl localhost:8090/api/stats
```

`make up` attend que les trois services soient sains. L'API écoute sur http://localhost:8090 ; la base MySQL n'est **pas** publiée sur l'hôte.

Avec le front (service `front`, port 3060, derrière le profil compose `full`) :

```bash
docker compose --profile full up -d --build
```

Sans le profil, `docker compose up -d` démarre uniquement `db`, `tts` et `api`.

Arrêt : `make stop` (les volumes `db_data` et `audio_data` sont conservés ; `docker compose down -v` efface tout).

## Commandes

| Commande | Effet |
|---|---|
| `make up` / `make stop` | Démarre / arrête la pile |
| `make migrate` | Applique les migrations Doctrine |
| `make import` | Réimporte `api/data/vocabulary/*.csv` (idempotent, aucun doublon) |
| `make generate-missing LIMIT=20 VOICE=ar-MA-MounaNeural` | Génère les clips audio des mots qui n'en ont aucun |
| `make test` | PHPUnit : suites `unit`, `functional`, `http` (`make test-unit`, `test-functional`, `test-http`) |
| `make phpstan` | PHPStan niveau 9 |
| `make deptrac` | Deptrac : couches Domain / Infrastructure / Presentation par contexte |
| `make cs` / `make cs-fix` | PHP-CS-Fixer (vérification / correction) |
| `make quality` | cs + phpstan + deptrac + tests |

Tous les contrôles tournent dans l'image Docker de l'API ; les tests utilisent SQLite en mémoire (aucune base à démarrer) avec des doubles de test pour la synthèse vocale et le stockage.

## Import du vocabulaire

`app:vocabulary:import` lit `api/data/vocabulary/*.csv` : un fichier par catégorie (le nom du fichier est le code, par exemple `mots1`, `verbA-I`), sans en-tête, UTF-8, au format `français;phonétique;arabe[;urlAudio]`.

- **Idempotent** : un mot est identifié par sa catégorie, son français et son arabe ; relancer l'import ne crée rien en double.
- La 4e colonne, si présente, devient un clip `legacy` (URL distante conservée telle quelle, jamais téléchargée).
- Les libellés de catégories sont calculés depuis le code : `mots1` donne « Mots 1 », `verbA-I` donne « Verbes A-I », `d-m-y` donne « Jours, mois, années ».
- Lancé automatiquement au démarrage de l'API (après les migrations) ; relançable à la main avec `make import`.

Résultat sur les données fournies : **380 mots** dans **14 catégories**, dont **42 avec un clip legacy**.

## API

Contrat complet dans [`API_CONTRACT.md`](API_CONTRACT.md). Résumé :

| Route | Rôle |
|---|---|
| `GET /api/categories` | Catégories avec leur nombre de mots |
| `GET /api/words?category=&q=&hasAudio=&page=&perPage=` | Liste paginée et filtrée |
| `GET/PUT/DELETE /api/words/{id}`, `POST /api/words` | Lire, modifier, supprimer, créer un mot |
| `GET /api/voices` | Voix disponibles (Mouna, Jamal) |
| `POST /api/words/{id}/audio/generate` | Génère un clip avec la voix choisie |
| `POST /api/words/{id}/audio` | Envoie un enregistrement (multipart, champ `file`, ≤ 2 Mo) |
| `POST /api/audio/generate-missing` | Génère en lot les clips manquants |
| `GET /audio/{fichier}` | Sert un fichier audio (requêtes `Range` acceptées) |
| `GET /api/stats`, `GET /api/health` | Statistiques, santé |

Erreurs : `{ "error": "..." }` ou `{ "errors": { "champ": "message" } }` avec le bon code HTTP (404, 405, 422, 502 si la synthèse vocale échoue, 500).

**Clip préféré** : `Word.audio` expose le meilleur clip du mot, selon la règle `recorded` > `generated` > `legacy` (à égalité de source, le plus récent). Le champ `voice` est une chaîne vide pour un clip enregistré ou legacy.

CORS autorisé uniquement pour `http://localhost:3060`.

## Synthèse vocale

Le service `tts` expose `POST /synthesize {text, voice}` (réponse `audio/mpeg`) et `GET /health`, avec les voix `ar-MA-MounaNeural` et `ar-MA-JamalNeural`.

> **À savoir** : `edge-tts` est un client **non officiel** du service de lecture à voix haute de Microsoft Edge. Il peut cesser de fonctionner sans préavis (Microsoft a déjà durci l'accès, et une version trop ancienne du paquet reçoit un 403) et son usage relève des conditions de ce service : à réserver à un projet personnel. La version est épinglée dans `tts/requirements.txt`.
>
> Le domaine ne connaît que le port `SpeechSynthesizer` : pour passer à **Azure Speech** (service officiel, mêmes voix `ar-MA-*`), il suffit d'écrire un adaptateur d'infrastructure et de changer l'alias dans `api/config/services/speech.yaml`. Aucun use case ne change.

## Architecture de l'API

Deux contextes sous `api/src`, chacun en trois couches (`Domain`, `Infrastructure`, `Presentation`), plus un petit noyau `Shared` :

```
src/
├── Shared/        Transaction, IdentifierGenerator, Clock, exceptions, listener d'erreurs JSON
├── Vocabulary/    Word, Category
│   ├── Domain/Word/UseCase/{Register,Update,Retrieve,Remove,List,Import,Stats}
│   ├── Domain/Category/UseCase/List
│   ├── Infrastructure/   Doctrine (entités, repositories, mappers), controllers, ValueResolvers, commande d'import
│   └── Presentation/     presenters JSON
└── Speech/        AudioClip, Voice
    ├── Domain/AudioClip/UseCase/{Generate,Upload,GenerateMissing,RegisterLegacy,RemoveOfWord,RetrieveFile}
    ├── Domain/Voice/UseCase/List
    ├── Infrastructure/   HttpSpeechSynthesizer, LocalAudioStorage, Doctrine, controllers
    └── Presentation/     presenters JSON et console
```

Principes appliqués :

- **Domaine sans framework** : classes `final readonly`, `strict_types`, pas de `null` sauvage, entités propres à chaque opération (`WordRegister`, `WordUpdate`, `WordRetrieve`...).
- **Ports dans le domaine** (`SpeechSynthesizer`, `AudioStorage`, commandes et requêtes de persistance), **adaptateurs dans l'infrastructure** : `HttpSpeechSynthesizer` appelle le sidecar `tts`, `LocalAudioStorage` écrit dans le volume `audio_data` (servi sous `/audio/{fichier}`). Les doubles de test (en mémoire) vivent dans `tests/Double`.
- **Chaque use case** = interface + interactor + `Request` / `Response` + presenter ; les validations et la **transaction** sont des décorateurs visibles dans le câblage YAML, par exemple pour l'enregistrement d'un mot : validation de requête, puis transaction, puis politique (catégorie connue, pas de doublon), puis interactor. Un contrôleur par opération, des `ValueResolver` qui construisent les `Request`.
- **Câblage YAML explicite** (`api/config/services/*.yaml`, identifiants en snake_case) pour tout le domaine.
- **Lecture** par SQL (DBAL) avec jointure sur `audio_clip` ; **écriture** par Doctrine ORM.
- **Deptrac** (`api/deptrac.yaml`) interdit au domaine de dépendre de l'infrastructure, de la présentation ou d'un framework.
- Les tests HTTP couvrent chaque route du contrat (formes JSON, 404, 405, 422, 502, CORS).

Points d'attention :

- Un presenter JSON garde la réponse de la requête en cours (service non partagé) : l'API est prévue pour PHP classique (FrankenPHP hors mode worker).
- La génération en lot traite les mots séquentiellement : un mot dont la synthèse échoue reste « sans audio » et sera retenté au lot suivant.
- Un mot supprimé supprime ses clips en base et ses fichiers locaux ; les enregistrements successifs d'un même mot s'accumulent (seul le plus récent est exposé).
