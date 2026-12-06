import { mergeShelfItems } from './shelfItems';

function keyFor(item) {
    return `${item.type === 'book' ? 'b' : 'd'}${item.id}`;
}

export function sequenceKey(item) {
    return keyFor(item);
}

export function sequenceKeys(items = []) {
    return items.map(keyFor);
}

export function fitBandsToWidth(bands = [], availableWidth = 0, bookWidth = () => 0, decorationWidth = () => 0, gap = 12) {
    if (availableWidth <= 0) {
        return bands;
    }

    const queue = bands
        .map((band) => ({ ...band, items: [...(band.items ?? [])] }))
        .sort((a, b) => a.id - b.id);
    let nextBandId = Math.max(-1, ...queue.map((band) => band.id)) + 1;

    for (let bandIndex = 0; bandIndex < queue.length; bandIndex += 1) {
        const band = queue[bandIndex];
        const sourceItems = [...band.items];
        const fitted = [];
        let usedWidth = 0;

        for (let itemIndex = 0; itemIndex < sourceItems.length; itemIndex += 1) {
            const item = sourceItems[itemIndex];
            const width = Math.max(0, Number(item.type === 'book'
                ? bookWidth(item.book)
                : decorationWidth(item.decoration)) || 0);
            const requiredWidth = fitted.length === 0 ? width : usedWidth + gap + width;

            if (fitted.length > 0 && requiredWidth > availableWidth) {
                const overflow = sourceItems.slice(itemIndex);
                const nextBand = queue[bandIndex + 1];

                if (nextBand) {
                    nextBand.items = overflow.concat(nextBand.items);
                } else {
                    queue.splice(bandIndex + 1, 0, {
                        id: nextBandId++,
                        items: overflow,
                        books: [],
                        decorations: [],
                    });
                }

                break;
            }

            fitted.push(item);
            usedWidth = requiredWidth;
        }

        band.items = fitted;
    }

    const populated = queue.filter((band) => band.items.length > 0);

    if (populated.length === 0) {
        const empty = queue[0] ?? { id: 0, books: [], decorations: [], items: [] };

        return [{ ...empty, books: [], decorations: [], items: [] }];
    }

    return populated.map((band) => {
            const items = band.items.map((item, position) => ({ ...item, position }));

            return {
                ...band,
                items,
                books: items.filter((item) => item.type === 'book').map((item) => item.book),
                decorations: items.filter((item) => item.type === 'decoration').map((item) => item.decoration),
            };
        });
}

export function buildMixedItems(books = [], decorations = []) {
    return mergeShelfItems(books, decorations).map((item, position) => ({
        ...item,
        id: item.type === 'book' ? item.book.id : item.decoration.id,
        position,
    }));
}

export function reorderMixedItems(bands = [], movingKey, targetBandId, targetKey = null, place = 'after') {
    const next = bands.map((band) => ({ ...band, items: [...(band.items ?? [])] }));
    let movingItem = null;

    for (const band of next) {
        const index = band.items.findIndex((item) => item.key === movingKey);

        if (index !== -1) {
            [movingItem] = band.items.splice(index, 1);
            break;
        }
    }

    const targetBand = next.find((band) => band.id === targetBandId);

    if (!movingItem || !targetBand) {
        return bands;
    }

    const targetIndex = targetKey
        ? targetBand.items.findIndex((item) => item.key === targetKey)
        : -1;
    const insertionIndex = targetIndex === -1
        ? targetBand.items.length
        : targetIndex + (place === 'after' ? 1 : 0);

    targetBand.items.splice(insertionIndex, 0, movingItem);

    return next;
}

export function normalizeMixedBands(bands = []) {
    const books = [];
    const decorations = [];
    const payload = [];

    for (const band of bands) {
        const firstShelfId = band.items?.find((item) => item.type === 'book')?.book?.shelf_id
            ?? band.items?.find((item) => item.type === 'decoration')?.decoration?.shelf_id
            ?? null;
        let bookPosition = 0;
        let afterBookId = null;
        let decorationSort = 0;
        let shelfId = firstShelfId;

        (band.items ?? []).forEach((item, position) => {
            payload.push({ type: item.type, id: item.id, band: band.id, position });

            if (item.type === 'book') {
                const book = {
                    ...item.book,
                    band: band.id,
                    band_position: bookPosition,
                };

                bookPosition += 1;
                afterBookId = book.id;
                decorationSort = 0;
                shelfId = book.shelf_id ?? shelfId;
                books.push(book);

                return;
            }

            decorations.push({
                ...item.decoration,
                band: band.id,
                after_book_id: afterBookId,
                sort: decorationSort,
                shelf_id: shelfId ?? item.decoration.shelf_id,
            });
            decorationSort += 1;
        });
    }

    return { books, decorations, payload };
}
