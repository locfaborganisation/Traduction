import { fileURLToPath } from 'node:url'
import vue from '@vitejs/plugin-vue'
import { defineConfig } from 'vitest/config'
import { defineVitestProject } from '@nuxt/test-utils/config'

export default defineConfig({
  test: {
    globals: true,
    projects: [
      {
        plugins: [vue()],
        resolve: { alias: { '@': fileURLToPath(new URL('./app', import.meta.url)) } },
        test: {
          name: 'unit',
          environment: 'node',
          include: ['app/**/__tests__/**/*.test.ts'],
        },
      },
      await defineVitestProject({
        test: {
          name: 'nuxt',
          environment: 'nuxt',
          include: ['test/nuxt/**/*.spec.ts'],
        },
      }),
    ],
  },
})
