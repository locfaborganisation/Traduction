import { resolve } from 'node:path'
import { allRoutes } from './app/app/router'

export default defineNuxtConfig({
  modules: ['@pinia/nuxt', '@nuxtjs/i18n', '@nuxt/eslint'],
  ssr: true,
  components: { dirs: [] },
  devtools: { enabled: false },
  app: {
    head: {
      htmlAttrs: { lang: 'fr' },
      title: 'Darija',
      meta: [
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'theme-color', content: '#14506b' },
      ],
    },
  },
  css: ['~/shared/styles/tokens.css', '~/shared/styles/base.css'],
  runtimeConfig: {
    public: {
      apiBaseUrl: 'http://localhost:8090',
    },
  },
  dir: {
    layouts: 'app/layouts',
    plugins: 'app/plugins',
    middleware: 'app/middleware',
  },
  routeRules: { '/**': { ssr: false } },
  compatibilityDate: '2026-01-01',
  typescript: { strict: true, typeCheck: false },
  hooks: {
    'pages:extend'(pages) {
      pages.splice(0, pages.length)
      for (const route of allRoutes) {
        pages.push({
          name: route.name,
          path: route.path,
          file: resolve(import.meta.dirname, 'app', route.file),
        })
      }
    },
  },
  eslint: { config: { stylistic: { commaDangle: 'always-multiline', braceStyle: 'stroustrup' } } },
  i18n: {
    strategy: 'no_prefix',
    defaultLocale: 'fr',
    restructureDir: 'app',
    langDir: 'app/translations',
    locales: [{ code: 'fr', language: 'fr-FR', name: 'Français', file: 'fr.json' }],
    detectBrowserLanguage: false,
    compilation: { strictMessage: false },
  },
})
