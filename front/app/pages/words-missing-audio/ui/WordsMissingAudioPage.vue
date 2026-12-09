<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useWordStore } from '@/entities/word'
import { GenerateAudioButton, GenerateMissingButton } from '@/features/generate-audio'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjButton } from '@/shared/ui/DjButton'
import { DjEmptyState } from '@/shared/ui/DjEmptyState'
import { CategoryNav } from '@/widgets/category-nav'
import { WordList } from '@/widgets/word-list'

const { t } = useI18n()
const wordStore = useWordStore()

useHead({ title: t('missingAudio.title') })

const category = ref<string | null>(null)
const filters = computed(() => ({ category: category.value, query: '', hasAudio: false }))
const coverage = computed(() => wordStore.stats)

onMounted(() => wordStore.loadStats())

async function refreshAfterGeneration(): Promise<void> {
  wordStore.invalidateViews()
  await wordStore.loadStats()
}
</script>

<template>
  <div class="missing-page">
    <header class="missing-page__header">
      <h1 class="missing-page__title">
        {{ t('missingAudio.title') }}
      </h1>
      <DjAlert v-if="coverage">
        {{ t('missingAudio.coverage', { withAudio: coverage.withAudio, words: coverage.words }) }}
      </DjAlert>
    </header>

    <GenerateMissingButton @done="wordStore.invalidateViews()" />
    <CategoryNav v-model="category" />

    <WordList :filters="filters">
      <template #actions="{ word }">
        <GenerateAudioButton :word-id="word.id" @generated="refreshAfterGeneration" />
      </template>
      <template #empty>
        <DjEmptyState :title="t('missingAudio.allDone')" :hint="t('missingAudio.allDoneHint')">
          <DjButton route-name="study" variant="primary">
            {{ t('missingAudio.backToStudy') }}
          </DjButton>
        </DjEmptyState>
      </template>
    </WordList>
  </div>
</template>

<style lang="css" scoped>
.missing-page {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
}

.missing-page__header {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-3);
}

.missing-page__title {
  font-size: var(--dj-font-size-xl);
}
</style>
