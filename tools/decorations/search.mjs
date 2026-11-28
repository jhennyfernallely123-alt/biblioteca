import { mkdir, readdir, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import AdmZip from 'adm-zip';

const ROOT = path.dirname(fileURLToPath(import.meta.url));
const CACHE = path.join(ROOT, '.cache');
const MANIFEST = path.join(ROOT, 'manifest.json');
const ASSETS = path.resolve(ROOT, '../../public/assets/decorations');
const BASE = 'https://3d.shep.bot/v1';
const HEADERS = { 'User-Agent': 'biblioteca-decoraciones/1.0' };
const PROVIDERS = ['threedassets', 'polyhaven', 'ambientcg', 'opengameart', 'grab3d', 'blenderkit', 'polyfork', 'kenney'];
const DEFAULT_CAMERA = { azimuth: 0.6, elevation: 0.25, distance: 2.4 };

const QUERIES = {
    cup: ['ceramic cup', 'teacup'],
    tea_set: ['teapot', 'tea set'],
    music_box: ['music box', 'gramophone'],
    roses: ['rose flowers', 'flower bouquet', 'roses'],
    plant: ['potted plant', 'houseplant'],
    candle: ['candle', 'pillar candle'],
    lamp: ['desk lamp', 'table lamp', 'lamp'],
    hourglass: ['hourglass', 'sand timer'],
    crystal_ball: ['glass ball', 'crystal ball', 'crystal sphere'],
    skull: ['skull', 'human skull'],
    cage: ['bird cage', 'cage', 'birdcage'],
    astrolabe: ['astrolabe', 'compass', 'armillary sphere'],
    quill: ['quill and ink', 'inkwell quill'],
    cat: ['cat figurine', 'cat statue', 'cat'],
    photo_frame: ['wooden picture frame', 'picture frame', 'photo frame'],
    vase: ['ceramic vase', 'flower vase'],
    lantern: ['lantern', 'wooden lantern'],
    clock: ['antique clock', 'pendulum clock'],
    magnifying_glass: ['magnifying glass', 'loupe', 'glass lens'],
    key: ['antique key', 'old key'],
    globe: ['world globe map', 'globe', 'tabletop globe'],
    typewriter: ['typewriter', 'old typewriter'],
    open_book: ['open book', 'book'],
    owl: ['owl bird', 'owl statue', 'owl figurine'],
};

const TITLE_HINTS = {
    roses: ['rose'],
    crystal_ball: ['crystal ball'],
    cage: ['cage'],
    magnifying_glass: ['magnifying glass'],
    globe: ['globe'],
    owl: ['owl'],
    cat: ['cat'],
    photo_frame: ['picture frame'],
    lamp: ['lamp'],
};

const CAMERAS = {
    photo_frame: { azimuth: 0, elevation: 0.12, distance: 2.2 },
    open_book: { azimuth: 0, elevation: 0.45, distance: 2.2 },
    key: { azimuth: 0.2, elevation: 0.1, distance: 2.2 },
    quill: { azimuth: 0.3, elevation: 0.2, distance: 2.2 },
};

async function findAsset(kind, queries) {
    for (const query of queries) {
        const url = `${BASE}/search?q=${encodeURIComponent(query)}&type=model&free=true&downloadable=true&providers=${PROVIDERS.join(',')}&limit=20`;
        const response = await fetch(url, { headers: HEADERS });

        if (!response.ok) {
            throw new Error(`Búsqueda fallida para ${kind}: ${response.status}`);
        }

        const data = await response.json();
        const hints = TITLE_HINTS[kind] ?? [];
        const candidates = data.results
            .filter((item) =>
                item.downloadable &&
                item.license?.commercialUse === true &&
                item.license?.attributionRequired === false &&
                item.formats?.some((format) => format === 'glb' || format === 'gltf') &&
                (!hints.length || hints.some((hint) => item.title.toLowerCase().includes(hint)))
            )
            .sort((a, b) => {
                const aGlb = a.formats.includes('glb') ? 0 : 1;
                const bGlb = b.formats.includes('glb') ? 0 : 1;
                const aProvider = PROVIDERS.indexOf(a.provider);
                const bProvider = PROVIDERS.indexOf(b.provider);

                return aGlb - bGlb || aProvider - bProvider;
            });

        if (candidates.length) {
            return { query, asset: candidates[0] };
        }
    }

    throw new Error(`Sin modelo CC0 descargable para ${kind}`);
}

async function findModelIn(dir) {
    const entries = await readdir(dir, { withFileTypes: true });

    for (const entry of entries) {
        const full = path.join(dir, entry.name);

        if (entry.isDirectory()) {
            const found = await findModelIn(full);
            if (found) {
                return found;
            }
        } else if (/\.(glb|gltf)$/i.test(entry.name)) {
            return path.relative(CACHE, full).replace(/\\/g, '/');
        }
    }

    return null;
}

async function download(kind, asset) {
    const format = asset.formats.includes('glb') ? 'glb' : 'gltf';
    const url = `${BASE}/assets/${encodeURIComponent(asset.id)}/download?format=${format}`;
    const response = await fetch(url, { headers: HEADERS });

    if (!response.ok) {
        throw new Error(`Descarga fallida para ${kind}: ${response.status}`);
    }

    const buffer = Buffer.from(await response.arrayBuffer());

    if (buffer.subarray(0, 2).toString() === 'PK') {
        const dir = path.join(CACHE, kind);
        await mkdir(dir, { recursive: true });
        new AdmZip(buffer).extractAllTo(dir, true);

        const found = await findModelIn(dir);
        if (!found) {
            throw new Error(`Sin glb/gltf dentro del ZIP de ${kind}`);
        }

        return found;
    }

    const file = `${kind}.glb`;
    await writeFile(path.join(CACHE, file), buffer);

    return file;
}

await mkdir(CACHE, { recursive: true });
await mkdir(ASSETS, { recursive: true });

const manifest = [];

for (const [kind, queries] of Object.entries(QUERIES)) {
    const { query, asset } = await findAsset(kind, queries);
    const file = await download(kind, asset);

    manifest.push({
        kind,
        query,
        assetId: asset.id,
        title: asset.title,
        url: asset.url,
        license: asset.license.name,
        attributionRequired: false,
        file,
        camera: CAMERAS[kind] ?? DEFAULT_CAMERA,
        ...(query === queries[0] ? {} : { note: `Sustitución: se buscó "${queries[0]}" y se usó "${query}"` }),
    });

    console.log(`${kind}: ${asset.title} (${asset.license.name})`);
}

await writeFile(MANIFEST, JSON.stringify(manifest, null, 2) + '\n');

const rows = manifest
    .map((item) => `| \`${item.kind}\` | ${item.title} | ${item.assetId.split(':')[0]} | ${item.license} | ${item.url} |`)
    .join('\n');
const sources = `# Fuentes de las decoraciones

Fecha: ${new Date().toISOString().slice(0, 10)}

Los 24 objetos se obtuvieron con la API pública de 3D Asset Server y se renderizaron en local a PNG transparente. Todos los modelos usados son CC0, sin obligación de atribución.

| Tipo | Modelo | Proveedor | Licencia | Página |
|---|---|---|---|---|
${rows}
`;

await writeFile(path.join(ASSETS, 'SOURCES.md'), sources);
console.log(`Manifest: ${manifest.length} tipos`);
