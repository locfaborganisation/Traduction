<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { AudioSourceBadge } from '@/entities/audio-clip'
import { useCategoryStore } from '@/entities/category'
import { useWordStore } from '@/entities/word'
import type { Word, WordFilters } from '@/entities/word'
import { PlayAudioButton } from '@/features/play-audio'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjArabicText } from '@/shared/ui/DjArabicText'
import { DjButton } from '@/shared/ui/DjButton'
import { DjEmptyState } from '@/shared/ui/DjEmptyState'
import { DjSpinner } from '@/shared/ui/DjSpinner'
import { buildPageCount } from '../lib/buildPageCount'

const { filters, perPage = 20 } = defineProps<{ filters: WordFilters, perPage?: number }>()

defineSlots<{
  actions?: (props: { word: Word }) => unknown
  empty?: () => unknown
}>()

const { t } = useI18n()
const wordStore = useWordStore()
const categoryStore = useCategoryStore()

const page = ref(1)
const view = computed(() => wordStore.getView(filters, page.value))
const words = computed(() => wordStore.wordsOf(view.value))
const isLoading = computed(() => wordStore.isViewPending(filters, page.value))
const failure = computed(() => wordStore.viewFailure(filters, page.value))
const pageCount = computed(() => buildPageCount(view.value?.total ?? 0, perPage))

watch(
  () => JSON.stringify(filters),
  () => {
    page.value = 1
  },
)

watch(
  [() => JSON.stringify(filters), page, () => view.value === null],
  () => {
    void categoryStore.load()
    void wordStore.loadPage(filters, page.value, perPage)
  },
  { immediate: true },
)

watch(view, (current) => {
  if (current && current.ids.length === 0 && page.value > 1) {
    page.value -= 1
  }
})
</script>

<template>
  <section class="word-list" :aria-label="t('words.listTitle')" :aria-busy="isLoading">
    <p v-if="view" class="word-list__total">
      {{ t('words.total', { count: view.total }) }}
    </p>

    <DjSpinner v-if="isLoading && !view" :label="t('common.loading')" />

    <template v-else-if="failure && !view">
      <DjAlert tone="error">
        {{ t(toErrorMessageKey(failure)) }}
      </DjAlert>
      <DjButton @click="wordStore.loadPage(filters, page, perPage, true)">
        {{ t('common.retry') }}
      </DjButton>
    </template>

    <template v-else-if="view && words.length === 0">
      <slot name="empty">
        <DjEmptyState :title="t('words.empty')" />
      </slot>
    </template>

    <ul v-else class="word-list__items">
      <li v-for="word in words" :key="word.id" class="word-list__item">
        <div class="word-list__texts">
          <p class="word-list__french">
            {{ word.french }}
          </p>
          <p class="word-list__phonetic">
            {{ word.phonetic }}
          </p>
          <DjArabicText>{{ word.arabic }}</DjArabicText>
          <p class="word-list__meta">
            <span>{{ categoryStore.labelOf(word.category) }}</span>
            <AudioSourceBadge v-if="word.audio" :source="word.audio.source" />
            <span v-else>{{ t('audio.none') }}</span>
          </p>
        </div>
        <div class="word-list__actions">
          <PlayAudioButton :clip="word.audio" />
          <slot name="actions" :word="word" />
        </div>
      </li>
    </ul>

    <nav v-if="pageCount > 1" class="word-list__pager" :aria-label="t('words.pagination')">
      <DjButton :disabled="page <= 1" @click="page -= 1">
        {{ t('common.previous') }}
      </DjButton>
      <span>{{ t('words.page', { page, pageCount }) }}</span>
      <DjButton :disabled="page >= pageCount" @click="page += 1">
        {{ t('common.next') }}
      </DjButton>
    </nav>
  </section>
</template>

<style lang="css" scoped>
.word-list {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-3);
}

.word-list__total {
  color: var(--dj-color-text-muted);
  font-size: var(--dj-font-size-sm);
}

.word-list__items {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-2);
  margin: var(--dj-space-0);
  padding: var(--dj-space-0);
  list-style: none;
}

.word-list__item {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: var(--dj-space-3);
  padding: var(--dj-space-3) var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border);
  border-radius: var(--dj-radius-md);
  background: var(--dj-color-surface);
}

.word-list__texts {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  min-width: 0;
}

.word-list__french {
  font-weight: var(--dj-font-weight-medium);
}

.word-list__phonetic {
  color: var(--dj-color-accent);
  font-size: var(--dj-font-size-sm);
  font-style: italic;
}

.word-list__meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: var(--dj-space-2);
  color: var(--dj-color-text-muted);
  font-size: var(--dj-font-size-xs);
}

.word-list__actions {
  display: flex;
  align-items: center;
  gap: var(--dj-space-2);
}

.word-list__pager {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: var(--dj-space-3);
}
</style>
