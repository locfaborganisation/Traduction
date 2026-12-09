<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useCategoryStore } from '@/entities/category'
import type { Word } from '@/entities/word'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjButton } from '@/shared/ui/DjButton'
import { DjField } from '@/shared/ui/DjField'
import { DjSelect } from '@/shared/ui/DjSelect'
import { useWordDraft } from '../model/useWordDraft'

const { wordId } = defineProps<{ wordId?: string }>()
const emit = defineEmits<{ saved: [word: Word] }>()

const { t } = useI18n()
const categoryStore = useCategoryStore()
const form = useWordDraft(() => wordId, word => emit('saved', word))

const categoryOptions = computed(() =>
  categoryStore.categories.map(category => ({ value: category.code, label: category.label })),
)

function errorOf(field: string): string | undefined {
  const local = form.fieldErrors.value[field]
  return local ? t(local) : form.serverFieldErrors.value[field]
}

onMounted(() => categoryStore.load())
</script>

<template>
  <form class="word-form" novalidate @submit.prevent="form.submit()">
    <DjField
      v-model="form.draft.french"
      :label="t('wordForm.french')"
      :error="errorOf('french')"
      lang="fr"
      required
    />
    <DjField
      v-model="form.draft.phonetic"
      :label="t('wordForm.phonetic')"
      :error="errorOf('phonetic')"
      required
    />
    <DjField
      v-model="form.draft.arabic"
      :label="t('wordForm.arabic')"
      :error="errorOf('arabic')"
      dir="rtl"
      lang="ar"
      required
    />
    <DjSelect
      v-model="form.draft.category"
      :label="t('wordForm.category')"
      :options="categoryOptions"
      :placeholder="t('wordForm.categoryPlaceholder')"
      :error="errorOf('category')"
    />
    <DjAlert v-if="form.failure.value && Object.keys(form.serverFieldErrors.value).length === 0" tone="error">
      {{ t(toErrorMessageKey(form.failure.value)) }}
    </DjAlert>
    <div class="word-form__actions">
      <DjButton
        type="submit"
        variant="primary"
        icon="check"
        :loading="form.isSaving.value"
      >
        {{ wordId ? t('wordForm.update') : t('wordForm.create') }}
      </DjButton>
      <DjButton route-name="words" variant="ghost">
        {{ t('common.cancel') }}
      </DjButton>
    </div>
  </form>
</template>

<style lang="css" scoped>
.word-form {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
}

.word-form__actions {
  display: flex;
  flex-wrap: wrap;
  gap: var(--dj-space-3);
}
</style>
