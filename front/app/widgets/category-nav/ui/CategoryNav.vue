<script setup lang="ts">
import { onMounted } from 'vue'
import { useCategoryStore } from '@/entities/category'
import { toErrorMessageKey } from '@/shared/lib/errors'
import { DjAlert } from '@/shared/ui/DjAlert'
import { DjChip } from '@/shared/ui/DjChip'

const selected = defineModel<string | null>({ default: null })

const { t } = useI18n()
const categoryStore = useCategoryStore()

onMounted(() => categoryStore.load())

function toggle(code: string, isSelected: boolean): void {
  selected.value = isSelected ? code : null
}
</script>

<template>
  <nav class="category-nav" :aria-label="t('categories.title')">
    <DjAlert v-if="categoryStore.failure()" tone="error">
      {{ t(toErrorMessageKey(categoryStore.failure())) }}
    </DjAlert>
    <ul class="category-nav__list">
      <li>
        <DjChip :model-value="selected === null" @update:model-value="selected = null">
          {{ t('categories.all') }}
        </DjChip>
      </li>
      <li v-for="category in categoryStore.categories" :key="category.code">
        <DjChip
          :model-value="selected === category.code"
          :badge="category.wordCount"
          @update:model-value="toggle(category.code, $event)"
        >
          {{ category.label }}
        </DjChip>
      </li>
    </ul>
  </nav>
</template>

<style lang="css" scoped>
.category-nav__list {
  display: flex;
  gap: var(--dj-space-2);
  margin: var(--dj-space-0);
  padding: var(--dj-space-0) var(--dj-space-0) var(--dj-space-2);
  overflow-x: auto;
  list-style: none;
  scrollbar-width: thin;
}

@media (width >= 48rem) {
  .category-nav__list {
    flex-wrap: wrap;
    overflow-x: visible;
  }
}
</style>
