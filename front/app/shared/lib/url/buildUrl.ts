export function buildUrl(template: string, params: Record<string, string>): string {
  return Object.entries(params).reduce(
    (url, [name, value]) => url.replaceAll(`{${name}}`, encodeURIComponent(value)),
    template,
  )
}
