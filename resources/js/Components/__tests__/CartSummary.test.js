import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import CartSummary from '../Shop/CartSummary.vue';
import { formatCop } from '@/formatCop';

describe('CartSummary', () => {
    it('muestra subtotal y total en COP', () => {
        const wrapper = mount(CartSummary, {
            props: { totals: { count: 3, subtotal_cop: 45000, total_cop: 45000 } },
        });

        expect(wrapper.text()).toContain(formatCop(45000));
    });
});
