import boundaries from 'eslint-plugin-boundaries'
import withNuxt from './.nuxt/eslint.config.mjs'

const SLICE_LAYERS = ['pages', 'widgets', 'features', 'entities']

const LAYERS_BELOW = {
  app: ['pages', 'widgets', 'features', 'entities', 'shared'],
  pages: ['widgets', 'features', 'entities', 'shared'],
  widgets: ['features', 'entities', 'shared'],
  features: ['entities', 'shared'],
  entities: ['shared'],
  shared: [],
}

function buildPolicies() {
  return Object.entries(LAYERS_BELOW).map(([layer, allowed]) => {
    const allow = [
      { to: { element: { type: allowed.filter(target => SLICE_LAYERS.includes(target)), internalPath: 'index.ts' } } },
      { to: { element: { type: allowed.filter(target => !SLICE_LAYERS.includes(target)) } } },
    ]
    if (layer === 'entities') {
      allow.push({ to: { element: { type: 'entities', internalPath: '@x/*.ts' } } })
    }
    if (layer === 'app') {
      allow.push({ to: { element: { type: 'app' } } })
    }
    return { from: { element: { type: layer } }, allow }
  })
}

export default withNuxt(
  {
    files: ['app/**/*.{ts,vue}'],
    plugins: { boundaries },
    settings: {
      'import/resolver': { typescript: { alwaysTryTypes: true } },
      'boundaries/elements': [
        { type: 'pages', pattern: 'app/pages/*', capture: ['slice'] },
        { type: 'widgets', pattern: 'app/widgets/*', capture: ['slice'] },
        { type: 'features', pattern: 'app/features/*', capture: ['slice'] },
        { type: 'entities', pattern: 'app/entities/*', capture: ['slice'] },
        { type: 'shared', pattern: 'app/shared' },
        { type: 'app', pattern: ['app/app/**', 'app/app.vue'], partialMatch: false },
      ],
    },
    rules: {
      'boundaries/dependencies': ['error', { default: 'disallow', policies: buildPolicies() }],
    },
  },
  {
    files: ['app/**/*.{ts,vue}'],
    rules: {
      'no-restricted-syntax': ['error',
        { selector: 'Identifier[name="$t"]', message: 'Use t() from useI18n(), never $t.' },
        { selector: 'TSAsExpression[expression.type="TSAsExpression"][expression.typeAnnotation.type="TSUnknownKeyword"]', message: 'No "as unknown as".' },
      ],
      'no-restricted-globals': ['error', { name: '$fetch', message: 'HTTP goes through useHttp() in shared/api, called from entities/<entity>/api only.' }],
      'vue/block-order': ['error', { order: ['script', 'template', 'style'] }],
      'vue/no-v-html': 'error',
      'vue/multi-word-component-names': 'off',
      'vue/max-attributes-per-line': 'off',
    },
  },
  {
    files: ['app/shared/api/useHttp.ts'],
    rules: { 'no-restricted-globals': 'off' },
  },
  {
    files: ['app/**/__tests__/**/*.ts'],
    rules: { 'boundaries/dependencies': 'off' },
  },
)
