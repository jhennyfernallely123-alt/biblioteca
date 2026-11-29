import { mount } from '@vue/test-utils';
import { describe, expect, it, vi } from 'vitest';

vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div><slot /></div>' },
    Link: { template: '<a><slot /></a>' },
    router: { post: vi.fn(), patch: vi.fn(), delete: vi.fn() },
    usePage: () => ({ props: {} }),
}));

const ProductForm = (await import('../Products/Form.vue')).default;

describe('ProductForm admin', () => {
    it('permite seleccionar varias imagenes a la vez', () => {
        const wrapper = mount(ProductForm, {
            props: { product: null, categories: [{ id: 1, name: 'Categoria' }] },
            global: {
                stubs: {
                    Head: { template: '<div><slot /></div>' },
                    AuthenticatedLayout: { template: '<div><slot /></div>' },
                    FloatingInput: true,
                },
            },
        });

        const input = wrapper.get('input[type="file"]');
        expect(input.attributes('multiple')).toBeDefined();
        expect(input.attributes('accept')).toBe('image/*');
    });
});
