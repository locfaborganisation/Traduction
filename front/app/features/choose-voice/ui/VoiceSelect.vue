<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useVoiceStore } from '@/entities/voice'
import { DjSelect } from '@/shared/ui/DjSelect'

const { t } = useI18n()
const voiceStore = useVoiceStore()

const selected = computed({
  get: () => voiceStore.selectedCode ?? '',
  set: (code: string) => voiceStore.select(code),
})
const options = computed(() => voiceStore.voices.map(voice => ({ value: voice.code, label: voice.label })))

onMounted(() => voiceStore.load())
</script>

<template>
  <DjSelect
    v-model="selected"
    :label="t('voice.label')"
    :options="options"
  />
</template>
