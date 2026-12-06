import { describe, expect, it } from 'vitest';
import { buildBands } from './bookcaseBands';
import {
    normalizeMixedBands,
    fitBandsToWidth,
    reorderMixedItems,
    sequenceKeys,
} from './shelfSequence';

const book = (id, band = 0, position = 0) => ({
    id,
    band,
    band_position: position,
    shelf_id: 1,
    view_mode: 'covers',
});

const decoration = (id, afterBookId, sort = 0) => ({
    id,
    kind: 'brujula',
    color: 'cream',
    band: 0,
    x: 67,
    scale: 1,
    after_book_id: afterBookId,
    sort,
    shelf_id: 1,
});

describe('secuencia mixta de biblioteca', () => {
    it('usa claves distintas cuando un libro y una decoración comparten id numérico', () => {
        const bands = buildBands([book(15, 0, 0)], [decoration(15, 15, 0)]);

        expect(sequenceKeys(bands[0].items)).toEqual(['b15', 'd15']);
    });

    it('coloca una decoración nueva justo después del último libro', () => {
        const bands = buildBands(
            [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2), book(4, 0, 3)],
            [decoration(15, 4, 0)]
        );

        expect(sequenceKeys(bands[0].items)).toEqual(['b1', 'b2', 'b3', 'b4', 'd15']);
        expect(bands[0].items[4]).toMatchObject({ type: 'decoration', id: 15, key: 'd15', position: 4 });
    });

    it('permite insertar la decoración entre el primer y el segundo libro', () => {
        const bands = buildBands(
            [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2), book(4, 0, 3)],
            [decoration(15, 1, 0)]
        );

        expect(sequenceKeys(bands[0].items)).toEqual(['b1', 'd15', 'b2', 'b3', 'b4']);
    });

    it('permite colocar la decoración antes del primer libro', () => {
        const bands = buildBands(
            [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2), book(4, 0, 3)],
            [decoration(15, null, 0)]
        );

        expect(sequenceKeys(bands[0].items)).toEqual(['d15', 'b1', 'b2', 'b3', 'b4']);
    });

    it('respeta el orden de varias decoraciones en el mismo hueco', () => {
        const bands = buildBands(
            [book(1, 0, 0), book(2, 0, 1)],
            [decoration(10, 1, 1), decoration(11, 1, 0), decoration(12, null, 0)]
        );

        expect(sequenceKeys(bands[0].items)).toEqual(['d12', 'b1', 'd11', 'd10', 'b2']);
    });

    it('no crea una repisa nueva solo por añadir decoraciones', () => {
        const bands = buildBands(
            [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2)],
            [decoration(10, 3, 0), decoration(11, 3, 1)]
        );

        expect(bands).toHaveLength(1);
        expect(bands[0].items).toHaveLength(5);
    });
});

describe('reorderMixedItems', () => {
    it('mueve una decoración y produce una secuencia persistible', () => {
        const books = [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2)];
        const decorations = [decoration(15, 3, 0)];
        const bands = buildBands(books, decorations);
        const reordered = reorderMixedItems(bands, 'd15', 0, 'b2', 'before');

        expect(sequenceKeys(reordered[0].items)).toEqual(['b1', 'd15', 'b2', 'b3']);

        const normalized = normalizeMixedBands(reordered);

        expect(normalized.decorations[0]).toMatchObject({ after_book_id: 1, sort: 0, band: 0, shelf_id: 1 });
        expect(normalized.books.map((item) => [item.id, item.band, item.band_position])).toEqual([
            [1, 0, 0],
            [2, 0, 1],
            [3, 0, 2],
        ]);
        expect(normalized.payload).toEqual([
            { type: 'book', id: 1, band: 0, position: 0 },
            { type: 'decoration', id: 15, band: 0, position: 1 },
            { type: 'book', id: 2, band: 0, position: 2 },
            { type: 'book', id: 3, band: 0, position: 3 },
        ]);
    });

    it('reordena un libro sobre la decoración y actualiza su ancla', () => {
        const books = [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2)];
        const decorations = [decoration(15, 1, 0)];
        const reordered = reorderMixedItems(buildBands(books, decorations), 'b2', 0, 'd15', 'before');

        expect(sequenceKeys(reordered[0].items)).toEqual(['b1', 'b2', 'd15', 'b3']);
        expect(normalizeMixedBands(reordered).decorations[0].after_book_id).toBe(2);
    });

    it('conserva la posición de otras decoraciones al reordenar una segunda', () => {
        const books = [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2), book(4, 0, 3)];
        const decorations = [decoration(14, 2, 0), decoration(15, 4, 0)];
        const bands = buildBands(books, decorations);
        const reordered = reorderMixedItems(bands, 'd15', 0, 'b3', 'before');
        const normalized = normalizeMixedBands(reordered);

        expect(sequenceKeys(reordered[0].items)).toEqual(['b1', 'b2', 'd14', 'd15', 'b3', 'b4']);
        expect(normalized.decorations.map((item) => [item.id, item.after_book_id, item.sort])).toEqual([
            [14, 2, 0],
            [15, 2, 1],
        ]);
    });
});

describe('fitBandsToWidth', () => {
    it('mantiene una repisa vacía para una biblioteca sin elementos', () => {
        const packed = fitBandsToWidth(buildBands([], []), 300, () => 0, () => 0, 12);

        expect(packed).toHaveLength(1);
        expect(packed[0].id).toBe(0);
        expect(packed[0].items).toEqual([]);
    });

    it('respeta las dimensiones disponibles sin crear una banda innecesaria', () => {
        const books = [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2), book(4, 0, 3)];
        const bands = buildBands(books, [decoration(15, 4, 0)]);
        const packed = fitBandsToWidth(bands, 430, () => 80, () => 60, 10);

        expect(packed).toHaveLength(1);
        expect(sequenceKeys(packed[0].items)).toEqual(['b1', 'b2', 'b3', 'b4', 'd15']);
    });

    it('pasa los elementos que exceden el ancho a la siguiente banda conservando el orden', () => {
        const books = [book(1, 0, 0), book(2, 0, 1), book(3, 0, 2), book(4, 0, 3)];
        const bands = buildBands(books, [decoration(15, 4, 0)]);
        const packed = fitBandsToWidth(bands, 300, () => 100, () => 70, 10);

        expect(packed.map((band) => sequenceKeys(band.items))).toEqual([
            ['b1', 'b2'],
            ['b3', 'b4', 'd15'],
        ]);
    });
});
