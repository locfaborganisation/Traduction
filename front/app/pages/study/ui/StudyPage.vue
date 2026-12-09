<script setup lang="ts">
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useStudySessionStore, StudySettings } from '@/features/study-session'
import { SearchWordsInput, useWordSearch } from '@/features/search-words'
import { AudioToolbar } from '@/widgets/audio-toolbar'
import { CategoryNav } from '@/widgets/category-nav'
import { Flashcard } from '@/widgets/flashcard'
import { StudyStats } from '@/widgets/study-stats'
import { WordList } from '@/widgets/word-list'

const { t } = useI18n()
const route = useRoute()
const router = useRouter()
const study = useStudySessionStore()
const search = useWordSearch()

useHead({ title: t('study.title') })

const category = computed<string | null>({
  get: () => typeof route.query.category === 'string' ? route.query.category : null,
  set: (code) => {
    void router.replace({ name: 'study', query: code ? { category: code } : {} })
  },
})
const listFilters = computed(() => ({
  category: category.value,
  query: search.query.value,
  hasAudio: study.settings.soundOnly ? true : null,
}))
</script>

<template>
  <div class="study-page">
    <h1 class="study-page__title">
      {{ t('study.title') }}
    </h1>

    <details class="study-page__settings">
      <summary>{{ t('study.settings.title') }}</summary>
      <StudySettings />
    </details>

    <CategoryNav v-model="category" />
    <SearchWordsInput v-model="search.input.value" />

    <WordList v-if="study.settings.allVisible" :filters="listFilters" :per-page="50" />

    <template v-else>
      <Flashcard :category-code="category" :query="search.query.value" />
      <StudyStats v-if="study.settings.showStats" />
      <AudioToolbar v-if="study.currentWord" :word="study.currentWord" />
    </template>
  </div>
</template>

<style lang="css" scoped>
.study-page {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
}

.study-page__title {
  font-size: var(--dj-font-size-xl);
}

.study-page__settings summary {
  min-height: var(--dj-size-touch);
  padding-block: var(--dj-space-2);
  font-weight: var(--dj-font-weight-medium);
  cursor: pointer;
}
</style>
