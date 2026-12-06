import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import LibraryDecoration from '../LibraryDecoration.vue';

describe('LibraryDecoration', () => {
    it('ocupa su propio hueco en la secuencia sin posicionamiento absoluto', () => {
        const wrapper = mount(LibraryDecoration, {
            props: {
                decoration: { id: 1, kind: 'lamp', scale: 1 },
                itemKey: 'd1',
                editable: true,
                selected: true,
            },
        });

        expect(wrapper.element.style.left).toBe('');
        expect(wrapper.attributes('data-item-key')).toBe('d1');
        expect(wrapper.classes()).toContain('library-decoration--selected');
        expect(wrapper.classes()).toContain('library-decoration--inline');
        expect(wrapper.element.style.height).toContain('%');
        expect(wrapper.find('img').attributes('src')).toContain('/illustrated/lampara.webp');
    });
});
