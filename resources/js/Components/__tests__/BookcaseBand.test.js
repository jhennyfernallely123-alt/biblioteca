import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { buildBands } from '../../bookcaseBands';

const mocks = vi.hoisted(() => ({ patch: vi.fn() }));

vi.mock('@inertiajs/vue3', () => ({ router: { patch: mocks.patch } }));

import BookcaseBand from '../BookcaseBand.vue';

function makeBand(book) {
    return { id: 0, books: [book], decorations: [] };
}

function makeBook(overrides = {}) {
    return {
        id: 7,
        title: 'Rayuela',
        author: 'Julio Cortázar',
        cover_path: null,
        shelf_id: 1,
        view_mode: 'spines',
        ...overrides,
    };
}

describe('BookcaseBand', () => {
    beforeEach(() => {
        mocks.patch.mockClear();
    });

    it('dibuja el lomo cuando el libro está en modo lomo', () => {
        const wrapper = mount(BookcaseBand, { props: { band: makeBand(makeBook()) } });

        const book = wrapper.find('[data-book-id="7"]');

        expect(book.classes()).toContain('h-40');
    });

    it('dibuja la portada cuando el libro está en modo portada', () => {
        const wrapper = mount(BookcaseBand, {
            props: { band: makeBand(makeBook({ view_mode: 'covers' })) },
        });

        const book = wrapper.find('[data-book-id="7"]');

        expect(book.classes()).not.toContain('h-40');
        expect(book.find('[class*="aspect-"]').exists()).toBe(true);
    });

    it('atenúa el libro que se está arrastrando', () => {
        const wrapper = mount(BookcaseBand, {
            props: { band: makeBand(makeBook()), draggingBookId: 7 },
        });

        expect(wrapper.find('[data-book-id="7"]').classes()).toContain('opacity-30');
    });

    it('cambia el modo de vista con el botón', async () => {
        const wrapper = mount(BookcaseBand, {
            props: { band: makeBand(makeBook({ view_mode: 'covers' })) },
        });

        const button = wrapper.find('button[aria-label="Cambiar vista del libro"]');

        expect(button.exists()).toBe(true);

        await button.trigger('click');

        expect(mocks.patch).toHaveBeenCalledWith(
            '/books/7/view-mode',
            { view_mode: 'spines' },
            { preserveScroll: true, preserveState: true }
        );
    });

    it('renderiza libros y decoraciones en una única secuencia ordenada', () => {
        const books = [
            makeBook({ id: 1, band: 0, band_position: 0, view_mode: 'covers' }),
            makeBook({ id: 2, band: 0, band_position: 1, view_mode: 'covers' }),
        ];
        const decorations = [
            { id: 15, kind: 'brujula', color: 'cream', band: 0, scale: 1, after_book_id: 1, sort: 0 },
        ];
        const band = buildBands(books, decorations)[0];
        const wrapper = mount(BookcaseBand, { props: { band } });

        const order = wrapper.findAll('[data-book-id], [data-decoration-id]').map((element) =>
            element.attributes('data-book-id')
                ? `b${element.attributes('data-book-id')}`
                : `d${element.attributes('data-decoration-id')}`
        );

        expect(order).toEqual(['b1', 'd15', 'b2']);
    });

    it('abre un hueco entre libros durante el arrastre de una decoración', () => {
        const books = [
            makeBook({ id: 1, band: 0, band_position: 0 }),
            makeBook({ id: 2, band: 0, band_position: 1 }),
            makeBook({ id: 3, band: 0, band_position: 2 }),
        ];
        const decorations = [
            { id: 15, kind: 'brujula', color: 'cream', band: 0, scale: 1, after_book_id: 3, sort: 0 },
        ];
        const wrapper = mount(BookcaseBand, {
            props: {
                band: buildBands(books, decorations)[0],
                editMode: true,
                dragActive: true,
                draggingDecorationId: 15,
                insertion: { shelfId: 0, targetKey: 'b2', position: 'before' },
                draggedWidth: 60,
                draggedHeight: 100,
            },
        });

        const order = wrapper.findAll('[data-item-key], [data-drop-placeholder]').map((element) =>
            element.attributes('data-drop-placeholder') !== undefined
                ? 'gap'
                : element.attributes('data-item-key')
        );

        expect(order).toEqual(['b1', 'gap', 'b2', 'b3']);
    });

    it('mezcla lomos y portadas en la misma banda', () => {
        const wrapper = mount(BookcaseBand, {
            props: {
                band: {
                    id: 0,
                    books: [makeBook({ id: 7 }), makeBook({ id: 8, view_mode: 'covers' })],
                    decorations: [],
                },
            },
        });

        expect(wrapper.find('[data-book-id="7"]').classes()).toContain('h-40');
        expect(wrapper.find('[data-book-id="8"]').classes()).not.toContain('h-40');
    });
});
