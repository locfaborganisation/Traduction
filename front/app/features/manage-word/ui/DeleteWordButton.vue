<script setup lang="ts">
import { computed, ref } from 'vue'
import { useWordStore } from '@/entities/word'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjButton } from '@/shared/ui/DjButton'

const { wordId, wordLabel } = defineProps<{ wordId: string, wordLabel: string }>()
const emit = defineEmits<{ deleted: [] }>()

const { t } = useI18n()
const wordStore = useWordStore()

const isConfirming = ref(false)
const key = computed(() => `delete:${wordId}`)
const isPending = computed(() => wordStore.isPending(key.value))
const failure = computed(() => wordStore.failureOf(key.value))

async function confirmDelete(): Promise<void> {
  if (await wordStore.remove(wordId)) {
    emit('deleted')
  }
  isConfirming.value = false
}
</script>

<template>
  <div class="delete-word">
    <DjButton
      v-if="!isConfirming"
      variant="ghost"
      icon="trash"
      icon-only
      :label="t('wordForm.delete', { word: wordLabel })"
      @click="isConfirming = true"
    />
    <div v-else class="delete-word__confirm" role="group" :aria-label="t('wordForm.confirmDelete', { word: wordLabel })">
      <DjButton variant="danger" :loading="isPending" @click="confirmDelete">
        {{ t('wordForm.confirmYes') }}
      </DjButton>
      <DjButton variant="ghost" :disabled="isPending" @click="isConfirming = false">
        {{ t('common.cancel') }}
      </DjButton>
    </div>
    <p v-if="failure" class="delete-word__error" role="alert">
      {{ t(toErrorMessageKey(failure)) }}
    </p>
  </div>
</template>

<style lang="css" scoped>
.delete-word__confirm {
  display: flex;
  gap: var(--dj-space-2);
}

.delete-word__error {
  color: var(--dj-color-danger);
  font-size: var(--dj-font-size-xs);
}
</style>
