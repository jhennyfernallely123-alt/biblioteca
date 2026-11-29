import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null }));

vi.mock('@inertiajs/vue3', () => ({ usePage: () => mocks.page }));

import RatingLightbox from '../RatingLightbox.vue';

describe('RatingLightbox', () => {
    beforeEach(() => {
        mocks.page = { props: { locale: 'es', translations: {} } };
    });

    it('emite la puntuación con media estrella al aceptar', async () => {
        const wrapper = mount(RatingLightbox, {
            props: { show: true, value: 3.5 },
        });

        await wrapper.find('[data-rating-star="5"] button').trigger('click');
        await wrapper.find('[data-rating-accept]').trigger('click');

        expect(wrapper.emitted('accept')[0][0]).toBe(4.5);
    });

    it('acepta un valor escrito en el campo numérico', async () => {
        const wrapper = mount(RatingLightbox, { props: { show: true, value: 3.5 } });

        await wrapper.find('[data-rating-input]').setValue('3.8');
        await wrapper.find('[data-rating-accept]').trigger('click');

        expect(wrapper.emitted('accept')[0][0]).toBe(3.8);
    });

    it('no cambia el valor al cancelar', async () => {
        const wrapper = mount(RatingLightbox, {
            props: { show: true, value: 3.5 },
        });

        await wrapper.find('[data-rating-star="5"] button').trigger('click');
        await wrapper.find('[data-rating-cancel]').trigger('click');

        expect(wrapper.emitted('close')).toBeTruthy();
        expect(wrapper.emitted('accept')).toBeUndefined();
    });
});
