import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import QuantitySelector from '../Shop/QuantitySelector.vue';

describe('QuantitySelector', () => {
    it('respeta el minimo y el maximo de disponibilidad', async () => {
        const wrapper = mount(QuantitySelector, {
            props: { modelValue: 1, max: 2 },
        });

        await wrapper.find('[data-qty-minus]').trigger('click');
        expect(wrapper.emitted('update:modelValue')).toBeUndefined();

        await wrapper.find('[data-qty-plus]').trigger('click');
        await wrapper.find('[data-qty-plus]').trigger('click');
        expect(wrapper.emitted('update:modelValue').at(-1)[0]).toBe(2);
    });
});
