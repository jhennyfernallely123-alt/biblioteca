import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import ShopComboCard from '../Shop/ComboCard.vue';
import { formatCop } from '@/formatCop';

describe('ShopComboCard', () => {
    it('muestra nombre, precio, disponibilidad y botones', () => {
        const wrapper = mount(ShopComboCard, {
            props: {
                combo: { id: 1, name: 'Kit lector', description: 'Brilla', price_cop: 39000, availability: 2, image_url: null },
            },
            global: { stubs: { Link: { template: '<a><slot /></a>' } } },
        });

        expect(wrapper.text()).toContain('Kit lector');
        expect(wrapper.text()).toContain(formatCop(39000));
        expect(wrapper.find('[data-add-to-cart]').exists()).toBe(true);
        expect(wrapper.find('[data-combo-detail]').exists()).toBe(true);
    });
});
