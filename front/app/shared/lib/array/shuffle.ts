export function shuffle<Item>(items: readonly Item[], random: () => number = Math.random): Item[] {
  const copy = [...items]
  for (let position = copy.length - 1; position > 0; position--) {
    const target = Math.floor(random() * (position + 1))
    const current = copy[position] as Item
    copy[position] = copy[target] as Item
    copy[target] = current
  }
  return copy
}
