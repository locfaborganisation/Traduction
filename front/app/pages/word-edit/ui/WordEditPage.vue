<script setup lang="ts">
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useWordStore } from '@/entities/word'
import { WordForm } from '@/features/manage-word'
import { AudioToolbar } from '@/widgets/audio-toolbar'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjButton } from '@/shared/ui/DjButton'
import { DjSpinner } from '@/shared/ui/DjSpinner'

const { t } = useI18n()
const route = useRoute()
const router = useRouter()
const wordStore = useWordStore()

useHead({ title: t('wordForm.editTitle') })

const wordId = computed(() => String(route.params.id))
const word = computed(() => wordStore.getById(wordId.value))
const isLoading = computed(() => wordStore.isWordPending(wordId.value))
const failure = computed(() => wordStore.wordFailure(wordId.value))

function goToWords(): void {
  void router.push({ name: 'words' })
}
</script>

<template>
  <div class="word-page">
    <h1 class="word-page__title">
      {{ t('wordForm.editTitle') }}
    </h1>
    <template v-if="failure && !word">
      <DjAlert tone="error">
        {{ t(toErrorMessageKey(failure)) }}
      </DjAlert>
      <DjButton route-name="words">
        {{ t('wordForm.backToWords') }}
      </DjButton>
    </template>
    <DjSpinner v-else-if="isLoading && !word" :label="t('common.loading')" />
    <template v-else>
      <WordForm :word-id="wordId" @saved="goToWords" />
      <AudioToolbar v-if="word" :word="word" />
    </template>
  </div>
</template>

<style lang="css" scoped>
.word-page {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
}

.word-page__title {
  font-size: var(--dj-font-size-xl);
}
</style>
