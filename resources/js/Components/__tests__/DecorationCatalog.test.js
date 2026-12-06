import { mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { nextTick } from 'vue';

const mocks = vi.hoisted(() => ({
    post: vi.fn(),
    patch: vi.fn(),
    delete: vi.fn(),
    reload: vi.fn(),
}));

vi.mock('@inertiajs/vue3', () => ({
    router: { post: mocks.post, patch: mocks.patch, delete: mocks.delete, reload: mocks.reload },
    usePage: () => ({ props: {} }),
}));

import DecorationCatalog from '../DecorationCatalog.vue';

describe('DecorationCatalog', () => {
    beforeEach(() => {
        mocks.post.mockClear();
        mocks.patch.mockClear();
        mocks.delete.mockClear();
        mocks.reload.mockClear();
        vi.useFakeTimers();
        vi.setSystemTime(new Date('2026-02-20T12:00:00Z'));
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('muestra la barra de categorías y los objetos permanentes en «Todos»', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        const filters = wrapper.findAll('[data-category-filter]');

        expect(filters.map((item) => item.attributes('data-category-filter'))).toEqual([
            'all',
            'table',
            'plants',
            'light',
            'curios',
            'magic',
            'keepsakes',
        ]);
        expect(filters[0].attributes('aria-pressed')).toBe('true');
        expect(wrapper.findAll('[data-category-filter] svg')).toHaveLength(7);
        expect(filters.map((item) => item.text())).toEqual([
            'Todos',
            'Hogar y confort',
            'Naturaleza',
            'Iluminación',
            'Accesorios literarios',
            'Magia y fantasía',
            'Compañeros literarios',
        ]);
        expect(wrapper.findAll('[data-decoration-card]')).toHaveLength(86);
    });

    it('muestra el nombre de forma horizontal y legible', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });
        const name = wrapper.find('[data-decoration-name][data-kind="cup"]');

        expect(name.exists()).toBe(true);
        expect(name.text()).toBe('Taza');
        expect(name.classes()).toContain('text-center');
        expect(wrapper.html()).not.toContain('writing-mode:vertical-rl');
        expect(wrapper.find('[data-decoration-name][data-kind="cat"]').text()).toBe('Gato naranja');
    });

    it('filtra el catálogo al elegir una categoría', async () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        await wrapper.find('[data-category-filter="plants"]').trigger('click');

        const cards = wrapper.findAll('[data-decoration-card]');

        expect(cards.map((card) => card.attributes('data-decoration-card'))).toEqual([
            'roses', 'plant', 'vase', 'arbol_pequeno', 'bonsai',
            'tulipanes', 'girasol', 'lavanda', 'hortensias', 'margaritas',
            'orquidea', 'cactus', 'suculentas', 'helecho', 'terrario',
            'ramo_de_flores_secas', 'planta_colgante',
        ]);
        expect(wrapper.find('[data-category-filter="plants"]').attributes('aria-pressed')).toBe('true');

        await wrapper.find('[data-category-filter="light"]').trigger('click');

        const lightCards = wrapper.findAll('[data-decoration-card]');

        expect(lightCards).toHaveLength(12);
        expect(lightCards.map((card) => card.attributes('data-decoration-card'))).toEqual([
            'candle', 'lamp', 'lantern',
            'vela_clasica', 'vela_romantica', 'vela_floral',
            'vela_dentro_de_un_frasco', 'candelabro_antiguo',
            'lampara_de_escritorio', 'lampara_vintage',
            'lampara_de_cristal', 'lampara_lunar',
        ]);

        await wrapper.find('[data-category-filter="table"]').trigger('click');

        const tableCards = wrapper.findAll('[data-decoration-card]');

        expect(tableCards).toHaveLength(16);
        expect(tableCards.map((card) => card.attributes('data-decoration-card'))).toEqual([
            'cup', 'tea_set', 'music_box', 'bandeja_de_desayuno',
            'taza_de_ceramica_floral', 'taza_de_cafe', 'taza_de_chocolate_caliente',
            'tetera_antigua', 'cafetera', 'frasco_de_galletas', 'plato_con_pastel',
            'clock', 'cofre_de_madera', 'cesta_de_mimbre', 'cojin_decorativo',
            'pequena_manta',
        ]);

        await wrapper.find('[data-category-filter="all"]').trigger('click');

        expect(wrapper.findAll('[data-decoration-card]')).toHaveLength(86);
    });

    it('filtra la sección de magia y fantasía', async () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        await wrapper.find('[data-category-filter="magic"]').trigger('click');

        const cards = wrapper.findAll('[data-decoration-card]');
        const kinds = cards.map((card) => card.attributes('data-decoration-card'));

        expect(cards).toHaveLength(16);
        expect(kinds).toContain('crystal_ball');
        expect(kinds).toContain('estrella_dorada');
        expect(kinds).toContain('key');
        expect(kinds).toContain('cristal_de_amatista');
        expect(kinds).toContain('espada');
    });

    it('muestra el catálogo y añade con el color por defecto', async () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        expect(wrapper.find('[data-decoration-card="cup"]').exists()).toBe(true);

        await wrapper.find('[data-decoration-add="cup"]').trigger('click');

        expect(mocks.post).toHaveBeenCalledWith(
            '/decorations',
            { kind: 'cup', color: 'cream' },
            expect.objectContaining({ preserveScroll: true })
        );
    });

    it('conserva accesorios y compañeros literarios visibles', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        for (const kind of [
            'vase', 'lantern', 'clock', 'brujula', 'key',
            'globe', 'typewriter', 'owl', 'bandeja_de_desayuno',
            'arbol_pequeno', 'bonsai', 'crystal_ball', 'estrella_dorada',
            'cristal_de_amatista', 'espada',
            'gato_negro', 'gato_blanco', 'conejo', 'zorro', 'erizo',
            'dragon_verde', 'dragon_violeta', 'dragon_negro', 'pajaro_sobre_rama',
            'pluma', 'pergamino', 'diario_antiguo', 'cuaderno_floral',
            'gafas_de_lectura', 'pila_de_libros_especiales', 'open_book',
            'carta_con_sello', 'caja_de_correspondencia',
            'taza_de_ceramica_floral', 'taza_de_cafe', 'taza_de_chocolate_caliente',
            'tetera_antigua', 'cafetera', 'frasco_de_galletas', 'plato_con_pastel',
            'cofre_de_madera', 'cesta_de_mimbre', 'cojin_decorativo', 'pequena_manta',
            'tulipanes', 'girasol', 'lavanda', 'hortensias', 'margaritas',
            'orquidea', 'cactus', 'suculentas', 'helecho', 'terrario',
            'ramo_de_flores_secas', 'planta_colgante',
            'vela_clasica', 'vela_romantica', 'vela_floral',
            'vela_dentro_de_un_frasco', 'candelabro_antiguo',
            'lampara_de_escritorio', 'lampara_vintage',
            'lampara_de_cristal', 'lampara_lunar',
        ]) {
            expect(wrapper.find(`[data-decoration-card="${kind}"]`).exists()).toBe(true);
        }

        for (const kind of [
            'photo_frame', 'skull', 'cage', 'astrolabe', 'magnifying_glass',
        ]) {
            expect(wrapper.find(`[data-decoration-card="${kind}"]`).exists()).toBe(false);
        }
    });

    it('filtra accesorios literarios y compañeros literarios', async () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        await wrapper.find('[data-category-filter="curios"]').trigger('click');

        let cards = wrapper.findAll('[data-decoration-card]').map((card) => card.attributes('data-decoration-card'));

        expect(cards).toEqual([
            'hourglass', 'quill', 'brujula', 'globe', 'typewriter',
            'pluma', 'pergamino', 'diario_antiguo', 'cuaderno_floral',
            'gafas_de_lectura', 'pila_de_libros_especiales', 'open_book',
            'carta_con_sello', 'caja_de_correspondencia',
        ]);
        expect(cards).not.toContain('crystal_ball');
        expect(cards).not.toContain('key');
        expect(cards).not.toContain('skull');
        expect(cards).not.toContain('cage');
        expect(cards).not.toContain('astrolabe');
        expect(cards).not.toContain('magnifying_glass');

        await wrapper.find('[data-category-filter="keepsakes"]').trigger('click');

        cards = wrapper.findAll('[data-decoration-card]').map((card) => card.attributes('data-decoration-card'));

        expect(cards).toEqual([
            'cat', 'gato_negro', 'gato_blanco', 'conejo', 'zorro', 'erizo',
            'dragon_verde', 'dragon_violeta', 'dragon_negro', 'pajaro_sobre_rama', 'owl',
        ]);
    });

    it('muestra solo la temporada activa al master y no enseña la vista previa', () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [],
                activeSeasonKeys: ['christmas'],
                seasonalKinds: ['vela_romantica', 'arbol_de_navidad'],
            },
        });

        const seasons = wrapper.findAll('[data-decoration-season]');

        expect(seasons).toHaveLength(1);
        expect(seasons[0].attributes('data-decoration-season')).toBe('christmas');
        expect(wrapper.find('[data-decoration-season="christmas"] [data-decoration-card="arbol_de_navidad"]').exists()).toBe(true);
        expect(wrapper.find('[data-decoration-season="new_year"]').exists()).toBe(false);
        expect(wrapper.text()).not.toContain('VISTA PREVIA');
        expect(wrapper.text()).not.toContain('Estás viendo todas las colecciones');
        expect(wrapper.find('[data-category-filter="season:christmas"]').exists()).toBe(true);
        expect(wrapper.find('[data-category-filter="season:new_year"]').exists()).toBe(false);
        expect(wrapper.find('[data-decoration-card="vela_romantica"]').exists()).toBe(false);
    });

    it('muestra las temporadas activas recibidas del servidor para una cuenta normal', () => {
        const wrapper = mount(DecorationCatalog, {
            props: { decorations: [], activeSeasonKeys: ['christmas'], seasonalKinds: ['arbol_de_navidad'] },
        });

        expect(wrapper.findAll('[data-decoration-season]')).toHaveLength(1);
        expect(wrapper.find('[data-decoration-season="christmas"]').exists()).toBe(true);
    });

    it('no duplica ni ofrece objetos estacionales fuera de temporada en categorías permanentes', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [],
                activeSeasonKeys: ['christmas'],
                seasonalKinds: ['vela_romantica', 'arbol_de_navidad'],
            },
        });

        expect(wrapper.find('[data-decoration-card="vela_romantica"]').exists()).toBe(false);
        expect(wrapper.findAll('[data-decoration-card="arbol_de_navidad"]')).toHaveLength(1);

        await wrapper.find('[data-category-filter="season:christmas"]').trigger('click');

        expect(wrapper.findAll('[data-decoration-card="arbol_de_navidad"]')).toHaveLength(1);
        expect(wrapper.find('[data-decoration-card="vela_romantica"]').exists()).toBe(false);
        expect(wrapper.find('[data-decoration-season="new_year"]').exists()).toBe(false);
    });

    it('mantiene accesibles las decoraciones estacionales ya colocadas fuera de temporada', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [{ id: 24, kind: 'arbol_de_navidad', color: 'cream', shelf_id: 2, band: 0 }],
                activeSeasonKeys: [],
                seasonalKinds: ['arbol_de_navidad'],
                inactiveSeasonalKinds: ['arbol_de_navidad'],
            },
        });

        expect(wrapper.find('[data-decoration-season="christmas"]').exists()).toBe(false);
        expect(wrapper.find('[data-category-filter="mine"]').exists()).toBe(true);
        await wrapper.find('[data-category-filter="mine"]').trigger('click');
        expect(wrapper.find('[data-decoration-card="arbol_de_navidad"]').exists()).toBe(true);
        expect(wrapper.find('[data-decoration-unplace="24"]').exists()).toBe(true);
    });

    it('actualiza las temporadas al llegar el límite enviado por el servidor', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [],
                activeSeasonKeys: ['christmas'],
                seasonalKinds: ['arbol_de_navidad'],
                secondsUntilSeasonChange: 60,
            },
        });

        await nextTick();
        await vi.advanceTimersByTimeAsync(60_500);

        expect(mocks.reload).toHaveBeenCalledWith({
            only: ['activeSeasonKeys', 'seasonalKinds', 'inactiveSeasonalKinds', 'secondsUntilSeasonChange'],
            preserveScroll: true,
            onFinish: expect.any(Function),
        });

        wrapper.unmount();
    });

    it('no muestra controles de color', () => {
        const wrapper = mount(DecorationCatalog, { props: { decorations: [] } });

        expect(wrapper.find('[data-color-toggle="cup"]').exists()).toBe(false);
        expect(wrapper.find('[data-color-palette="cup"]').exists()).toBe(false);
        expect(wrapper.find('[data-color="cup"][data-color-key="gold"]').exists()).toBe(false);
    });

    it('no muestra el listado de objetos colocados', () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [
                    { id: 5, kind: 'cup', color: 'rose', shelf_id: 1, shelf: { id: 1, name: 'En biblioteca' } },
                ],
            },
        });

        expect(wrapper.find('[data-decoration-row]').exists()).toBe(false);
        expect(wrapper.find('[data-decorations-clear]').exists()).toBe(false);
    });

    it('devuelve al inventario el último objeto colocado de ese tipo', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [
                    { id: 5, kind: 'cup', color: 'rose', shelf_id: 1, shelf: { id: 1, name: 'En biblioteca' } },
                    { id: 9, kind: 'cup', color: 'gold', shelf_id: 1, shelf: { id: 1, name: 'En biblioteca' } },
                ],
            },
        });

        expect(wrapper.find('[data-decoration-add="cup"]').exists()).toBe(false);
        expect(wrapper.find('[data-decoration-unplace="9"]').text()).toBe('Retirar del mueble');
        expect(wrapper.find('[data-decoration-add="roses"]').exists()).toBe(true);

        await wrapper.find('[data-decoration-unplace="9"]').trigger('click');

        expect(mocks.patch).toHaveBeenCalledWith(
            '/decorations/9/unplace',
            {},
            { preserveScroll: true }
        );
    });

    it('coloca una pieza estacional disponible del inventario', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [{ id: 24, kind: 'arbol_de_navidad', color: 'rose', shelf_id: null }],
                activeSeasonKeys: [],
                seasonalKinds: ['arbol_de_navidad'],
                inactiveSeasonalKinds: ['arbol_de_navidad'],
            },
        });

        await wrapper.find('[data-category-filter="mine"]').trigger('click');
        await wrapper.find('[data-decoration-place="arbol_de_navidad"]').trigger('click');

        expect(mocks.post).toHaveBeenCalledWith(
            '/decorations',
            { kind: 'arbol_de_navidad', color: 'cream' },
            expect.objectContaining({ preserveScroll: true })
        );
    });

    it('devuelve al inventario una pieza colocada', async () => {
        const wrapper = mount(DecorationCatalog, {
            props: {
                decorations: [{ id: 25, kind: 'lamp', color: 'cream', shelf_id: 2 }],
            },
        });

        await wrapper.find('[data-category-filter="mine"]').trigger('click');
        await wrapper.find('[data-decoration-unplace="25"]').trigger('click');

        expect(mocks.patch).toHaveBeenCalledWith(
            '/decorations/25/unplace',
            {},
            expect.objectContaining({ preserveScroll: true })
        );
    });

    it('pide confirmación antes de borrar permanentemente', async () => {
        const confirm = vi.fn(() => false);
        vi.stubGlobal('confirm', confirm);
        const wrapper = mount(DecorationCatalog, {
            props: { decorations: [{ id: 24, kind: 'lamp', color: 'cream', shelf_id: null }] },
        });

        await wrapper.find('[data-category-filter="mine"]').trigger('click');
        await wrapper.find('[data-decoration-permanent-delete="24"]').trigger('click');

        expect(confirm).toHaveBeenCalledWith(expect.any(String));
        expect(mocks.delete).not.toHaveBeenCalled();
        vi.unstubAllGlobals();
    });

    it('borra permanentemente solo después de confirmar', async () => {
        vi.stubGlobal('confirm', vi.fn(() => true));
        const wrapper = mount(DecorationCatalog, {
            props: { decorations: [{ id: 24, kind: 'lamp', color: 'cream', shelf_id: null }] },
        });

        await wrapper.find('[data-category-filter="mine"]').trigger('click');
        await wrapper.find('[data-decoration-permanent-delete="24"]').trigger('click');

        expect(mocks.delete).toHaveBeenCalledWith('/decorations/24', expect.any(Object));
        vi.unstubAllGlobals();
    });
});
