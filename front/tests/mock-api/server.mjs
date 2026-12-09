import { createServer } from 'node:http'
import { randomUUID } from 'node:crypto'

const PORT = Number(process.env.MOCK_API_PORT ?? 8090)
const ORIGIN = process.env.MOCK_API_ORIGIN ?? `http://localhost:${PORT}`
const ALLOWED_ORIGIN = process.env.MOCK_API_CORS_ORIGIN ?? 'http://localhost:3060'

const CATEGORIES = [
  ['verbA-I', 'Verbes A-I'], ['verbJ-O', 'Verbes J-O'], ['verbP-R', 'Verbes P-R'], ['verbS-T', 'Verbes S-T'],
  ['mots1', 'Mots 1'], ['mots2', 'Mots 2'], ['mots3', 'Mots 3'], ['mots4', 'Mots 4'],
  ['interrog', 'Interrogatifs'], ['expr', 'Expressions'], ['expr2', 'Expressions 2'],
  ['d-m-y', 'Jours, mois, années'], ['son', 'Sons'], ['compar', 'Comparaison'],
]

const VOICES = [
  { code: 'ar-MA-MounaNeural', label: 'Mouna (féminin, marocain)', gender: 'female' },
  { code: 'ar-MA-JamalNeural', label: 'Jamal (masculin, marocain)', gender: 'male' },
]

const SEED = [
  ['Bonjour', 'Sba7 elkhir', 'صْباح الخير', 'expr2', true],
  ['Merci', 'Choukran', 'شُكْراً', 'expr2', true],
  ['Au revoir', 'Bslama', 'بسلامة', 'expr2', false],
  ['Eau', 'Ma', 'ماء', 'mots1', true],
  ['Pain', 'Khobz', 'خبز', 'mots1', false],
  ['Maison', 'Dar', 'دار', 'mots1', false],
  ['Livre', 'Ktab', 'كتاب', 'mots1', false],
  ['Manger', 'Ykel', 'يأكل', 'verbA-I', false],
  ['Boire', 'Yeshreb', 'يشرب', 'verbA-I', false],
  ['Aller', 'Imshi', 'يمشي', 'verbA-I', false],
  ['Combien', 'Chhal', 'شحال', 'interrog', false],
  ['Où', 'Fin', 'فين', 'interrog', true],
  ['Lundi', 'Letnin', 'الإثنين', 'd-m-y', false],
  ['Grand', 'Kbir', 'كبير', 'compar', false],
]

const audioFiles = new Map()
const words = new Map()

function makeWave() {
  const sampleRate = 8000
  const samples = Math.floor(sampleRate * 0.4)
  const buffer = Buffer.alloc(44 + samples * 2)
  buffer.write('RIFF', 0)
  buffer.writeUInt32LE(36 + samples * 2, 4)
  buffer.write('WAVEfmt ', 8)
  buffer.writeUInt32LE(16, 16)
  buffer.writeUInt16LE(1, 20)
  buffer.writeUInt16LE(1, 22)
  buffer.writeUInt32LE(sampleRate, 24)
  buffer.writeUInt32LE(sampleRate * 2, 28)
  buffer.writeUInt16LE(2, 32)
  buffer.writeUInt16LE(16, 34)
  buffer.write('data', 36)
  buffer.writeUInt32LE(samples * 2, 40)
  for (let index = 0; index < samples; index++) {
    buffer.writeInt16LE(Math.round(Math.sin((2 * Math.PI * 440 * index) / sampleRate) * 6000), 44 + index * 2)
  }
  return buffer
}

const WAVE = makeWave()

function addClip(wordId, source, voice, content = WAVE, contentType = 'audio/wav') {
  const id = randomUUID()
  const file = `${id}.mp3`
  audioFiles.set(file, { content, contentType })
  const clip = { id, url: `${ORIGIN}/audio/${file}`, voice, source }
  const word = words.get(wordId)
  word.clips = [...word.clips.filter(existing => !(existing.source === source && source !== 'legacy')), clip]
  return clip
}

for (const [french, phonetic, arabic, category, withAudio] of SEED) {
  const id = randomUUID()
  words.set(id, { id, french, phonetic, arabic, category, clips: [] })
  if (withAudio) {
    addClip(id, 'legacy', 'legacy')
  }
}

function preferred(word) {
  const order = ['recorded', 'generated', 'legacy']
  return order.map(source => word.clips.find(clip => clip.source === source)).find(Boolean) ?? null
}

function present(word) {
  return { id: word.id, french: word.french, phonetic: word.phonetic, arabic: word.arabic, category: word.category, audio: preferred(word) }
}

function validate(body) {
  const errors = {}
  for (const field of ['french', 'phonetic', 'arabic', 'category']) {
    if (typeof body[field] !== 'string' || body[field].trim() === '') {
      errors[field] = 'Ce champ est obligatoire (mock)'
    }
  }
  if (!errors.category && !CATEGORIES.some(([code]) => code === body.category)) {
    errors.category = 'Catégorie inconnue (mock)'
  }
  return errors
}

function send(response, status, payload, extraHeaders = {}) {
  const headers = {
    'Access-Control-Allow-Origin': ALLOWED_ORIGIN,
    'Access-Control-Allow-Methods': 'GET,POST,PUT,DELETE,OPTIONS',
    'Access-Control-Allow-Headers': 'Content-Type',
    ...extraHeaders,
  }
  if (payload === undefined) {
    response.writeHead(status, headers)
    response.end()
    return
  }
  response.writeHead(status, { 'Content-Type': 'application/json; charset=utf-8', ...headers })
  response.end(JSON.stringify(payload))
}

async function readBody(request) {
  const chunks = []
  for await (const chunk of request) {
    chunks.push(chunk)
  }
  return Buffer.concat(chunks)
}

async function readJson(request) {
  const raw = (await readBody(request)).toString('utf8')
  return raw ? JSON.parse(raw) : {}
}

function normalize(value) {
  return value.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase()
}

function stats() {
  const all = [...words.values()]
  return {
    words: all.length,
    withAudio: all.filter(word => word.clips.length > 0).length,
    byCategory: CATEGORIES.map(([code]) => {
      const inCategory = all.filter(word => word.category === code)
      return { code, words: inCategory.length, withAudio: inCategory.filter(word => word.clips.length > 0).length }
    }),
  }
}

const server = createServer(async (request, response) => {
  const url = new URL(request.url ?? '/', ORIGIN)
  const { pathname } = url
  const method = request.method ?? 'GET'
  try {
    if (method === 'OPTIONS') {
      return send(response, 204)
    }
    if (method === 'GET' && pathname === '/api/health') {
      return send(response, 200, { status: 'ok' })
    }
    if (method === 'GET' && pathname === '/api/categories') {
      const all = [...words.values()]
      return send(response, 200, CATEGORIES.map(([code, label]) => ({ code, label, wordCount: all.filter(word => word.category === code).length })))
    }
    if (method === 'GET' && pathname === '/api/voices') {
      return send(response, 200, VOICES)
    }
    if (method === 'GET' && pathname === '/api/stats') {
      return send(response, 200, stats())
    }
    if (method === 'GET' && pathname === '/api/words') {
      const category = url.searchParams.get('category')
      const query = url.searchParams.get('q')
      const hasAudio = url.searchParams.get('hasAudio')
      const page = Math.max(1, Number(url.searchParams.get('page') ?? 1))
      const perPage = Math.min(200, Math.max(1, Number(url.searchParams.get('perPage') ?? 50)))
      let items = [...words.values()]
      if (category) items = items.filter(word => word.category === category)
      if (hasAudio === 'true') items = items.filter(word => word.clips.length > 0)
      if (hasAudio === 'false') items = items.filter(word => word.clips.length === 0)
      if (query) {
        const needle = normalize(query)
        items = items.filter(word => [word.french, word.phonetic, word.arabic].some(text => normalize(text).includes(needle)))
      }
      return send(response, 200, { items: items.slice((page - 1) * perPage, page * perPage).map(present), total: items.length, page, perPage })
    }
    if (method === 'POST' && pathname === '/api/words') {
      const body = await readJson(request)
      const errors = validate(body)
      if (Object.keys(errors).length > 0) return send(response, 422, { errors })
      const id = randomUUID()
      words.set(id, { id, french: body.french, phonetic: body.phonetic, arabic: body.arabic, category: body.category, clips: [] })
      return send(response, 201, present(words.get(id)))
    }
    if (method === 'POST' && pathname === '/api/audio/generate-missing') {
      const body = await readJson(request)
      const missing = [...words.values()].filter(word => word.clips.length === 0)
      const batch = missing.slice(0, Number(body.limit ?? 20))
      for (const word of batch) addClip(word.id, 'generated', body.voice)
      return send(response, 200, { generated: batch.length, failed: 0, remaining: missing.length - batch.length })
    }
    if (method === 'GET' && pathname.startsWith('/audio/')) {
      const file = audioFiles.get(pathname.slice('/audio/'.length))
      if (!file) return send(response, 404, { error: 'Audio introuvable' })
      response.writeHead(200, { 'Content-Type': file.contentType, 'Access-Control-Allow-Origin': ALLOWED_ORIGIN })
      return response.end(file.content)
    }
    const audioMatch = pathname.match(/^\/api\/words\/([^/]+)\/audio(\/generate)?$/)
    if (audioMatch && method === 'POST') {
      const word = words.get(audioMatch[1])
      if (!word) return send(response, 404, { error: 'Mot introuvable' })
      if (audioMatch[2]) {
        const body = await readJson(request)
        return send(response, 201, addClip(word.id, 'generated', body.voice))
      }
      const raw = await readBody(request)
      if (raw.length > 2 * 1024 * 1024) return send(response, 413, { error: 'Fichier trop volumineux' })
      return send(response, 201, addClip(word.id, 'recorded', 'recorded', raw, request.headers['content-type']?.startsWith('multipart') ? 'audio/webm' : 'audio/webm'))
    }
    const wordMatch = pathname.match(/^\/api\/words\/([^/]+)$/)
    if (wordMatch) {
      const word = words.get(wordMatch[1])
      if (!word) return send(response, 404, { error: 'Mot introuvable' })
      if (method === 'GET') return send(response, 200, present(word))
      if (method === 'PUT') {
        const body = await readJson(request)
        const errors = validate(body)
        if (Object.keys(errors).length > 0) return send(response, 422, { errors })
        Object.assign(word, { french: body.french, phonetic: body.phonetic, arabic: body.arabic, category: body.category })
        return send(response, 200, present(word))
      }
      if (method === 'DELETE') {
        words.delete(word.id)
        return send(response, 204)
      }
    }
    return send(response, 404, { error: 'Route inconnue' })
  }
  catch (error) {
    return send(response, 500, { error: String(error) })
  }
})

server.listen(PORT, () => {
  console.log(`Mock API Darija sur ${ORIGIN} (CORS ${ALLOWED_ORIGIN})`)
})
