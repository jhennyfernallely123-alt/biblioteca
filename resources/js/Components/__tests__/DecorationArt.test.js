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
