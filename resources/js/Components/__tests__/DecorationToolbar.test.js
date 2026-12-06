import { mount } from '@vue/test-utils';
import { nextTick } from 'vue';
import { describe, expect, it } from 'vitest';
import DecorationToolbar from '../DecorationToolbar.vue';

const props = () => ({
    decoration: { id: 29, kind: 'brujula', color: 'cream', band: 0 },
    scale: 120,
    shelfOptions: [
        { id: 0, label: 'Repisa 1' },
        { id: 1, label: 'Repisa 2' },
    ],
    currentBand: 0,
    placement: 'above',
    positionStyle: { left: '10px', top: '10px' },
    arrowStyle: { left: '20px' },
});

function mountToolbar() {
    return mount(DecorationToolbar, { props: props(), attachTo: document.body });
}

function toolbarElement() {
    return document.querySelector('[data-decoration-toolbar]');
}

function buttonByLabel(label) {
    return [...toolbarElement().querySelectorAll('button')].find(
        (button) => button.getAttribute('aria-label') === label
    );
}

describe('DecorationToolbar', () => {
    it('muestra una sola barra flotante con los valores reales', async () => {
        const wrapper = mountToolbar();
        await nextTick();

        expect(document.querySelectorAll('[data-decoration-toolbar]')).toHaveLength(1);
        expect(toolbarElement().textContent).toContain('Brújula');
        expect(toolbarElement().textContent).toContain('120%');
        expect(toolbarElement().textContent).toContain('Repisa 1');
        expect(toolbarElement().style.left).toBe('10px');

        wrapper.unmount();
    });

    it('emite las acciones de tamaño sin duplicar controles', async () => {
        const wrapper = mountToolbar();
        await nextTick();

        buttonByLabel('Disminuir tamaño').click();
        buttonByLabel('Aumentar tamaño').click();
        buttonByLabel('Restablecer tamaño').click();
        buttonByLabel('Quitar decoración').click();
        await nextTick();

        expect(wrapper.emitted('decrease')).toHaveLength(1);
        expect(wrapper.emitted('increase')).toHaveLength(1);
        expect(wrapper.emitted('reset')).toHaveLength(1);
        expect(wrapper.emitted('remove')).toHaveLength(1);

        const slider = toolbarElement().querySelector('input[type="range"]');
        slider.value = '140';
        slider.dispatchEvent(new Event('input', { bubbles: true }));
        slider.dispatchEvent(new Event('change', { bubbles: true }));
        await nextTick();

        expect(wrapper.emitted('preview-scale')[0]).toEqual([1.4]);
        expect(wrapper.emitted('save-scale')).toHaveLength(1);

        wrapper.unmount();
    });

    it('abre un único desplegable con todas las repisas y mueve la decoración', async () => {
        const wrapper = mountToolbar();
        await nextTick();

        const location = toolbarElement().querySelector('[data-toolbar-location]');
        location.querySelector('button').click();
        await nextTick();

        const options = [...location.querySelectorAll('button')].slice(1);

        expect(options).toHaveLength(2);
        expect(options[0].textContent).toContain('Repisa 1');
        expect(options[1].textContent).toContain('Repisa 2');

        options[1].click();
        await nextTick();

        expect(wrapper.emitted('move')[0]).toEqual([1]);
        expect(location.querySelector('button').getAttribute('aria-expanded')).toBe('false');

        wrapper.unmount();
    });

    it('abre el selector hacia arriba en la barra inferior móvil', async () => {
        const wrapper = mount(DecorationToolbar, {
            props: { ...props(), placement: 'bottom' },
            attachTo: document.body,
        });
        await nextTick();

        toolbarElement().querySelector('[data-toolbar-location] button').click();
        await nextTick();

        expect(toolbarElement().querySelector('[data-toolbar-location] .absolute').classList.contains('bottom-full')).toBe(true);

        wrapper.unmount();
    });
});
