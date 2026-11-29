import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import RatingField from '../RatingField.vue';
import { RATING_ACTIVE, ratingShapes } from '../ratingArt.js';

describe('RatingField', () => {
    it('emite el valor elegido en el lightbox', async () => {
        const wrapper = mount(RatingField, { props: { modelValue: 3, label: 'Estrellas', min: 1 } });

        await wrapper.find('[data-rating-open="star"]').trigger('click');
        await wrapper.find('[data-rating-input]').setValue('3.8');
        await wrapper.find('[data-rating-accept]').trigger('click');

        expect(wrapper.emitted('update:modelValue')[0][0]).toBe(3.8);
    });

    const categories = [
        { kind: 'star', label: 'Estrellas' },
        { kind: 'chili', label: 'Picante' },
        { kind: 'heart', label: 'Corazones' },
        { kind: 'drop', label: 'Gotas' },
        { kind: 'crystal', label: 'Cristales' },
    ];

    describe.each(categories)('categoría $kind', ({ kind, label }) => {
        it('abre el modal al hacer clic en el número, con el icono y color correctos', async () => {
            const wrapper = mount(RatingField, {
                props: { modelValue: 2.5, kind, label, min: 0 },
            });

            expect(wrapper.find('[data-rating-lightbox]').exists()).toBe(false);

            await wrapper.find(`[data-rating-open="${kind}"]`).trigger('click');

            const modal = wrapper.find('[data-rating-lightbox]');
            expect(modal.exists()).toBe(true);
            expect(modal.find('[data-rating-input]').element.value).toBe('2.5');

            const expectedShape = ratingShapes(kind).find((shape) => shape.d);
            expect(modal.html()).toContain(`d="${expectedShape.d}"`);
            expect(modal.html()).toContain(RATING_ACTIVE[kind]);
        });

        it('acepta el cambio con los controles y lo guarda', async () => {
            const wrapper = mount(RatingField, {
                props: { modelValue: 2.5, kind, label, min: 0 },
            });

            await wrapper.find(`[data-rating-open="${kind}"]`).trigger('click');
            const modal = wrapper.find('[data-rating-lightbox]');

            await modal.find('[data-rating-plus]').trigger('click');
            await modal.find('[data-rating-accept]').trigger('click');

            expect(wrapper.emitted('update:modelValue')[0][0]).toBe(2.6);
            expect(wrapper.find('[data-rating-lightbox]').exists()).toBe(false);
        });

        it('cancera sin guardar cambios', async () => {
            const wrapper = mount(RatingField, {
                props: { modelValue: 2.5, kind, label, min: 0 },
            });

            await wrapper.find(`[data-rating-open="${kind}"]`).trigger('click');
            const modal = wrapper.find('[data-rating-lightbox]');

            await modal.find('[data-rating-input]').setValue('4.8');
            await modal.find('[data-rating-cancel]').trigger('click');

            expect(wrapper.emitted('update:modelValue')).toBeUndefined();
            expect(wrapper.find('[data-rating-lightbox]').exists()).toBe(false);
        });
    });
});
