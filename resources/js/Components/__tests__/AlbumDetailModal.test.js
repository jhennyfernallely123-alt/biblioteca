import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null }));

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => mocks.page,
}));

import AlbumDetailModal from '../AlbumDetailModal.vue';

describe('AlbumDetailModal', () => {
    beforeEach(() => {
        mocks.page = { props: { locale: 'es', translations: {} } };
    });

    it('muestra la pegatina de un sticker', () => {
        const wrapper = mount(AlbumDetailModal, {
            global: { stubs: { Teleport: true } },
            props: {
                show: true,
                item: {
                    type: 'sticker',
                    key: 'maquina_libro',
                    name: 'Libro',
                    category: 'Stickers de la máquina',
                    rarity: 'comun',
                    acquired_at: '2026-11-17T19:53:29.000000Z',
                },
            },
        });

        expect(wrapper.find('.library-sticker__image').exists()).toBe(true);
        expect(wrapper.find('.card-envelope').exists()).toBe(false);
        expect(wrapper.text()).toContain('Tesoros coleccionables');
        expect(wrapper.text()).toContain('Un pequeño tesoro que forma parte de tu aventura literaria');
        expect(wrapper.text()).toContain('Un tesoro de tu colección personal');
    });

    it('muestra el emblema de una carta sin monograma', () => {
        const wrapper = mount(AlbumDetailModal, {
            global: { stubs: { Teleport: true } },
            props: {
                show: true,
                item: {
                    type: 'card',
                    key: 'violet',
                    name: 'Violet Sorrengail',
                    category: 'Empíreo',
                    emblem: 'mask',
                    monogram: 'VS',
                    rarity: 'comun',
                },
            },
        });

        expect(wrapper.find('svg').exists()).toBe(true);
        expect(wrapper.find('.card-monogram').exists()).toBe(false);
        expect(wrapper.text()).not.toContain('VS');
        expect(wrapper.find('.library-sticker').exists()).toBe(false);
    });

    it('muestra la categoría sin placeholder', () => {
        const wrapper = mount(AlbumDetailModal, {
            global: { stubs: { Teleport: true } },
            props: {
                show: true,
                item: {
                    type: 'sticker',
                    key: 'maquina_libro',
                    name: 'Libro',
                    category: 'Stickers de la máquina',
                    rarity: 'comun',
                },
            },
        });

        expect(wrapper.text()).toContain('Stickers de la máquina');
        expect(wrapper.html()).not.toContain('{category}');
    });

    it('no muestra la clave interna ni la fecha ISO', () => {
        const wrapper = mount(AlbumDetailModal, {
            global: { stubs: { Teleport: true } },
            props: {
                show: true,
                item: {
                    type: 'sticker',
                    key: 'maquina_tintero',
                    name: 'Tintero',
                    category: 'Stickers de la máquina',
                    rarity: 'comun',
                    acquired_at: '2026-11-17T19:53:29.000000Z',
                },
            },
        });

        expect(wrapper.html()).not.toContain('#maquina_tintero');
        expect(wrapper.html()).not.toMatch(/\d{4}-\d{2}-\d{2}T/);
    });

    it('ofrece abrir la carta solo para cartas y emite su clave', async () => {
        const card = mount(AlbumDetailModal, {
            global: { stubs: { Teleport: true } },
            props: {
                show: true,
                item: {
                    type: 'card',
                    key: 'violet',
                    name: 'Violet Sorrengail',
                    category: 'Empíreo',
                    emblem: 'mask',
                    rarity: 'comun',
                },
            },
        });
        const sticker = mount(AlbumDetailModal, {
            global: { stubs: { Teleport: true } },
            props: {
                show: true,
                item: {
                    type: 'sticker',
                    key: 'maquina_libro',
                    name: 'Libro',
                    category: 'Stickers de la máquina',
                    rarity: 'comun',
                },
            },
        });

        expect(card.find('[data-open-card]').exists()).toBe(true);
        expect(sticker.find('[data-open-card]').exists()).toBe(false);
        expect(card.text()).not.toContain('Entendido');
        expect(sticker.text()).toContain('Entendido');

        await card.find('[data-open-card]').trigger('click');

        expect(card.emitted('open-card')).toEqual([['violet']]);
    });
});
