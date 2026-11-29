import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null }));
vi.mock('@inertiajs/vue3', () => ({ usePage: () => mocks.page }));

import ReviewSidebar from '../ReviewSidebar.vue';

describe('ReviewSidebar', () => {
    beforeEach(() => {
        mocks.page = { props: { locale: 'es', translations: {} } };
    });

    it('muestra lectoras, tendencias y actividad', () => {
        const wrapper = mount(ReviewSidebar, {
            props: {
                sidebar: {
                    active_readers: [{ name: 'Lectora', total: 3, avg: 4.5 }],
                    trending: [{ title: 'Libro', total: 2, avg: 4.5 }],
                    activity: [{ name: 'Lectora', book: 'Libro', rating: 4.5, created_at: '2026-11-17T00:00:00.000000Z' }],
                },
            },
        });

        expect(wrapper.text()).toContain('Lectoras activas');
        expect(wrapper.text()).toContain('Lectora');
        expect(wrapper.text()).toContain('Libro');
    });
});
