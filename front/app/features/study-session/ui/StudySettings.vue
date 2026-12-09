<script setup lang="ts">
import { computed } from 'vue'
import { DjSegmented } from '@/shared/ui/DjSegmented'
import { DjSwitch } from '@/shared/ui/DjSwitch'
import { useStudySessionStore } from '../model/useStudySessionStore'
import type { StudyDirection, StudyOrder } from '../model/types'

const { t } = useI18n()
const store = useStudySessionStore()

const direction = computed({
  get: () => store.settings.direction,
  set: (value: string) => store.setDirection(value as StudyDirection),
})
const order = computed({
  get: () => store.settings.order,
  set: (value: string) => store.setOrder(value as StudyOrder),
})
const allVisible = computed({
  get: () => store.settings.allVisible,
  set: (value: boolean) => store.setFlag('allVisible', value),
})
const soundOnly = computed({
  get: () => store.settings.soundOnly,
  set: (value: boolean) => store.setFlag('soundOnly', value),
})
const showStats = computed({
  get: () => store.settings.showStats,
  set: (value: boolean) => store.setFlag('showStats', value),
})

const directionOptions = computed(() => [
  { value: 'french-to-darija', label: t('study.settings.frenchToDarija') },
  { value: 'darija-to-french', label: t('study.settings.darijaToFrench') },
])
const orderOptions = computed(() => [
  { value: 'random', label: t('study.settings.random') },
  { value: 'sequential', label: t('study.settings.sequential') },
])
</script>

<template>
  <section class="study-settings" :aria-label="t('study.settings.title')">
    <DjSegmented v-model="direction" :legend="t('study.settings.direction')" :options="directionOptions" />
    <DjSegmented v-model="order" :legend="t('study.settings.order')" :options="orderOptions" />
    <div class="study-settings__switches">
      <DjSwitch v-model="allVisible">
        {{ t('study.settings.allVisible') }}
      </DjSwitch>
      <DjSwitch v-model="soundOnly">
        {{ t('study.settings.soundOnly') }}
      </DjSwitch>
      <DjSwitch v-model="showStats">
        {{ t('study.settings.showStats') }}
      </DjSwitch>
    </div>
  </section>
</template>

<style lang="css" scoped>
.study-settings {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(var(--dj-size-field-min), 1fr));
  gap: var(--dj-space-3) var(--dj-space-4);
  padding: var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border);
  border-radius: var(--dj-radius-lg);
  background: var(--dj-color-surface);
}

.study-settings__switches {
  display: flex;
  flex-wrap: wrap;
  grid-column: 1 / -1;
  gap: var(--dj-space-1) var(--dj-space-5);
}
</style>
