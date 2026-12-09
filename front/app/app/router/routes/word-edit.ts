import type { AppRoute } from '../types'

export const wordEditRoute: AppRoute = {
  name: 'word-edit',
  path: '/words/:id/edit',
  file: 'pages/word-edit/ui/WordEditPage.vue',
}
