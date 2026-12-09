<script setup lang="ts">
import { DjButton } from '@/shared/ui/DjButton'
import { DjField } from '@/shared/ui/DjField'

const input = defineModel<string>({ default: '' })

const { t } = useI18n()
</script>

<template>
  <div class="search-words">
    <DjField
      v-model="input"
      type="search"
      :label="t('search.label')"
      :placeholder="t('search.placeholder')"
    />
    <DjButton
      v-if="input !== ''"
      class="search-words__clear"
      variant="ghost"
      icon="close"
      icon-only
      :label="t('search.clear')"
      @click="input = ''"
    />
  </div>
</template>

<style lang="css" scoped>
.search-words {
  position: relative;
}

.search-words__clear {
  position: absolute;
  inset-block-end: var(--dj-space-0);
  inset-inline-end: var(--dj-space-0);
}
</style>
