# Darija — front-end

Application d'apprentissage du darija (arabe marocain) : cartes de révision, audio (lecture, génération, enregistrement micro) et gestion du vocabulaire.

- Nuxt 4, Vue 3, TypeScript strict, Pinia (setup-stores), `@nuxtjs/i18n` (français, structure prête pour d'autres langues)
- Architecture Feature-Sliced Design sous `app/` : `app` → `pages` → `widgets` → `features` → `entities` → `shared`
- Tests Vitest, ESLint (règles de frontières entre couches avec `eslint-plugin-boundaries`), Stylelint (valeurs CSS issues des tokens `--dj-*`)

L'API est décrite par `../API_CONTRACT.md` (par défaut `http://localhost:8090`). Le front est servi sur le port hôte 3060.

## Démarrer

```bash
pnpm install
pnpm mock-api          # API factice sur :8090 (sans l'API réelle)
pnpm dev               # http://localhost:3060
```

Avec l'API réelle (docker compose à la racine), ne lancez pas `pnpm mock-api`.

Variable d'exécution : `NUXT_PUBLIC_API_BASE_URL` (défaut `http://localhost:8090`), lue par le navigateur.

## Commandes

| Commande | Rôle |
| --- | --- |
| `pnpm lint` | ESLint (dont frontières FSD) + Stylelint (tokens) |
| `pnpm typecheck` | `vue-tsc --noEmit` |
| `pnpm test` | Vitest : projet `unit` (`app/**/__tests__/`) et projet `nuxt` (`test/nuxt/`) |
| `pnpm build` | Build Nitro, serveur dans `.output/` |
| `pnpm preview` | Lance le build (`PORT`, `NUXT_PUBLIC_API_BASE_URL` pris en compte) |

## Docker

```bash
docker build -t darija-front .
docker run -p 3060:3000 -e NUXT_PUBLIC_API_BASE_URL=http://localhost:8090 darija-front
```

Image multi-étapes (node 24), serveur Nuxt sur le port 3000 du conteneur.

## Structure

```
app/
  app/        routes (router/routes), layout, traductions (translations/fr.json)
  pages/      study, words, words-missing-audio, word-new, word-edit
  widgets/    flashcard, word-list, category-nav, audio-toolbar, study-stats
  features/   study-session, search-words, play-audio, generate-audio,
              record-audio, manage-word, choose-voice
  entities/   word, category, voice, audio-clip
  shared/     api (useHttp), lib, ui (composants Dj*), styles (tokens), types
tests/mock-api/  serveur factice du contrat d'API
test/nuxt/       tests en environnement Nuxt
```

Règles : imports uniquement vers le bas, un `index.ts` par tranche, HTTP seulement dans `entities/<entité>/api/` via `useHttp()`, échanges entre entités par `@x`, navigation par nom de route, `t()` de `useI18n()`.

## Routes

`study` (`/`, paramètre `?category=`), `words` (`/words`), `words-missing-audio` (`/words/missing-audio`), `word-new` (`/words/new`), `word-edit` (`/words/:id/edit`).

## Ajouter une langue

Créer `app/app/translations/<code>.json` (mêmes clés que `fr.json`, vérifié par un test), puis déclarer la locale dans `i18n.locales` de `nuxt.config.ts`.

## Limites connues

Le microphone et la lecture audio dépendent du navigateur (permission micro, HTTPS ou localhost). Le front est rendu côté navigateur (`ssr: false` par route) pour que la configuration d'exécution soit injectée par le serveur Nuxt.
