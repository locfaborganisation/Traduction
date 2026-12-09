<script setup lang="ts">
import { DjButton } from '@/shared/ui/DjButton'
import { useStudySessionStore } from '../model/useStudySessionStore'

const { t } = useI18n()
const store = useStudySessionStore()
</script>

<template>
  <div class="study-actions">
    <DjButton
      v-if="!store.isRevealed"
      variant="primary"
      icon="eye"
      @click="store.reveal()"
    >
      {{ t('study.actions.reveal') }}
    </DjButton>
    <DjButton
      v-else
      variant="primary"
      icon="next"
      @click="store.next()"
    >
      {{ t('study.actions.next') }}
    </DjButton>
    <DjButton
      icon="bulb"
      :disabled="!store.canHint"
      @click="store.hint()"
    >
      {{ t('study.actions.hint') }}
    </DjButton>
    <DjButton
      v-if="!store.isRevealed"
      variant="ghost"
      icon="next"
      @click="store.next()"
    >
      {{ t('study.actions.skip') }}
    </DjButton>
  </div>
</template>

<style lang="css" scoped>
.study-actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: var(--dj-space-3);
}
</style>
