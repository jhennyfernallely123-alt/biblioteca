const SIZE_OVERRIDES = {
    lamp: 0.7,
    lantern: 0.8,
    roses: 0.58,
    plant: 0.52,
    vase: 0.55,
    cat: 0.45,
    gato_naranja: 0.45,
    gato_negro: 0.45,
    gato_blanco: 0.45,
    conejo: 0.5,
    zorro: 0.52,
    erizo: 0.42,
    dragon_negro: 0.62,
    dragon_verde: 0.62,
    dragon_violeta: 0.62,
    pajaro_sobre_rama: 0.45,
    brujula: 0.42,
    candelabro_antiguo: 0.65,
    owl: 0.58,
    clock: 0.52,
    globe: 0.55,
    typewriter: 0.48,
    music_box: 0.4,
    cage: 0.62,
    skull: 0.48,
    astrolabe: 0.5,
    tren: 0.45,
    arbol_de_navidad: 0.78,
    arbol_navideno_rosa: 0.78,
    muneco_de_nieve: 0.68,
    cascanueces: 0.6,
    lampara_de_escritorio: 0.7,
    lampara_de_cristal: 0.72,
    lampara_lunar: 0.65,
    lampara_vintage: 0.7,
    farol_de_metal: 0.75,
    farol_navideno: 0.72,
    castillo_en_miniatura: 0.7,
    casa_encantada: 0.7,
    ramo_de_rosas_rojas: 0.62,
    ramo_de_flores_secas: 0.58,
    ramo_de_hojas_otonal: 0.55,
    corona_floral: 0.55,
    corona_navidena: 0.55,
    pila_de_libros_antiguos: 0.48,
    pila_de_libros_especiales: 0.45,
    libro_encantado: 0.5,
    libro_con_flor: 0.5,
    caja_de_musica: 0.4,
    caja_de_correspondencia: 0.42,
    cojin_decorativo: 0.45,
    pequena_manta: 0.5,
    cofre_de_madera: 0.45,
    cofre_magico: 0.45,
    cofre_marino: 0.42,
    cesta_de_mimbre: 0.45,
    cesta_de_flores: 0.5,
    cesta_otonal: 0.48,
    bandeja_de_desayuno: 0.4,
    plato_con_pastel: 0.4,
    faro_de_miniatura: 0.65,
    reno: 0.62,
    tetera_antigua: 0.45,
    cafetera: 0.5,
};

const SMALL = new Set([
    'cup', 'tea_set', 'music_box', 'candle', 'hourglass', 'crystal_ball',
    'quill', 'key', 'open_book', 'magnifying_glass',
    'taza', 'taza_de_cafe', 'taza_de_ceramica_floral', 'taza_de_chocolate_caliente',
    'taza_de_corazones', 'taza_de_masmelos', 'tazas_de_amistad', 'set_de_te',
    'caja_de_chocolates', 'sello', 'llave_antigua', 'gafas_de_lectura',
    'pluma', 'tintero', 'bellotas', 'hojas_secas', 'conchas_marinas',
    'estrella_de_mar', 'corazon_de_cristal', 'corazones_de_colores',
    'fuegos_artificiales', 'globo_festivo', 'calendario_de_ano_nuevo',
    'baston_de_caramelo', 'galleta_de_jengibre', 'vela', 'vela_clasica',
    'vela_aromatica', 'vela_floral', 'vela_romantica', 'vela_de_octubre',
    'vela_dentro_de_un_frasco', 'carta_de_amor', 'carta_con_sello',
    'regalos_con_lazos', 'regalos_navidad', 'limonada', 'frasco_de_galletas',
]);

const LARGE = new Set([
    'plant', 'vase', 'lamp', 'lantern', 'cat', 'owl', 'globe', 'typewriter',
    'roses', 'clock', 'skull', 'cage', 'astrolabe',
    'planta', 'jarron', 'lampara', 'farol', 'gato_naranja', 'gato_blanco',
    'gato_negro', 'buho', 'globo_terraqueo', 'maquina_de_escribir', 'rosas',
    'reloj_antiguo', 'arbol_pequeno', 'bonsai', 'planta_colgante', 'helecho',
    'girasol', 'hortensias', 'orquidea', 'cactus', 'suculentas', 'terrario',
    'jarron_primaveral', 'ramo_de_flores_secas', 'ramo_de_rosas_rojas',
    'ramo_de_hojas_otonal', 'corona_floral', 'corona_navidena',
    'lampara_de_cristal', 'lampara_de_escritorio', 'lampara_lunar',
    'lampara_vintage', 'farol_de_metal', 'farol_navideno', 'castillo_en_miniatura',
    'casa_encantada', 'arbol_de_navidad', 'arbol_navideno_rosa',
    'muneco_de_nieve', 'cascanueces', 'espada', 'pila_de_libros_antiguos',
    'pila_de_libros_especiales', 'libro_encantado', 'libro_con_flor',
    'caja_de_musica', 'caja_de_correspondencia', 'cofre_de_madera',
    'cofre_magico', 'cofre_marino', 'cesta_de_mimbre', 'cesta_de_flores',
    'cesta_otonal', 'bandeja_de_desayuno', 'plato_con_pastel',
    'faro_de_miniatura', 'tren', 'reno', 'tetera_antigua', 'cafetera',
]);

export function decorationBaseSize(kind) {
    if (SIZE_OVERRIDES[kind] !== undefined) {
        return SIZE_OVERRIDES[kind];
    }

    if (LARGE.has(kind)) {
        return 0.8;
    }

    if (SMALL.has(kind)) {
        return 0.36;
    }

    return 0.58;
}
