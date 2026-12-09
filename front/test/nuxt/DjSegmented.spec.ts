import { describe, expect, it } from 'vitest'
import { mountSuspended } from '@nuxt/test-utils/runtime'
import { DjSegmented } from '@/shared/ui/DjSegmented'

describe('DjSegmented', () => {
  it('marks the selected option and emits the chosen one', async () => {
    // Given
    const wrapper = await mountSuspended(DjSegmented, {
      props: {
        modelValue: 'a',
        legend: 'Sens',
        options: [{ value: 'a', label: 'A' }, { value: 'b', label: 'B' }],
      },
    })

    const initiallyPressed = wrapper.findAll('button')[0]?.attributes('aria-pressed')

    // When
    await wrapper.findAll('button')[1]?.trigger('click')

    // Then
    expect(initiallyPressed).toBe('true')
    expect(wrapper.emitted('update:modelValue')).toEqual([['b']])
  })
})
