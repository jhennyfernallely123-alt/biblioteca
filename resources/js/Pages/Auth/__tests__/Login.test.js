import { mount } from '@vue/test-utils';
import { h } from 'vue';
import { beforeEach, describe, expect, it, vi } from 'vitest';

const mocks = vi.hoisted(() => ({
    post: vi.fn(),
    reset: vi.fn(),
    page: { props: { socialProviders: { google: false }, flash: {} } },
    form: { email: '', password: '', remember: false, processing: false, errors: {} },
}));

vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div><slot /></div>' },
    Link: {
        props: ['href'],
        inheritAttrs: false,
        setup(props, { attrs, slots }) {
            return () => h('a', { href: props.href, ...attrs }, slots.default?.());
        },
    },
    usePage: () => mocks.page,
    useForm: () => ({ ...mocks.form, post: mocks.post, reset: mocks.reset }),
}));

import Login from '../Login.vue';

describe('Login', () => {
    beforeEach(() => {
        mocks.page.props.socialProviders = { google: false };
        mocks.page.props.flash = {};
        mocks.form.processing = false;
        mocks.form.errors = {};
    });

    it('muestra el formulario, el ojo de contraseña y el proveedor deshabilitado', () => {
        const wrapper = mount(Login, { props: { canResetPassword: true } });

        expect(wrapper.text()).toContain('Iniciar sesión');
        expect(wrapper.find('#email').exists()).toBe(true);
        expect(wrapper.get('#password').attributes('type')).toBe('password');
        expect(wrapper.text()).toContain('O CONTINÚA CON');
        expect(wrapper.text()).toContain('PRÓXIMAMENTE');
    });

    it('muestra y permite cerrar la confirmación de recuperación de contraseña', async () => {
        const wrapper = mount(Login, {
            props: { canResetPassword: true, status: 'password-reset-link-sent' },
        });

        const notification = wrapper.get('.login-status--recovery');

        expect(notification.text()).toContain('¡Solicitud de recuperación exitosa!');
        expect(notification.text()).toContain('revisa la carpeta de spam o correo no deseado.');

        await wrapper.get('button[aria-label="Cerrar notificación"]').trigger('click');

        expect(wrapper.find('.login-status--recovery').exists()).toBe(false);
    });

    it('envía el formulario a /login', async () => {
        const wrapper = mount(Login, { props: { canResetPassword: true } });

        await wrapper.get('form').trigger('submit');

        expect(mocks.post).toHaveBeenCalledWith('/login', expect.any(Object));
    });

    it('presenta la marca oficial con el logo original y el formulario oscuro', () => {
        const wrapper = mount(Login, { props: { canResetPassword: true } });

        expect(wrapper.find('.bookjhestic-login').exists()).toBe(true);
        expect(wrapper.get('img[src="/logo.png"]').attributes('alt')).toContain('BOOKJHESTIC');
        expect(wrapper.get('img[src="/logo.png"]').attributes('alt')).toContain('Tu refugio entre historias.');
        expect(wrapper.get('.bookjhestic-login__brand-side').text()).toBe('');
        expect(wrapper.get('#email').attributes('placeholder')).toBe('Ingresa tu correo electrónico');
        expect(wrapper.get('#password').attributes('placeholder')).toBe('Ingresa tu contraseña');
    });

    it('usa Google real si está configurado y no muestra Facebook', () => {
        mocks.page.props.socialProviders = { google: true };
        const wrapper = mount(Login, { props: { canResetPassword: true } });

        expect(wrapper.find('a[href="/auth/google/redirect"]').exists()).toBe(true);
        expect(wrapper.find('a[href="/auth/facebook/redirect"]').exists()).toBe(false);
        expect(wrapper.text()).not.toContain('Facebook');
    });

    it('mantiene errores reales, recuperación y deshabilita el envío mientras procesa', () => {
        mocks.form.errors = { email: 'Estas credenciales no coinciden.', password: 'Contraseña obligatoria.' };
        mocks.form.processing = true;
        const wrapper = mount(Login, { props: { canResetPassword: true } });

        expect(wrapper.text()).toContain('Estas credenciales no coinciden.');
        expect(wrapper.text()).toContain('Contraseña obligatoria.');
        expect(wrapper.get('#password').attributes('aria-invalid')).toBe('true');
        expect(wrapper.find('a[href="/forgot-password"]').exists()).toBe(true);
        expect(wrapper.find('a[href="/register"]').exists()).toBe(true);
        expect(wrapper.get('button[type="submit"]').attributes('disabled')).toBeDefined();
    });

    it('conserva recordarme, el ojo de contraseña y los errores compartidos', async () => {
        mocks.page.props.flash = { error: 'No se pudo continuar.' };
        const wrapper = mount(Login, { props: { canResetPassword: true } });

        expect(wrapper.get('[role="alert"]').text()).toContain('No se pudo continuar.');
        await wrapper.get('input[name="remember"]').setValue(true);
        expect(wrapper.get('input[name="remember"]').element.checked).toBe(true);
        await wrapper.get('button[aria-label="Mostrar contraseña"]').trigger('click');
        expect(wrapper.get('#password').attributes('type')).toBe('text');
    });
});
