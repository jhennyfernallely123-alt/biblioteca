import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import SocialLoginButtons from '../SocialLoginButtons.vue';

describe('SocialLoginButtons', () => {
    it('muestra Google deshabilitado sin credenciales', () => {
        const wrapper = mount(SocialLoginButtons, {
            props: { providers: { google: false } },
        });

        const buttons = wrapper.findAll('button');

        expect(buttons).toHaveLength(1);
        expect(buttons[0].attributes('disabled')).toBeDefined();
        expect(buttons[0].attributes('aria-disabled')).toBe('true');
        expect(wrapper.text()).toContain('Próximamente');
        expect(wrapper.text()).not.toContain('Facebook');
    });

    it('crea el enlace real de Google cuando hay credenciales', () => {
        const wrapper = mount(SocialLoginButtons, {
            props: { providers: { google: true } },
        });

        expect(wrapper.find('a[href="/auth/google/redirect"]').exists()).toBe(true);
        expect(wrapper.find('a[href="/auth/facebook/redirect"]').exists()).toBe(false);
        expect(wrapper.find('button[disabled]').exists()).toBe(false);
        expect(wrapper.find('.social-login-buttons__item--single').exists()).toBe(true);
        expect(wrapper.text()).not.toContain('Facebook');
    });

    it('centra Google como opción social única', () => {
        const wrapper = mount(SocialLoginButtons, {
            props: { providers: { google: true } },
        });

        expect(wrapper.find('a[href="/auth/google/redirect"]').exists()).toBe(true);
        expect(wrapper.find('a[href="/auth/facebook/redirect"]').exists()).toBe(false);
        expect(wrapper.findAll('a')).toHaveLength(1);
        expect(wrapper.find('.social-login-buttons__item--single').exists()).toBe(true);
        expect(wrapper.text()).not.toContain('Facebook');
    });
});
