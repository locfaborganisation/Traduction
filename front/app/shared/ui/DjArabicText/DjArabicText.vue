<script setup lang="ts">
type ArabicSize = 'md' | 'lg'

const { size = 'md' } = defineProps<{ size?: ArabicSize }>()
</script>

<template>
  <span class="dj-arabic" :class="`dj-arabic--${size}`" dir="rtl" lang="ar"><slot /></span>
</template>

<style lang="css" scoped>
.dj-arabic {
  display: inline-block;
  font-family: var(--dj-font-arabic);
  line-height: var(--dj-line-height-arabic);
  unicode-bidi: isolate;
}

.dj-arabic--md {
  font-size: var(--dj-font-size-lg);
}

.dj-arabic--lg {
  font-size: var(--dj-font-size-arabic-lg);
}
</style>
