import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import ShopProductCard from '../Shop/ProductCard.vue';
import { formatCop } from '@/formatCop';

describe('ShopProductCard', () => {
    it('muestra nombre, precio, disponibilidad y botones', () => {
        const wrapper = mount(ShopProductCard, {
            props: {
                product: { id: 1, name: 'Marcador luna', description: 'Brilla', category: 'Marcadores', price_cop: 12000, availability: 3, image_url: '/a.png', image_urls: ['/a.png', '/b.png'] },
            },
            global: { stubs: { Link: { template: '<a><slot /></a>' } } },
        });

        expect(wrapper.text()).toContain('Marcador luna');
        expect(wrapper.text()).toContain('Marcadores');
        expect(wrapper.text()).toContain(formatCop(12000));
        expect(wrapper.find('[data-add-to-cart]').exists()).toBe(true);
        expect(wrapper.find('[data-product-detail]').exists()).toBe(true);
        expect(wrapper.get('img').attributes('src')).toBe('/a.png');
    });
});
