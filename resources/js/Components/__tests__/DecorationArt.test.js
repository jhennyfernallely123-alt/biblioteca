import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import DecorationArt from '../DecorationArt.vue';

const KINDS = [
    'cup', 'roses', 'plant', 'candle', 'hourglass', 'crystal_ball', 'lamp',
    'cat', 'skull', 'cage', 'astrolabe', 'tea_set', 'music_box', 'quill',
    'photo_frame', 'vase', 'lantern', 'clock', 'magnifying_glass', 'key',
    'globe', 'typewriter', 'open_book', 'owl',
];

describe('DecorationArt', () => {
    it('muestra la imagen PNG de cada tipo, sin SVG ni estado bloqueado', () => {
        for (const kind of KINDS) {
            const wrapper = mount(DecorationArt, { props: { kind, color: 'cream' } });

            expect(wrapper.element.tagName).toBe('IMG');
            expect(wrapper.attributes('src')).toBe(`/assets/decorations/${kind}.png`);
            expect(wrapper.attributes('alt')).toBe('');
            expect(wrapper.attributes('loading')).toBe('lazy');
            expect(wrapper.classes()).toContain('object-contain');
            expect(wrapper.find('svg').exists()).toBe(false);
        }
    });
});
