import { mount } from '@vue/test-utils';
import { defineComponent, h, nextTick } from 'vue';
import { describe, expect, it, vi } from 'vitest';
import { useLibraryDrag } from './useLibraryDrag';

function fire(type, props, target = window) {
    const event = new Event(type, { bubbles: true, cancelable: true });

    Object.entries(props).forEach(([key, value]) => {
        Object.defineProperty(event, key, { value, configurable: true });
    });

    target.dispatchEvent(event);
}

function mountDrag(onDrop, options = {}) {
    const component = defineComponent({
        setup() {
            const drag = useLibraryDrag(
                () => [
                    {
                        id: 0,
                        books: [{ id: 1, title: 'Rayuela', view_mode: 'spines' }],
                        decorations: [],
                    },
                ],
                onDrop,
                { virtual: true, ...options }
            );

            return () =>
                h('div', { 'data-shelf-id': 0, onPointerdown: drag.onPointerDown }, [
                    h('a', {
                        'data-book-id': 1,
                        'data-test': 'book',
                        style: 'display: block; width: 40px; height: 40px',
                    }),
                ]);
        },
    });

    return mount(component, { attachTo: document.body });
}

describe('useLibraryDrag', () => {
    it('calcula el ancla mixta al arrastrar una decoración entre libros', async () => {
        const onDrop = vi.fn();
        const items = [
            { key: 'b1', type: 'book', id: 1, book: { id: 1, view_mode: 'covers' } },
            {
                key: 'd15',
                type: 'decoration',
                id: 15,
                decoration: { id: 15, after_book_id: 1, sort: 0 },
            },
            { key: 'b2', type: 'book', id: 2, book: { id: 2, view_mode: 'covers' } },
        ];
        const elements = {};

        const component = defineComponent({
            setup() {
                const drag = useLibraryDrag(
                    () => [{ id: 0, books: [items[0].book, items[2].book], decorations: [items[1].decoration], items }],
                    onDrop,
                    { virtual: true }
                );

                return () =>
                    h('div', { 'data-shelf-id': 0, onPointerdown: drag.onPointerDown }, [
                        h('a', {
                            ref: (el) => (elements.b1 = el),
                            'data-book-id': 1,
                            'data-item-key': 'b1',
                            style: 'display:block;width:80px;height:40px',
                        }),
                        h('a', {
                            ref: (el) => (elements.d15 = el),
                            'data-decoration-id': 15,
                            'data-item-key': 'd15',
                            style: 'display:block;width:80px;height:40px',
                        }),
                        h('a', {
                            ref: (el) => (elements.b2 = el),
                            'data-book-id': 2,
                            'data-item-key': 'b2',
                            style: 'display:block;width:80px;height:40px',
                        }),
                    ]);
            },
        });

        const wrapper = mount(component, { attachTo: document.body });
        await nextTick();

        elements.b1.getBoundingClientRect = () => ({ left: 0, right: 80, width: 80, top: 0, bottom: 40, height: 40 });
        elements.d15.getBoundingClientRect = () => ({ left: 80, right: 160, width: 80, top: 0, bottom: 40, height: 40 });
        elements.b2.getBoundingClientRect = () => ({ left: 160, right: 240, width: 80, top: 0, bottom: 40, height: 40 });
        document.elementFromPoint = vi.fn((x) => (x < 80 ? elements.b1 : x < 160 ? elements.d15 : elements.b2));

        fire(
            'pointerdown',
            { button: 0, pointerType: 'mouse', pointerId: 2, clientX: 120, clientY: 20 },
            elements.d15
        );
        fire('pointermove', { pointerId: 2, clientX: 90, clientY: 20 });
        fire('pointerup', { pointerId: 2, clientX: 90, clientY: 20 });
        await nextTick();

        expect(onDrop).toHaveBeenCalled();
        expect(onDrop.mock.calls[0][0]).toMatchObject({ type: 'decoration', item: { id: 15 } });
        expect(onDrop.mock.calls[0][2]).toMatchObject({ shelfId: 0, targetKey: 'b2', position: 'before' });
        wrapper.unmount();
    });

    it('permite soltar en la banda 0', async () => {
        const onDrop = vi.fn();
        const wrapper = mountDrag(onDrop);

        document.elementFromPoint = vi.fn(() => wrapper.element);

        await nextTick();

        fire(
            'pointerdown',
            {
                button: 0,
                pointerType: 'mouse',
                pointerId: 1,
                clientX: 10,
                clientY: 10,
            },
            wrapper.get('[data-test="book"]').element
        );

        fire('pointermove', { pointerId: 1, clientX: 10, clientY: 35 });
        fire('pointerup', { pointerId: 1, clientX: 10, clientY: 35 });
        await nextTick();

        expect(onDrop).toHaveBeenCalled();
        expect(onDrop.mock.calls[0][1]).toBe(0);
        expect(onDrop.mock.calls[0][2]).toMatchObject({ shelfId: 0 });
    });

    it('no inicia el arrastre cuando el modo de edición está desactivado', async () => {
        const onDrop = vi.fn();
        const wrapper = mountDrag(onDrop, { enabled: () => false });

        document.elementFromPoint = vi.fn(() => wrapper.element);
        await nextTick();

        fire(
            'pointerdown',
            { button: 0, pointerType: 'mouse', pointerId: 3, clientX: 10, clientY: 10 },
            wrapper.get('[data-test="book"]').element
        );
        fire('pointermove', { pointerId: 3, clientX: 40, clientY: 10 });
        fire('pointerup', { pointerId: 3, clientX: 40, clientY: 10 });
        await nextTick();

        expect(onDrop).not.toHaveBeenCalled();
        wrapper.unmount();
    });
});
