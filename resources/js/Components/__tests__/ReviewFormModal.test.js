import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null }));

vi.mock('@inertiajs/vue3', () => ({ usePage: () => mocks.page }));

HTMLDialogElement.prototype.showModal = vi.fn();
HTMLDialogElement.prototype.close = vi.fn();

import ReviewFormModal from '../ReviewFormModal.vue';

describe('ReviewFormModal', () => {
    beforeEach(() => {
        mocks.page = { props: { locale: 'es', translations: {} } };
    });

    it('abre el lightbox y envía la puntuación elegida', async () => {
        const wrapper = mount(ReviewFormModal, {
            props: {
                show: true,
                books: [{ id: 7, title: 'Libro', author: 'Autora' }],
            },
        });

        expect(wrapper.find('input[type="range"]').exists()).toBe(false);

        await wrapper.find('[data-rating-open="star"]').trigger('click');
        await wrapper.find('[data-rating-input]').setValue('3.8');
        await wrapper.find('[data-rating-accept]').trigger('click');
        await wrapper.find('[data-review-body]').setValue('Mi reseña');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.emitted('submit')[0][0]).toEqual({
            book_id: 7,
            rating: 3.8,
            body: 'Mi reseña',
        });
    });
});
