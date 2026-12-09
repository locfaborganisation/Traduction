<script setup lang="ts">
import { useRouter } from 'vue-router'
import { WordForm } from '@/features/manage-word'

const { t } = useI18n()
const router = useRouter()

useHead({ title: t('wordForm.createTitle') })

function goToWords(): void {
  void router.push({ name: 'words' })
}
</script>

<template>
  <div class="word-page">
    <h1 class="word-page__title">
      {{ t('wordForm.createTitle') }}
    </h1>
    <WordForm @saved="goToWords" />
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
