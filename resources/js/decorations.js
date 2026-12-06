import { DECORATION_ASSET_MAP } from './decorationAssets';

export const DECORATION_CATEGORIES = [
    {
        key: 'table',
        tone: 'bg-gradient-to-br from-accent-soft/60 via-surface to-dorado/15',
        items: [
            'cup', 'tea_set', 'music_box', 'bandeja_de_desayuno',
            'taza_de_ceramica_floral', 'taza_de_cafe', 'taza_de_chocolate_caliente',
            'tetera_antigua', 'cafetera', 'frasco_de_galletas', 'plato_con_pastel',
            'clock', 'cofre_de_madera', 'cesta_de_mimbre', 'cojin_decorativo',
            'pequena_manta',
        ],
    },
    {
        key: 'plants',
        tone: 'bg-gradient-to-br from-salvia/20 via-surface to-secondary/10',
        items: [
            'roses', 'plant', 'vase', 'arbol_pequeno', 'bonsai',
            'tulipanes', 'girasol', 'lavanda', 'hortensias', 'margaritas',
            'orquidea', 'cactus', 'suculentas', 'helecho', 'terrario',
            'ramo_de_flores_secas', 'planta_colgante',
        ],
    },
    {
        key: 'light',
        tone: 'bg-gradient-to-br from-dorado/25 via-surface to-laton/20',
        items: [
            'candle', 'lamp', 'lantern',
            'vela_clasica', 'vela_romantica', 'vela_floral',
            'vela_dentro_de_un_frasco', 'candelabro_antiguo',
            'lampara_de_escritorio', 'lampara_vintage',
            'lampara_de_cristal', 'lampara_lunar',
        ],
    },
    {
        key: 'curios',
        tone: 'bg-gradient-to-br from-tertiary/10 via-surface to-malva/10',
        items: [
            'hourglass', 'quill', 'brujula', 'globe', 'typewriter',
            'pluma', 'pergamino', 'diario_antiguo', 'cuaderno_floral',
            'gafas_de_lectura', 'pila_de_libros_especiales', 'open_book',
            'carta_con_sello', 'caja_de_correspondencia',
        ],
    },
    {
        key: 'magic',
        tone: 'bg-gradient-to-br from-tertiary/10 via-surface to-malva/15',
        items: [
            'crystal_ball', 'cristal_de_amatista', 'cristal_rosa', 'cristal_verde',
            'estrella_dorada', 'key', 'pocion_de_amor', 'pocion_de_suenos',
            'pocion_de_estrellas', 'grimario_encantado', 'luna_creciente',
            'cofre_magico', 'botella_con_luces', 'castillo_en_miniatura',
            'hongo_encantado', 'espada',
        ],
    },
    {
        key: 'keepsakes',
        tone: 'bg-gradient-to-br from-malva/10 via-surface to-accent-soft/50',
        items: [
            'cat', 'gato_negro', 'gato_blanco', 'conejo', 'zorro', 'erizo',
            'dragon_verde', 'dragon_violeta', 'dragon_negro', 'pajaro_sobre_rama', 'owl',
        ],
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
