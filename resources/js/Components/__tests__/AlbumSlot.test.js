import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null }));

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => mocks.page,
}));

import AlbumSlot from '../AlbumSlot.vue';

describe('AlbumSlot', () => {
    beforeEach(() => {
        mocks.page = { props: { locale: 'es', translations: {} } };
    });

    it('muestra una carta desbloqueada como sobre-sello con su identidad', () => {
        const wrapper = mount(AlbumSlot, {
            props: {
                item: {
                    type: 'card',
                    key: 'violet',
                    name: 'Violet Sorrengail',
                    category: 'Empíreo',
                    familyLabel: 'Empíreo',
                    emblem: 'mask',
                    monogram: 'VS',
                    rarity: 'comun',
                    copies: 1,
                    unlocked: true,
                },
            },
        });

        expect(wrapper.find('.card-envelope').exists()).toBe(true);
        expect(wrapper.find('.card-envelope__seal svg').exists()).toBe(true);
        expect(wrapper.text()).toContain('Violet Sorrengail');
        expect(wrapper.text()).toContain('Empíreo');
        expect(wrapper.find('.library-sticker').exists()).toBe(false);
        expect(wrapper.attributes('aria-label')).toBe('Violet Sorrengail');
        expect(wrapper.find('.card-monogram').exists()).toBe(false);
    });

    it('muestra un sticker desbloqueado solo con su pegatina', () => {
        const wrapper = mount(AlbumSlot, {
            props: {
                item: {
                    type: 'sticker',
                    key: 'maquina_libro',
                    name: 'Libro',
                    category: 'Stickers de la máquina',
                    rarity: 'comun',
                    unlocked: true,
                },
            },
        });

        expect(wrapper.find('.library-sticker__image').exists()).toBe(true);
        expect(wrapper.find('.card-envelope').exists()).toBe(false);
        expect(wrapper.text()).toContain('Libro');
        expect(wrapper.attributes('aria-label')).toBe('Libro');
    });

    it('muestra una carta bloqueada como reverso misterioso', () => {
        const wrapper = mount(AlbumSlot, {
            props: {
                item: {
                    type: 'card',
                    key: 'xaden',
                    name: 'Xaden Riorson',
                    category: 'Empíreo',
                    rarity: 'comun',
                    unlocked: false,
                },
            },
        });

        expect(wrapper.find('.card-back').exists()).toBe(true);
        expect(wrapper.find('.card-envelope').exists()).toBe(false);
        expect(wrapper.text()).toContain('?');
        expect(wrapper.attributes('aria-disabled')).toBe('true');
        expect(wrapper.attributes('title')).toContain('Bloqueado');
    });

    it('muestra un sticker bloqueado con silueta', () => {
        const wrapper = mount(AlbumSlot, {
            props: {
                item: {
                    type: 'sticker',
                    key: 'maquina_pluma',
                    name: 'Pluma',
                    category: 'Stickers de la máquina',
                    rarity: 'comun',
                    unlocked: false,
                },
            },
        });

        expect(wrapper.find('.library-sticker--locked').exists()).toBe(true);
        expect(wrapper.find('.card-envelope').exists()).toBe(false);
        expect(wrapper.text()).toContain('Bloqueado');
    });
});
