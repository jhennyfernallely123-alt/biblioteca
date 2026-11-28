import { enableAutoUnmount, mount } from '@vue/test-utils';
import { afterEach, describe, expect, it } from 'vitest';
import LibrarySticker from '../LibrarySticker.vue';
import { stickers } from '../stickerArt.js';

enableAutoUnmount(afterEach);

const keys = Object.keys(stickers);

describe('LibrarySticker', () => {
    it('renderiza las 20 imágenes de la colección', () => {
        for (const key of keys) {
            const wrapper = mount(LibrarySticker, { props: { sticker: key } });
            const image = wrapper.find('.library-sticker__image');

            expect(image.exists()).toBe(true);
            expect(image.attributes('src')).toBe(stickers[key].image);
            expect(wrapper.find('.library-sticker__svg').exists()).toBe(false);
        }
    });

    it('tiene una silueta propia para cada sticker', () => {
        const cuts = new Set(keys.map((key) => stickers[key].cut));

        expect(cuts.size).toBe(keys.length);
    });

    it('tiene una imagen para cada sticker', () => {
        expect(keys).toHaveLength(20);

        for (const key of keys) {
            expect(stickers[key].image).toBeTruthy();
        }

        expect(new Set(keys.map((key) => stickers[key].image)).size).toBe(keys.length);
    });

    it('el estado bloqueado usa la silueta y muestra el interrogante', () => {
        const wrapper = mount(LibrarySticker, {
            props: { sticker: 'maquina_libro', locked: true },
        });

        expect(wrapper.find('.library-sticker__locked').exists()).toBe(true);
        expect(wrapper.find('.library-sticker__image').exists()).toBe(false);
        expect(wrapper.find('.library-sticker__cut').attributes('d')).toBe(stickers.maquina_libro.cut);
    });
});
