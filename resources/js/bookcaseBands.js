import { buildMixedItems } from './shelfSequence';

export const BOOKS_PER_BAND = 5;

function orderBooks(books = []) {
    return [...books].sort(
        (a, b) =>
            (a.band ?? 0) - (b.band ?? 0) ||
            (a.band_position ?? 0) - (b.band_position ?? 0) ||
            a.id - b.id
    );
}

export function buildBands(books = [], decorations = []) {
    const groups = new Map();

    for (const book of books) {
        const band = book.band ?? 0;

        if (!groups.has(band)) {
            groups.set(band, { id: band, books: [], decorations: [] });
        }

        groups.get(band).books.push(book);
    }

    for (const decoration of decorations) {
        const anchorIsVisible = decoration.after_book_id != null &&
            [...groups.values()].some((band) => band.books.some((book) => book.id === decoration.after_book_id));

        if (!anchorIsVisible && Number.isFinite(decoration.band) && !groups.has(decoration.band)) {
            groups.set(decoration.band, { id: decoration.band, books: [], decorations: [] });
        }
    }

    if (groups.size === 0) {
        groups.set(0, { id: 0, books: [], decorations: [] });
    }

    const bands = [...groups.values()].sort((a, b) => a.id - b.id);

    bands.forEach((band) => {
        band.books.sort(
            (a, b) => (a.band_position ?? 0) - (b.band_position ?? 0) || a.id - b.id
        );
    });

    const bandOfBook = new Map();

    bands.forEach((band) => {
        band.books.forEach((book) => bandOfBook.set(book.id, band));
    });

    const bandFor = (decoration) => {
        if (decoration.after_book_id && bandOfBook.has(decoration.after_book_id)) {
            return bandOfBook.get(decoration.after_book_id).id;
        }

        if (Number.isFinite(decoration.band)) {
            return decoration.band;
        }

        return bands[0].id;
    };

    const ordered = [...decorations].sort((a, b) => {
        const bandA = bandFor(a);
        const bandB = bandFor(b);

        return bandA - bandB || (a.sort ?? 0) - (b.sort ?? 0) || a.id - b.id;
    });

    for (const decoration of ordered) {
        const target = bands.find((band) => band.id === bandFor(decoration)) ?? bands[0];

        target.decorations.push(decoration);
    }

    bands.forEach((band) => {
        band.items = buildMixedItems(band.books, band.decorations);
    });

    return bands;
}

export function insertBookInBand(books, book, band, index) {
    const next = books.map((item) => ({ ...item }));
    const moved = next.find((item) => item.id === book.id);

    if (!moved) {
        return books;
    }

    moved.band = band;

    const groups = new Map();

    for (const item of next) {
        const itemBand = item.band ?? 0;

        if (!groups.has(itemBand)) {
            groups.set(itemBand, []);
        }

        groups.get(itemBand).push(item);
    }

    for (const group of groups.values()) {
        group.sort(
            (a, b) => (a.band_position ?? 0) - (b.band_position ?? 0) || a.id - b.id
        );
    }

    for (const [itemBand, group] of groups) {
        const position = group.findIndex((item) => item.id === moved.id);

        if (position !== -1) {
            group.splice(position, 1);
        }

        if (group.length === 0) {
            groups.delete(itemBand);
        }
    }

    const target = groups.get(band) ?? [];
    const position = Math.max(
        0,
        Math.min(index, target.length, BOOKS_PER_BAND - 1)
    );

    target.splice(position, 0, moved);
    groups.set(band, target);

    let maxBand = Math.max(band, ...groups.keys());

    for (let current = band; current <= maxBand; current += 1) {
        const group = groups.get(current);

        if (!group) {
            continue;
        }

        while (group.length > BOOKS_PER_BAND) {
            const overflow = group.pop();
            const nextBand = current + 1;

            if (!groups.has(nextBand)) {
                groups.set(nextBand, []);
            }

            groups.get(nextBand).unshift(overflow);
            overflow.band = nextBand;
            maxBand = Math.max(maxBand, nextBand);
        }
    }

    const result = [];

    [...groups.entries()]
        .sort((a, b) => a[0] - b[0])
        .forEach(([groupBand, group]) => {
            group.forEach((item, itemPosition) => {
                item.band = groupBand;
                item.band_position = itemPosition;
                result.push(item);
            });
        });

    return result;
}

function targetAfter(anchor, allBooks) {
    const band = anchor.band ?? 0;
    const position = anchor.band_position ?? 0;
    const size = allBooks.filter((book) => (book.band ?? 0) === band).length;

    if (position + 1 < size) {
        return { band, position: position + 1 };
    }

    if (size < BOOKS_PER_BAND) {
        return { band, position: size };
    }

    return { band: band + 1, position: 0 };
}

export function visualDropTarget(band, insertion, allBooks = [], draggedBookId = null) {
    const books = (band?.books ?? []).filter((book) => book.id !== draggedBookId);
    let anchor = null;

    if (insertion?.bookId != null) {
        anchor = books.find((book) => book.id === insertion.bookId) ?? null;
    }

    if (!anchor && books.length > 0) {
        anchor = insertion?.position === 'before' ? books[0] : books[books.length - 1];
    }

    if (!anchor) {
        const remaining = orderBooks(allBooks).filter((book) => book.id !== draggedBookId);

        if (remaining.length === 0) {
            return { band: 0, position: 0 };
        }

        anchor = insertion?.position === 'before'
            ? remaining[0]
            : remaining[remaining.length - 1];
    }

    if (insertion?.position === 'before') {
        return { band: anchor.band ?? 0, position: anchor.band_position ?? 0 };
    }

    return targetAfter(anchor, allBooks);
}
