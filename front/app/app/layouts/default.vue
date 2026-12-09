<script setup lang="ts">
const { t } = useI18n()

const links = [
  { name: 'study', labelKey: 'nav.study' },
  { name: 'words', labelKey: 'nav.words' },
  { name: 'words-missing-audio', labelKey: 'nav.missingAudio' },
] as const
</script>

<template>
  <div class="layout">
    <a class="layout__skip" href="#content">{{ t('nav.skip') }}</a>
    <header class="layout__header">
      <div class="layout__bar">
        <NuxtLink class="layout__brand" :to="{ name: 'study' }">
          <span class="layout__brand-latin">Darija</span>
          <span class="layout__brand-arabic" dir="rtl" lang="ar">دارجة</span>
        </NuxtLink>
        <nav class="layout__nav" :aria-label="t('nav.main')">
          <NuxtLink
            v-for="link in links"
            :key="link.name"
            class="layout__link"
            :to="{ name: link.name }"
          >
            {{ t(link.labelKey) }}
          </NuxtLink>
        </nav>
      </div>
    </header>
    <main id="content" class="layout__content">
      <slot />
    </main>
  </div>
</template>

<style lang="css" scoped>
.layout__skip {
  position: absolute;
  inset-inline-start: var(--dj-space-2);
  inset-block-start: calc(-1 * var(--dj-space-7));
  padding: var(--dj-space-2) var(--dj-space-3);
  border-radius: var(--dj-radius-sm);
  background: var(--dj-color-surface);
}

.layout__skip:focus {
  inset-block-start: var(--dj-space-2);
  z-index: calc(var(--dj-z-header) + 1);
}

.layout__header {
  position: sticky;
  inset-block-start: var(--dj-space-0);
  z-index: var(--dj-z-header);
  border-bottom: var(--dj-border-width) solid var(--dj-color-border);
  background: var(--dj-color-surface);
}

.layout__bar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: var(--dj-space-2) var(--dj-space-4);
  max-width: var(--dj-size-content);
  margin-inline: auto;
  padding: var(--dj-space-2) var(--dj-space-4);
}

.layout__brand {
  display: inline-flex;
  align-items: baseline;
  gap: var(--dj-space-2);
  color: var(--dj-color-primary);
  font-size: var(--dj-font-size-lg);
  font-weight: var(--dj-font-weight-bold);
  text-decoration: none;
}

.layout__brand-arabic {
  font-family: var(--dj-font-arabic);
  color: var(--dj-color-accent);
}

.layout__nav {
  display: flex;
  flex-wrap: wrap;
  gap: var(--dj-space-1);
}

.layout__link {
  display: inline-flex;
  align-items: center;
  min-height: var(--dj-size-touch);
  padding: var(--dj-space-1) var(--dj-space-3);
  border-radius: var(--dj-radius-pill);
  color: var(--dj-color-text);
  font-size: var(--dj-font-size-sm);
  text-decoration: none;
}

.layout__link.router-link-exact-active {
  background: var(--dj-color-primary-soft);
  color: var(--dj-color-primary);
  font-weight: var(--dj-font-weight-medium);
}

.layout__content {
  display: flex;
  flex-direction: column;
  gap: var(--dj-space-4);
  max-width: var(--dj-size-content);
  margin-inline: auto;
  padding: var(--dj-space-4);
}
</style>
