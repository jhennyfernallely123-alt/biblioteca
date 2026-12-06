import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import DecorationArt from '../DecorationArt.vue';
import { DECORATION_ITEMS, decorationAsset } from '../../decorations';

const ILLUSTRATED = {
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
    estrella_dorada: 'estrella-dorada.webp',
    brujula: 'brujula.webp',
    conejo: 'conejo.webp',
    zorro: 'zorro.webp',
    erizo: 'erizo.webp',
    gato_negro: 'gato-negro.webp',
    gato_blanco: 'gato-blanco.webp',
    dragon_negro: 'dragon-negro.webp',
    dragon_verde: 'dragon-verde.webp',
    dragon_violeta: 'dragon-violeta.webp',
    pajaro_sobre_rama: 'pajaro-sobre-rama.webp',
    pluma: 'pluma.webp',
    pergamino: 'pergamino.webp',
    diario_antiguo: 'diario-antiguo.webp',
    cuaderno_floral: 'cuaderno-floral.webp',
    gafas_de_lectura: 'gafas-de-lectura.webp',
    pila_de_libros_especiales: 'pila-de-libros-especiales.webp',
    carta_con_sello: 'carta-con-sello.webp',
    caja_de_correspondencia: 'caja-de-correspondencia.webp',
    taza_de_ceramica_floral: 'taza-de-ceramica-floral.webp',
    taza_de_cafe: 'taza-de-cafe.webp',
    taza_de_chocolate_caliente: 'taza-de-chocolate-caliente.webp',
    tetera_antigua: 'tetera-antigua.webp',
    cafetera: 'cafetera.webp',
    frasco_de_galletas: 'frasco-de-galletas.webp',
    plato_con_pastel: 'plato-con-pastel.webp',
    cofre_de_madera: 'cofre-de-madera.webp',
    cesta_de_mimbre: 'cesta-de-mimbre.webp',
    cojin_decorativo: 'cojin-decorativo.webp',
    pequena_manta: 'pequena-manta.webp',
    tulipanes: 'tulipanes.webp',
    girasol: 'girasol.webp',
    lavanda: 'lavanda.webp',
    hortensias: 'hortensias.webp',
    margaritas: 'margaritas.webp',
    orquidea: 'orquidea.webp',
    cactus: 'cactus.webp',
    suculentas: 'suculentas.webp',
    helecho: 'helecho.webp',
    terrario: 'terrario.webp',
    ramo_de_flores_secas: 'ramo-de-flores-secas.webp',
    planta_colgante: 'planta-colgante.webp',
    vela_clasica: 'vela-clasica.webp',
    vela_romantica: 'vela-romantica.webp',
    vela_floral: 'vela-floral.webp',
    vela_dentro_de_un_frasco: 'vela-dentro-de-un-frasco.webp',
    lampara_de_escritorio: 'lampara-de-escritorio.webp',
    lampara_vintage: 'lampara-vintage.webp',
    lampara_de_cristal: 'lampara-de-cristal.webp',
    lampara_lunar: 'lampara-lunar.webp',
    candelabro_antiguo: 'candelabro-antiguo.webp',
};

const SVG_ONLY = ['skull', 'cage', 'astrolabe', 'photo_frame', 'magnifying_glass'];

describe('DecorationArt', () => {
    it('prioriza las nuevas ilustraciones transparentes', () => {
        for (const [kind, file] of Object.entries(ILLUSTRATED)) {
            const wrapper = mount(DecorationArt, { props: { kind, color: 'cream' } });

            expect(wrapper.element.tagName).toBe('IMG');
            expect(wrapper.attributes('src')).toBe(`/assets/decorations/illustrated/${file}`);
            expect(wrapper.attributes('alt')).toBe('');
            expect(wrapper.attributes('loading')).toBe('lazy');
            expect(wrapper.classes()).toContain('object-contain');
        }
    });

    it('conserva los SVG mientras no exista una ilustración sustituta', () => {
        for (const kind of SVG_ONLY) {
            const wrapper = mount(DecorationArt, { props: { kind, color: 'cream' } });

            expect(wrapper.attributes('src')).toBe(`/assets/decorations/svg/${kind}.svg`);
        }
    });

    it('resuelve todos los tipos existentes con un recurso válido', () => {
        for (const { kind } of DECORATION_ITEMS) {
            expect(decorationAsset(kind)).toMatch(/^\/assets\/decorations\/(illustrated|svg)\//);
        }
    });

    it('resuelve las ilustraciones de temporada', () => {
        expect(decorationAsset('arbol_de_navidad'))
            .toBe('/assets/decorations/illustrated/arbol-de-navidad.webp');
        expect(decorationAsset('calabaza_iluminada'))
            .toBe('/assets/decorations/illustrated/calabaza-iluminada.webp');
    });
});
