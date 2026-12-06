export const DECORATION_SEASONS = [
    {
        key: 'new_year',
        label: 'ui.season_new_year',
        description: 'ui.season_new_year_description',
        dates: 'ui.season_new_year_dates',
        start: { month: 1, day: 1 },
        end: { month: 1, day: 15 },
        tone: 'bg-gradient-to-br from-dorado/25 via-surface to-accent-soft/50',
        objects: [
            'reloj_de_media_noche',
            'estrella_dorada',
            'calendario_de_ano_nuevo',
            'botella_decorativa',
            'fuegos_artificiales',
            'globo_festivo',
        ],
    },
    {
        key: 'valentine',
        label: 'ui.season_valentine',
        description: 'ui.season_valentine_description',
        dates: 'ui.season_valentine_dates',
        start: { month: 2, day: 1 },
        end: { month: 2, day: 14 },
        tone: 'bg-gradient-to-br from-accent-soft/70 via-surface to-malva/10',
        objects: [
            'carta_de_amor',
            'ramo_de_rosas_rojas',
            'caja_de_chocolates',
            'corazon_de_cristal',
            'vela_romantica',
            'taza_de_corazones',
            'oso_decorativo',
        ],
    },
    {
        key: 'spring',
        label: 'ui.season_spring',
        description: 'ui.season_spring_description',
        dates: 'ui.season_spring_dates',
        start: { month: 3, day: 1 },
        end: { month: 5, day: 31 },
        tone: 'bg-gradient-to-br from-salvia/20 via-surface to-secondary/10',
        objects: [
            'tulipanes',
            'mariposas',
            'corona_floral',
            'nido_de_pajaros',
            'regadera_vintage',
            'cesta_de_flores',
            'jardin_en_miniatura',
            'jarron_primaveral',
        ],
    },
    {
        key: 'book_day',
        label: 'ui.season_book_day',
        description: 'ui.season_book_day_description',
        dates: 'ui.season_book_day_dates',
        start: { month: 4, day: 20 },
        end: { month: 4, day: 30 },
        tone: 'bg-gradient-to-br from-dorado/20 via-surface to-tertiary/10',
        objects: [
            'libro_con_flor',
            'pila_de_libros_especiales',
            'pluma',
            'libro_encantado',
            'sujetalibros',
            'open_book',
        ],
    },
    {
        key: 'summer',
        label: 'ui.season_summer',
        description: 'ui.season_summer_description',
        dates: 'ui.season_summer_dates',
        start: { month: 6, day: 1 },
        end: { month: 8, day: 31 },
        tone: 'bg-gradient-to-br from-secondary/10 via-surface to-dorado/15',
        objects: [
            'conchas_marinas',
            'botella_con_mensaje',
            'faro_de_miniatura',
            'limonada',
            'flores_tropicales',
            'sombrero_de_verano',
            'cofre_marino',
            'estrella_de_mar',
        ],
    },
    {
        key: 'friendship',
        label: 'ui.season_friendship',
        description: 'ui.season_friendship_description',
        dates: 'ui.season_friendship_dates',
        start: { month: 9, day: 1 },
        end: { month: 9, day: 30 },
        tone: 'bg-gradient-to-br from-malva/10 via-surface to-accent-soft/60',
        objects: [
            'pulseras_de_amistad',
            'carta_con_sello',
            'regalos_con_lazos',
            'corazones_de_colores',
            'margaritas',
            'tazas_de_amistad',
        ],
    },
    {
        key: 'halloween',
        label: 'ui.season_halloween',
        description: 'ui.season_halloween_description',
        dates: 'ui.season_halloween_dates',
        start: { month: 10, day: 1 },
        end: { month: 10, day: 31 },
        tone: 'bg-gradient-to-br from-tertiary/10 via-surface to-malva/15',
        objects: [
            'calabaza_iluminada',
            'calabaza_rosa',
            'fantasma_adorable',
            'gato_negro_con_sombrero',
            'sombrero_de_bruja',
            'caldero_pequeno',
            'pocion_misteriosa',
            'casa_encantada',
            'murcielago',
            'vela_de_octubre',
        ],
    },
    {
        key: 'autumn',
        label: 'ui.season_autumn',
        description: 'ui.season_autumn_description',
        dates: 'ui.season_autumn_dates',
        start: { month: 11, day: 1 },
        end: { month: 11, day: 30 },
        tone: 'bg-gradient-to-br from-madera/15 via-surface to-dorado/20',
        objects: [
            'hojas_secas',
            'bellotas',
            'hongos_otonales',
            'taza_de_bebida_caliente',
            'pequena_calabaza',
            'vela_aromatica',
            'cesta_otonal',
            'ramo_de_hojas_otonal',
        ],
    },
    {
        key: 'christmas',
        label: 'ui.season_christmas',
        description: 'ui.season_christmas_description',
        dates: 'ui.season_christmas_dates',
        start: { month: 12, day: 1 },
        end: { month: 12, day: 31 },
        tone: 'bg-gradient-to-br from-salvia/15 via-surface to-accent-soft/50',
        objects: [
            'arbol_de_navidad',
            'arbol_navideno_rosa',
            'regalos_navidad',
            'esfera_de_nieve',
            'corona_navidena',
            'baston_de_caramelo',
            'galleta_de_jengibre',
            'cascanueces',
            'muneco_de_nieve',
            'reno',
            'tren',
            'farol_navideno',
            'taza_de_chocolate_caliente',
            'estrella_de_navidad',
            'guirnalda',
        ],
    },
];

export function bogotaMonthDay(date = new Date()) {
    const parts = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'America/Bogota',
        month: '2-digit',
        day: '2-digit',
    }).formatToParts(date);

    const month = Number(parts.find((part) => part.type === 'month')?.value ?? 0);
    const day = Number(parts.find((part) => part.type === 'day')?.value ?? 0);

    return month * 100 + day;
}

export function seasonIsActive(season, date = new Date()) {
    const today = bogotaMonthDay(date);
    const start = season.start.month * 100 + season.start.day;
    const end = season.end.month * 100 + season.end.day;

    return start <= end ? today >= start && today <= end : today >= start || today <= end;
}

export function activeSeasonsFor(date = new Date()) {
    return DECORATION_SEASONS.filter((season) => seasonIsActive(season, date));
}
