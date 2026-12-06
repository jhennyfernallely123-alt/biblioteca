import { mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { activeSeasonsFor } from '../../decorationSeasons';

const mocks = vi.hoisted(() => ({
    post: vi.fn(),
    delete: vi.fn(),
}));

vi.mock('@inertiajs/vue3', () => ({
    router: { post: mocks.post, delete: mocks.delete },
    usePage: () => ({ props: {} }),
}));

import DecorationCatalog from '../DecorationCatalog.vue';

describe('DecorationCatalog', () => {
    beforeEach(() => {
        mocks.post.mockClear();
        mocks.delete.mockClear();
        vi.useFakeTimers();
        vi.setSystemTime(new Date('2026-02-20T12:00:00Z'));
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('muestra la barra de categorías y los objetos permanentes en «Todos»', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        const filters = wrapper.findAll('[data-category-filter]');

        expect(filters.map((item) => item.attributes('data-category-filter'))).toEqual([
            'all',
            'table',
            'plants',
            'light',
            'curios',
            'keepsakes',
        ]);
        expect(filters[0].attributes('aria-pressed')).toBe('true');
        expect(wrapper.findAll('[data-category-filter] svg')).toHaveLength(6);
        expect(filters.map((item) => item.text())).toEqual([
            'Todos',
            'Mesa y té',
            'Flores y plantas',
            'Luz y velas',
            'Curiosidades',
            'Mascotas y recuerdos',
        ]);
        expect(wrapper.findAll('[data-decoration-card]')).toHaveLength(22);
    });

    it('muestra el nombre de forma horizontal y legible', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });
        const name = wrapper.find('[data-decoration-name][data-kind="cup"]');

        expect(name.exists()).toBe(true);
        expect(name.text()).toBe('Taza');
        expect(name.classes()).toContain('text-center');
        expect(wrapper.html()).not.toContain('writing-mode:vertical-rl');
    });

    it('filtra el catálogo al elegir una categoría', async () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        await wrapper.find('[data-category-filter="plants"]').trigger('click');

        const cards = wrapper.findAll('[data-decoration-card]');

        expect(cards.map((card) => card.attributes('data-decoration-card'))).toEqual([
            'roses',
            'plant',
            'vase',
        ]);
        expect(wrapper.find('[data-category-filter="plants"]').attributes('aria-pressed')).toBe('true');

        await wrapper.find('[data-category-filter="all"]').trigger('click');

        expect(wrapper.findAll('[data-decoration-card]')).toHaveLength(22);
    });

    it('muestra el catálogo y añade con el color por defecto', async () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        expect(wrapper.find('[data-decoration-card="cup"]').exists()).toBe(true);

        await wrapper.find('[data-decoration-add="cup"]').trigger('click');

        expect(mocks.post).toHaveBeenCalledWith(
            '/decorations',
            { kind: 'cup', color: 'cream' },
            expect.objectContaining({ preserveScroll: true })
        );
    });

    it('conserva los tipos permanentes visibles', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        for (const kind of [
            'vase', 'lantern', 'clock', 'magnifying_glass', 'key',
            'globe', 'typewriter', 'owl',
        ]) {
            expect(wrapper.find(`[data-decoration-card="${kind}"]`).exists()).toBe(true);
        }

        expect(wrapper.find('[data-decoration-card="photo_frame"]').exists()).toBe(false);
        expect(wrapper.find('[data-decoration-card="open_book"]').exists()).toBe(false);
    });

    it('muestra todas las temporadas al master y mueve libro abierto a Día del Libro', () => {
        const wrapper = mount(DecorationCatalog, {
            props: { decorations: [], isMaster: true },
        });

        const seasons = wrapper.findAll('[data-decoration-season]');

        expect(seasons).toHaveLength(9);
        expect(
            wrapper
                .find('[data-decoration-season="book_day"]')
                .find('[data-decoration-card="open_book"]')
                .exists()
        ).toBe(true);
    });

    it('limita las temporadas a las activas para una cuenta normal', () => {
        const wrapper = mount(DecorationCatalog, {
            props: { decorations: [], isMaster: false },
        });

        expect(wrapper.findAll('[data-decoration-season]')).toHaveLength(0);
    });

    it('calcula las temporadas activas con la zona horaria de Bogotá', () => {
        const bookDay = activeSeasonsFor(new Date('2026-04-25T18:00:00Z'));

        expect(bookDay.map((season) => season.key)).toEqual(['spring', 'book_day']);
    });

    it('no muestra controles de color', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        expect(wrapper.find('[data-color-toggle="cup"]').exists()).toBe(false);
        expect(wrapper.find('[data-color-palette="cup"]').exists()).toBe(false);
        expect(wrapper.find('[data-color="cup"][data-color-key="gold"]').exists()).toBe(false);
    });

    it('no muestra el listado de objetos colocados', () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [
                    { id: 5, kind: 'cup', color: 'rose', shelf: { id: 1, name: 'En biblioteca' } },
                ],
            },
        });

        expect(wrapper.find('[data-decoration-row]').exists()).toBe(false);
        expect(wrapper.find('[data-decorations-clear]').exists()).toBe(false);
    });

    it('convierte el botón en quitar y elimina el último objeto de ese tipo', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [
                    { id: 5, kind: 'cup', color: 'rose', shelf: { id: 1, name: 'En biblioteca' } },
                    { id: 9, kind: 'cup', color: 'gold', shelf: { id: 1, name: 'En biblioteca' } },
                ],
            },
        });

        expect(wrapper.find('[data-decoration-add="cup"]').exists()).toBe(false);
        expect(wrapper.find('[data-decoration-remove="cup"]').text()).toBe('Quitar');
        expect(wrapper.find('[data-decoration-add="roses"]').exists()).toBe(true);

        await wrapper.find('[data-decoration-remove="cup"]').trigger('click');

        expect(mocks.delete).toHaveBeenCalledWith('/decorations/9', { preserveScroll: true });
    });
});
