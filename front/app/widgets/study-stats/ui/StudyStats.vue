<script setup lang="ts">
import { computed } from 'vue'
import { useStudySessionStore } from '@/features/study-session'

const { t } = useI18n()
const store = useStudySessionStore()

const position = computed(() => store.deckSize === 0 ? 0 : store.position + 1)
const entries = computed(() => [
  { key: 'seen', label: t('study.stats.seen'), value: store.stats.seen },
  { key: 'revealed', label: t('study.stats.revealed'), value: store.stats.revealed },
  { key: 'hints', label: t('study.stats.hints'), value: store.stats.hints },
  { key: 'rounds', label: t('study.stats.rounds'), value: store.stats.rounds },
])
</script>

<template>
  <section class="study-stats" :aria-label="t('study.stats.title')">
    <p class="study-stats__position">
      {{ t('study.stats.position', { position, total: store.deckSize }) }}
    </p>
    <progress class="study-stats__progress" :value="position" :max="Math.max(store.deckSize, 1)" />
    <dl class="study-stats__list">
      <div v-for="entry in entries" :key="entry.key" class="study-stats__entry">
        <dt>{{ entry.label }}</dt>
        <dd>{{ entry.value }}</dd>
      </div>
    </dl>
  </section>
</template>

<style lang="css" scoped>
.study-stats {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-2);
  padding: var(--dj-space-4);
  border: var(--dj-border-width) solid var(--dj-color-border);
  border-radius: var(--dj-radius-lg);
  background: var(--dj-color-surface);
}

.study-stats__position {
  font-weight: var(--dj-font-weight-medium);
}

.study-stats__progress {
  width: 100%;
  height: var(--dj-space-2);
  accent-color: var(--dj-color-primary);
}

.study-stats__list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(var(--dj-space-7), 1fr));
  gap: var(--dj-space-3);
  margin: var(--dj-space-0);
}

.study-stats__entry {
  display: flex;
  flex-direction: column;
  font-size: var(--dj-font-size-xs);
  color: var(--dj-color-text-muted);
}

.study-stats__entry dd {
  margin: var(--dj-space-0);
  color: var(--dj-color-text);
  font-size: var(--dj-font-size-lg);
  font-weight: var(--dj-font-weight-bold);
}
</style>
