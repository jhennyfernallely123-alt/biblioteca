import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import LibraryDecoration from '../LibraryDecoration.vue';

describe('LibraryDecoration', () => {
    it('mantiene la decoración dentro de la repisa y conserva la proporción', () => {
        const wrapper = mount(LibraryDecoration, {
            props: {
                decoration: { id: 1, kind: 'lamp', x: 0, scale: 1, z_index: 1 },
                shelfWidth: 300,
                shelfHeight: 200,
                editable: true,
                selected: true,
            },
        });

        const left = Number.parseFloat(wrapper.element.style.left);
        expect(left).toBeGreaterThan(0);
        expect(left).toBeLessThan(50);
        expect(wrapper.classes()).toContain('library-decoration--selected');
        expect(wrapper.find('img').attributes('src')).toContain('/illustrated/lampara.webp');
    });
});
