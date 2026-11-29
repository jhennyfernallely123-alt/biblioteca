import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div><slot /></div>' },
    Link: { template: '<a><slot /></a>' },
    router: { post: vi.fn(), patch: vi.fn(), delete: vi.fn() },
    usePage: () => ({ props: {} }),
}));

const Cart = (await import('../Cart.vue')).default;

describe('Cart', () => {
    it('pide direccion y telefono y muestra pago contra entrega', () => {
        const wrapper = mount(Cart, {
            props: {
                items: [{ id: 1, name: 'Marcador', unit_price_cop: 1000, subtotal_cop: 1000, quantity: 1, availability: 3, image_url: null }],
                totals: { count: 1, subtotal_cop: 1000, total_cop: 1000 },
            },
            global: {
                stubs: {
                    Head: { template: '<div><slot /></div>' },
                    AuthenticatedLayout: { template: '<div><slot /></div>' },
                },
            },
        });

        const controls = [...wrapper.findAll('input'), ...wrapper.findAll('textarea')];
        expect(controls.length).toBeGreaterThanOrEqual(2);
        expect(controls.every((control) => control.attributes('required') !== undefined)).toBe(true);
        expect(wrapper.text()).toContain('Pago contra entrega');
    });
});
