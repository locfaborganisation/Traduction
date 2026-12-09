<script setup lang="ts">
import { computed, ref } from 'vue'
import { DeleteWordButton } from '@/features/manage-word'
import { SearchWordsInput, useWordSearch } from '@/features/search-words'
import { DjButton } from '@/shared/ui/DjButton'
import { DjSelect } from '@/shared/ui/DjSelect'
import { CategoryNav } from '@/widgets/category-nav'
import { WordList } from '@/widgets/word-list'

const { t } = useI18n()
const search = useWordSearch()

useHead({ title: t('words.title') })

const category = ref<string | null>(null)
const audioFilter = ref('')
const audioOptions = computed(() => [
  { value: '', label: t('words.audioFilter.all') },
  { value: 'with', label: t('words.audioFilter.with') },
  { value: 'without', label: t('words.audioFilter.without') },
])
const filters = computed(() => ({
  category: category.value,
  query: search.query.value,
  hasAudio: audioFilter.value === '' ? null : audioFilter.value === 'with',
}))
</script>

<template>
  <div class="words-page">
    <header class="words-page__header">
      <h1 class="words-page__title">
        {{ t('words.title') }}
      </h1>
      <div class="words-page__links">
        <DjButton route-name="word-new" variant="primary" icon="plus">
          {{ t('words.new') }}
        </DjButton>
        <DjButton route-name="words-missing-audio" icon="volume">
          {{ t('words.missingAudio') }}
        </DjButton>
      </div>
    </header>

    <CategoryNav v-model="category" />
    <div class="words-page__filters">
      <SearchWordsInput v-model="search.input.value" />
      <DjSelect v-model="audioFilter" :label="t('words.audioFilter.label')" :options="audioOptions" />
    </div>

    <WordList :filters="filters">
      <template #actions="{ word }">
        <DjButton
          route-name="word-edit"
          :route-params="{ id: word.id }"
          variant="ghost"
          icon="edit"
          icon-only
          :label="t('words.edit', { word: word.french })"
        />
        <DeleteWordButton :word-id="word.id" :word-label="word.french" />
      </template>
    </WordList>
  </div>
</template>

<style lang="css" scoped>
.words-page {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
}

.words-page__header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: var(--dj-space-3);
}

.words-page__title {
  font-size: var(--dj-font-size-xl);
}

.words-page__links {
  display: flex;
  flex-wrap: wrap;
  gap: var(--dj-space-2);
}

.words-page__filters {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(var(--dj-size-field-min), 1fr));
  gap: var(--dj-space-3);
  align-items: end;
}
</style>
