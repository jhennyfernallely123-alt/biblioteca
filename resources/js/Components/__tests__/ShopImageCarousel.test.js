import { mount } from '@vue/test-utils';
import { afterEach, describe, expect, it, vi } from 'vitest';
import ShopImageCarousel from '../Shop/ShopImageCarousel.vue';

describe('ShopImageCarousel', () => {
    afterEach(() => vi.useRealTimers());

    it('rota las imagenes cada 1.5 s mientras el cursor esta encima', async () => {
        vi.useFakeTimers();
        const wrapper = mount(ShopImageCarousel, {
            props: { images: ['/a.png', '/b.png', '/c.png'], alt: 'Producto' },
        });
        const img = wrapper.get('img');

        expect(img.attributes('src')).toBe('/a.png');

        await wrapper.trigger('mouseenter');
        vi.advanceTimersByTime(1500);
        await wrapper.vm.$nextTick();
        expect(img.attributes('src')).toBe('/b.png');

        vi.advanceTimersByTime(1500);
        await wrapper.vm.$nextTick();
        expect(img.attributes('src')).toBe('/c.png');

        await wrapper.trigger('mouseleave');
        vi.advanceTimersByTime(3000);
        await wrapper.vm.$nextTick();
        expect(img.attributes('src')).toBe('/a.png');
    });

    it('no rota con una sola imagen', async () => {
        vi.useFakeTimers();
        const wrapper = mount(ShopImageCarousel, {
            props: { images: ['/a.png'], alt: 'Producto' },
        });

        await wrapper.trigger('mouseenter');
        vi.advanceTimersByTime(5000);
        await wrapper.vm.$nextTick();

        expect(wrapper.get('img').attributes('src')).toBe('/a.png');
    });
});
