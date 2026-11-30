import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({ page: null, patch: vi.fn() }));

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => mocks.page,
    router: { patch: mocks.patch },
}));

import ThemeSwitch from '../ThemeSwitch.vue';

describe('ThemeSwitch', () => {
    beforeEach(() => {
        mocks.page = { props: { auth: { user: { theme: 'light' } } } };
        document.documentElement.dataset.theme = 'light';
        mocks.patch.mockReset();
    });

    it('cambia a oscuro y guarda la preferencia', async () => {
        const wrapper = mount(ThemeSwitch);

        await wrapper.get('input[role="switch"]').setValue(true);

        expect(document.documentElement.dataset.theme).toBe('dark');
        expect(mocks.patch).toHaveBeenCalledWith(
            '/settings/theme',
            { theme: 'dark' },
            expect.any(Object)
        );
    });

    it('cambia a claro desde el modo oscuro', async () => {
        mocks.page = { props: { auth: { user: { theme: 'dark' } } } };
        document.documentElement.dataset.theme = 'dark';

        const wrapper = mount(ThemeSwitch);
        await wrapper.get('input[role="switch"]').setValue(false);

        expect(document.documentElement.dataset.theme).toBe('light');
        expect(mocks.patch).toHaveBeenCalledWith(
            '/settings/theme',
            { theme: 'light' },
            expect.any(Object)
        );
    });
});
