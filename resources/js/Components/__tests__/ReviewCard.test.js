import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null }));

vi.mock('@inertiajs/vue3', () => ({ usePage: () => mocks.page }));

import ReviewCard from '../ReviewCard.vue';

describe('ReviewCard', () => {
    beforeEach(() => {
        mocks.page = { props: { locale: 'es', translations: {} } };
    });

    const review = {
        id: 1,
        user_id: 2,
        author_name: 'Lectora',
        book_title: 'Alas de sangre',
        book_author: 'Rebecca Yarros',
        rating: 3.5,
        body: 'Muy entretenido.',
        cover_url: null,
        book_genre: 'misterio',
        created_at: '2026-11-17T00:00:00.000000Z',
    };

    it('muestra media estrella y los datos del libro', () => {
        const wrapper = mount(ReviewCard, { props: { review, currentUserId: 2 } });

        expect(wrapper.text()).toContain('Alas de sangre');
        expect(wrapper.text()).toContain('Rebecca Yarros');
        expect(wrapper.find('[role="img"]').attributes('aria-label')).toBe('3.5 / 5');
        expect(wrapper.html()).toContain('clip-path: inset(0 50% 0 0)');
        expect(wrapper.find('[data-review-genre]').exists()).toBe(true);
    });

    it('solo ofrece editar y borrar en las reseñas propias', () => {
        const own = mount(ReviewCard, { props: { review, currentUserId: 2 } });
        const other = mount(ReviewCard, { props: { review, currentUserId: 99 } });

        expect(own.find('[data-review-edit]').exists()).toBe(true);
        expect(other.find('[data-review-edit]').exists()).toBe(false);
        expect(other.find('[data-review-delete]').exists()).toBe(false);
    });
});
