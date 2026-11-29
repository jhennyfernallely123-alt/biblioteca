export const RATING_ACTIVE = {
    star: 'text-accent',
    chili: 'text-danger',
    heart: 'text-tertiary',
    drop: 'text-ink-muted',
    crystal: 'text-secondary',
};

export const RATING_INACTIVE = {
    star: 'text-accent/40',
    chili: 'text-danger/40',
    heart: 'text-tertiary/40',
    drop: 'text-ink-muted/40',
    crystal: 'text-secondary/40',
};

export function ratingShapes(kind) {
    switch (kind) {
        case 'star':
            return [{ d: 'M10 1.8l2.4 5 5.5.8-4 3.9.9 5.5L10 14.4 5.2 17l.9-5.5-4-3.9 5.5-.8z' }];
        case 'chili':
            return [
                { d: 'M13.1 3.3c1.5 0 2.6 1.2 2.6 2.8 0 1.3-.7 2.6-1.6 3.6-1.1 1.6-2.2 3.2-2.2 5.2 0 1.6 1 2.8 2.7 3.2-2.3.6-4.5-.9-4.5-3.8 0-2.4 1.4-4.4 2.5-6 .5-.7.8-1.3.8-1.9 0-.6-.4-1-1-1-.7 0-1.2.6-1.6 1.2-.3.4-.8.5-1.1.2-.3-.3-.3-.7-.1-1.1.8-1.4 2-2.4 3.5-2.4z' },
                { d: 'M13.1 3.3c.2-1 1-1.9 2.1-2', stroke: true },
            ];
        case 'heart':
            return [{ d: 'M10 17.5 2.7 10.2a4.6 4.6 0 1 1 6.5-6.5l.8.8.8-.8a4.6 4.6 0 1 1 6.5 6.5z' }];
        case 'drop':
            return [{ d: 'M10 2c3 4 5 6.5 5 9.5a5 5 0 0 1-10 0C5 8.5 7 6 10 2z' }];
        default:
            return [
                { circle: { cx: 10, cy: 8, r: 5.5 } },
                { d: 'M5 14h10l-1.5 3h-7z' },
            ];
    }
}

export function ratingFill(value, position) {
    return Math.min(1, Math.max(0, value - (position - 1)));
}

export function ratingClip(amount) {
    return amount < 1
        ? `clip-path: inset(0 ${Math.round((1 - amount) * 1000) / 10}% 0 0)`
        : '';
}
