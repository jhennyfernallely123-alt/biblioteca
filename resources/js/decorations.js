import { DECORATION_ASSET_MAP } from './decorationAssets';

export const DECORATION_CATEGORIES = [
    {
        key: 'table',
        tone: 'bg-gradient-to-br from-accent-soft/60 via-surface to-dorado/15',
        items: ['cup', 'tea_set', 'music_box'],
    },
    {
        key: 'plants',
        tone: 'bg-gradient-to-br from-salvia/20 via-surface to-secondary/10',
        items: ['roses', 'plant', 'vase'],
    },
    {
        key: 'light',
        tone: 'bg-gradient-to-br from-dorado/25 via-surface to-laton/20',
        items: ['candle', 'lamp', 'lantern'],
    },
    {
        key: 'curios',
        tone: 'bg-gradient-to-br from-tertiary/10 via-surface to-malva/10',
        items: [
            'hourglass', 'crystal_ball', 'skull', 'cage', 'astrolabe',
            'quill', 'clock', 'magnifying_glass', 'key', 'globe', 'typewriter',
        ],
    },
    {
        key: 'keepsakes',
        tone: 'bg-gradient-to-br from-malva/10 via-surface to-accent-soft/50',
        items: ['cat', 'owl'],
    },
];

const ILLUSTRATED_KIND_FILES = {
    cup: 'taza.webp',
    tea_set: 'set-de-te.webp',
    music_box: 'caja-de-musica.webp',
    roses: 'rosas.webp',
    plant: 'planta.webp',
    vase: 'jarron.webp',
    candle: 'vela.webp',
    lamp: 'lampara.webp',
    lantern: 'farol.webp',
    hourglass: 'reloj-de-arena.webp',
    crystal_ball: 'esfera-de-cristal.webp',
    quill: 'tintero.webp',
    cat: 'gato-naranja.webp',
    clock: 'reloj-antiguo.webp',
    key: 'llave-antigua.webp',
    globe: 'globo-terraqueo.webp',
    typewriter: 'maquina-de-escribir.webp',
    open_book: 'libro-abierto.webp',
    owl: 'buho.webp',
};

const SVG_KINDS = new Set([
    'astrolabe',
    'cage',
    'candle',
    'cat',
    'clock',
    'crystal_ball',
    'cup',
    'globe',
    'hourglass',
    'key',
    'lamp',
    'lantern',
    'magnifying_glass',
    'music_box',
    'open_book',
    'owl',
    'photo_frame',
    'plant',
    'quill',
    'roses',
    'skull',
    'tea_set',
    'typewriter',
    'vase',
]);

const CATEGORY_BY_KIND = DECORATION_CATEGORIES.reduce((categories, category) => {
    category.items.forEach((kind) => {
        categories[kind] = category;
    });

    return categories;
}, {});

export const DECORATION_ITEMS = DECORATION_CATEGORIES.flatMap((category) =>
    category.items.map((kind) => ({
        kind,
        category: category.key,
        tone: category.tone,
    }))
);

export function decorationAsset(kind) {
    if (ILLUSTRATED_KIND_FILES[kind]) {
        return `/assets/decorations/illustrated/${ILLUSTRATED_KIND_FILES[kind]}`;
    }

    if (DECORATION_ASSET_MAP[kind]) {
        return DECORATION_ASSET_MAP[kind];
    }

    return SVG_KINDS.has(kind)
        ? `/assets/decorations/svg/${kind}.svg`
        : `/assets/decorations/${kind}.png`;
}

export function decorationCategory(kind) {
    return CATEGORY_BY_KIND[kind] ?? null;
}
