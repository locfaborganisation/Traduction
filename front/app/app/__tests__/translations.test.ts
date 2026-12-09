import { readFileSync, readdirSync } from 'node:fs'
import { join } from 'node:path'
import { describe, expect, it } from 'vitest'

const directory = join(import.meta.dirname, '..', 'translations')

function flatten(value: unknown, prefix = ''): string[] {
  if (typeof value !== 'object' || value === null) {
    return [prefix]
  }
  return Object.entries(value).flatMap(([key, child]) => flatten(child, prefix ? `${prefix}.${key}` : key))
}

function loadKeys(file: string): string[] {
  return flatten(JSON.parse(readFileSync(join(directory, file), 'utf8'))).sort()
}

describe('translations', () => {
  const files = readdirSync(directory).filter(file => file.endsWith('.json'))
  const reference = loadKeys('fr.json')

  it.each(files)('%s has exactly the keys of fr.json', (file) => {
    // Given / When / Then
    expect(loadKeys(file)).toEqual(reference)
  })

  it('defines every key used with a literal t() call', () => {
    // Given
    const root = join(import.meta.dirname, '..', '..')
    const sources: string[] = []
    const walk = (folder: string): void => {
      for (const entry of readdirSync(folder, { withFileTypes: true })) {
        const path = join(folder, entry.name)
        if (entry.isDirectory() && entry.name !== '__tests__') {
          walk(path)
        }
        else if (/\.(vue|ts)$/.test(entry.name)) {
          sources.push(readFileSync(path, 'utf8'))
        }
      }
    }
    walk(root)

    // When
    const used = sources.flatMap(source => [...source.matchAll(/\bt\('([a-zA-Z.]+)'/g)].map(match => match[1] ?? ''))

    // Then
    expect(used.filter(key => !reference.includes(key))).toEqual([])
  })
})
