<script setup lang="ts">
import { computed, watch } from 'vue'
import { useWordStore } from '@/entities/word'
import { StudyActions, useStudySessionStore } from '@/features/study-session'
import { PlayAudioButton, usePlayAudio } from '@/features/play-audio'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjArabicText } from '@/shared/ui/DjArabicText'
import { DjButton } from '@/shared/ui/DjButton'
import { DjEmptyState } from '@/shared/ui/DjEmptyState'
import { DjSpinner } from '@/shared/ui/DjSpinner'
import { buildStudyFilters } from '../lib/buildStudyFilters'

const { categoryCode, query } = defineProps<{ categoryCode: string | null, query: string }>()

const { t } = useI18n()
const wordStore = useWordStore()
const study = useStudySessionStore()
const player = usePlayAudio()

const filters = computed(() => buildStudyFilters(categoryCode, query, study.settings.soundOnly))
const view = computed(() => wordStore.getView(filters.value, 'all'))
const isLoading = computed(() => wordStore.isViewPending(filters.value, 'all'))
const failure = computed(() => wordStore.viewFailure(filters.value, 'all'))
const faces = computed(() => study.faces)
const isSoundOnly = computed(() => study.settings.soundOnly)

watch(
  () => [JSON.stringify(filters.value), view.value === null],
  () => wordStore.loadAll(filters.value),
  { immediate: true },
)

watch(
  () => view.value?.ids.join(','),
  () => {
    if (view.value) {
      study.start(view.value.ids)
    }
  },
  { immediate: true },
)

watch(
  () => study.currentWord?.id,
  (id, previousId) => {
    if (isSoundOnly.value && id && previousId) {
      player.play(study.currentWord?.audio ?? null)
    }
  },
)
</script>

<template>
  <section class="flashcard" :aria-label="t('study.card.title')">
    <DjSpinner v-if="isLoading && !view" :label="t('common.loading')" />

    <template v-else-if="failure && !view">
      <DjAlert tone="error">
        {{ t(toErrorMessageKey(failure)) }}
      </DjAlert>
      <DjButton @click="wordStore.loadAll(filters, true)">
        {{ t('common.retry') }}
      </DjButton>
    </template>

    <DjEmptyState
      v-else-if="!faces"
      :title="isSoundOnly ? t('study.card.emptySound') : t('study.card.empty')"
      :hint="isSoundOnly ? t('study.card.emptySoundHint') : t('study.card.emptyHint')"
    >
      <DjButton route-name="words" icon="plus">
        {{ t('study.card.manageWords') }}
      </DjButton>
    </DjEmptyState>

    <template v-else>
      <div class="flashcard__question">
        <template v-if="isSoundOnly">
          <p class="flashcard__prompt">
            {{ t('study.card.listen') }}
          </p>
          <PlayAudioButton :clip="study.currentWord?.audio ?? null" large />
        </template>
        <template v-else>
          <p class="flashcard__prompt">
            {{ faces.question.isArabic ? t('study.card.translateDarija') : t('study.card.translateFrench') }}
          </p>
          <DjArabicText v-if="faces.question.isArabic" size="lg">
            {{ faces.question.text }}
          </DjArabicText>
          <p v-else class="flashcard__text">
            {{ faces.question.text }}
          </p>
          <PlayAudioButton :clip="study.currentWord?.audio ?? null" />
        </template>
      </div>

      <div class="flashcard__answer" aria-live="polite">
        <template v-if="study.isRevealed">
          <template v-if="isSoundOnly">
            <p class="flashcard__text flashcard__text--secondary">
              {{ faces.question.isArabic ? '' : faces.question.text }}
            </p>
          </template>
          <DjArabicText v-if="faces.answer.isArabic" size="lg">
            {{ faces.answer.text }}
          </DjArabicText>
          <p v-else class="flashcard__text">
            {{ faces.answer.text }}
          </p>
          <p class="flashcard__phonetic">
            {{ faces.phonetic }}
          </p>
        </template>
        <template v-else-if="study.hintText">
          <p class="flashcard__hint" :dir="faces.answer.isArabic ? 'rtl' : 'ltr'" :lang="faces.answer.isArabic ? 'ar' : 'fr'">
            {{ study.hintText }}…
          </p>
        </template>
        <p v-else class="flashcard__placeholder">
          {{ t('study.card.hidden') }}
        </p>
      </div>

      <StudyActions />
    </template>
  </section>
</template>

<style lang="css" scoped>
.flashcard {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-5);
  align-items: center;
  min-height: var(--dj-size-card-min-height);
  padding: var(--dj-space-5) var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border);
  border-radius: var(--dj-radius-lg);
  background: var(--dj-color-surface);
  box-shadow: var(--dj-shadow-md);
  text-align: center;
}

.flashcard__question,
.flashcard__answer {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--dj-space-2);
  width: 100%;
}

.flashcard__answer {
  min-height: var(--dj-space-7);
  padding-top: var(--dj-space-4);
  border-top: var(--dj-border-width) dashed var(--dj-color-border);
}

.flashcard__prompt {
  color: var(--dj-color-text-muted);
  font-size: var(--dj-font-size-xs);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.flashcard__text {
  font-size: var(--dj-font-size-2xl);
  font-weight: var(--dj-font-weight-bold);
  overflow-wrap: anywhere;
}

.flashcard__text--secondary {
  color: var(--dj-color-text-muted);
  font-size: var(--dj-font-size-lg);
}

.flashcard__phonetic {
  color: var(--dj-color-accent);
  font-size: var(--dj-font-size-lg);
  font-style: italic;
}

.flashcard__hint {
  font-size: var(--dj-font-size-xl);
  letter-spacing: 0.08em;
}

.flashcard__placeholder {
  color: var(--dj-color-text-muted);
}
</style>
