import { onBeforeUnmount, ref } from 'vue';

const LONG_PRESS_MS = 320;
const TOUCH_TOLERANCE = 8;
const MOUSE_TOLERANCE = 6;
const EDGE_SCROLL = 90;
const MAX_SCROLL = 18;
const CLICK_SUPPRESSION_MS = 450;

export function useLibraryDrag(getShelves, onDrop, options = {}) {
    const allowBooks = options.books !== false;
    const allowDecorations = options.decorations !== false;
    const virtualTargets = options.virtual === true;
    const draggedItem = ref(null);
    const dragSize = ref({ width: 0, height: 0 });
    const dragMode = ref('covers');
    const pointer = ref({ x: 0, y: 0 });
    const isDragging = ref(false);
    const dropTargetId = ref(null);
    const insertion = ref(null);
    const suppressClick = ref(false);

    let candidate = null;
    let sourceShelf = null;
    let lastPoint = { x: 0, y: 0 };
    let scrollFrame = null;
    let suppressTimer = null;

    function locateItem(type, id) {
        for (const shelf of getShelves()) {
            if (type === 'book') {
                const book = (shelf.books ?? []).find((item) => item.id === id);

                if (book) {
                    return { type: 'book', item: book, shelf };
                }
            } else {
                const decoration = (shelf.decorations ?? []).find((item) => item.id === id);

                if (decoration) {
                    return { type: 'decoration', item: decoration, shelf };
                }
            }
        }

        return null;
    }

    function canDrag() {
        return typeof options.enabled === 'function' ? options.enabled() : options.enabled !== false;
    }

    function mixedKey(type, id) {
        return `${type === 'book' ? 'b' : 'd'}${id}`;
    }

    function dragElementFrom(event) {
        return event.target.closest?.('[data-book-id], [data-decoration-id]');
    }

    function captureItemRects() {
        return [...document.querySelectorAll('[data-shelf-id]')].flatMap((shelf) =>
            [...shelf.querySelectorAll('[data-item-key]')].map((element) => {
                const rect = element.getBoundingClientRect();

                return {
                    shelfId: Number(shelf.dataset.shelfId),
                    key: element.dataset.itemKey,
                    left: rect.left,
                    width: rect.width,
                };
            })
        );
    }

    function identifyDragElement(element) {
        if (element.dataset.bookId) {
            return { type: 'book', id: Number(element.dataset.bookId) };
        }

        return { type: 'decoration', id: Number(element.dataset.decorationId) };
    }

    function shelfIdAt(x, y) {
        const shelf = document.elementFromPoint(x, y)?.closest('[data-shelf-id]');

        return shelf ? Number(shelf.dataset.shelfId) : null;
    }

    function onPointerDown(event) {
        if (!canDrag() || event.pointerType === 'touch' || event.button !== 0 || candidate || isDragging.value) {
            return;
        }

        const element = dragElementFrom(event);
        if (!element) {
            return;
        }

        const { type, id } = identifyDragElement(element);

        if ((!allowBooks && type === 'book') || (!allowDecorations && type === 'decoration')) {
            return;
        }

        const found = locateItem(type, id);
        if (!found) {
            return;
        }

        candidate = {
            type,
            item: found.item,
            shelf: found.shelf,
            element,
            itemRects: captureItemRects(),
            startX: event.clientX,
            startY: event.clientY,
            pointerId: event.pointerId,
            touch: false,
            activated: false,
            timer: null,
        };
        lastPoint = { x: event.clientX, y: event.clientY };
        element.setPointerCapture?.(event.pointerId);

        window.addEventListener('pointermove', onPointerMove);
        window.addEventListener('pointerup', onPointerUp);
        window.addEventListener('pointercancel', onPointerCancel);
    }

    function onPointerMove(event) {
        if (!candidate || candidate.touch || candidate.pointerId !== event.pointerId) {
            return;
        }

        if (!candidate.activated) {
            const distance = Math.hypot(event.clientX - candidate.startX, event.clientY - candidate.startY);

            if (distance < MOUSE_TOLERANCE) {
                return;
            }

            activate(event.clientX, event.clientY);
        }

        updatePointer(event.clientX, event.clientY);
    }

    function onPointerUp(event) {
        if (!candidate || candidate.touch || candidate.pointerId !== event.pointerId) {
            return;
        }

        if (candidate.activated) {
            finishDrag(event.clientX, event.clientY);
        } else {
            cleanup();
        }
    }

    function onPointerCancel() {
        if (candidate && !candidate.touch) {
            cleanup();
        }
    }

    function onTouchStart(event) {
        if (!canDrag() || event.touches.length !== 1 || candidate || isDragging.value) {
            return;
        }

        const element = dragElementFrom(event);
        if (!element) {
            return;
        }

        const { type, id } = identifyDragElement(element);

        if ((!allowBooks && type === 'book') || (!allowDecorations && type === 'decoration')) {
            return;
        }

        const found = locateItem(type, id);
        if (!found) {
            return;
        }

        const touch = event.touches[0];
        lastPoint = { x: touch.clientX, y: touch.clientY };
        candidate = {
            type,
            item: found.item,
            shelf: found.shelf,
            element,
            itemRects: captureItemRects(),
            startX: touch.clientX,
            startY: touch.clientY,
            pointerId: null,
            touch: true,
            activated: false,
            timer: window.setTimeout(() => activate(lastPoint.x, lastPoint.y), LONG_PRESS_MS),
        };

        window.addEventListener('touchmove', onTouchMove, { passive: false });
        window.addEventListener('touchend', onTouchEnd);
        window.addEventListener('touchcancel', onTouchCancel);
    }

    function onTouchMove(event) {
        if (!candidate || !candidate.touch) {
            return;
        }

        const touch = event.touches[0];

        if (!candidate.activated) {
            const distance = Math.hypot(touch.clientX - candidate.startX, touch.clientY - candidate.startY);

            if (distance > TOUCH_TOLERANCE) {
                cleanup();
            }

            return;
        }

        event.preventDefault();
        updatePointer(touch.clientX, touch.clientY);
    }

    function onTouchEnd(event) {
        if (!candidate || !candidate.touch) {
            return;
        }

        const touch = event.changedTouches[0];

        if (candidate.activated) {
            finishDrag(touch.clientX, touch.clientY);
        } else {
            cleanup();
        }
    }

    function onTouchCancel() {
        if (candidate && candidate.touch) {
            cleanup();
        }
    }

    function onContextMenu(event) {
        if (candidate || isDragging.value) {
            event.preventDefault();
        }
    }

    function activate(x, y) {
        if (!candidate || candidate.activated) {
            return;
        }

        candidate.activated = true;
        sourceShelf = candidate.shelf;
        draggedItem.value = { type: candidate.type, item: candidate.item };
        const rect = candidate.element?.getBoundingClientRect?.();
        dragSize.value = {
            width: rect?.width ?? 0,
            height: rect?.height ?? 0,
        };
        dragMode.value = candidate.type === 'book' && candidate.item.view_mode === 'spines'
            ? 'spines'
            : 'covers';
        isDragging.value = true;
        suppressClick.value = true;
        window.clearTimeout(suppressTimer);
        document.body.classList.add('book-dragging');
        window.addEventListener('keydown', onKeyDown);

        updatePointer(x, y);
        scrollFrame = window.requestAnimationFrame(autoScroll);

        if (candidate.touch) {
            navigator.vibrate?.(10);
        }
    }

    function updatePointer(x, y) {
        lastPoint = { x, y };
        pointer.value = { x, y };

        const target = shelfIdAt(x, y);

        if (target === null || !sourceShelf) {
            dropTargetId.value = null;
            insertion.value = null;

            return;
        }

        dropTargetId.value = target === sourceShelf.id ? null : target;

        const shelf = getShelves().find((item) => item.id === target);
        const items = shelf?.items ?? [];
        const movingKey = draggedItem.value
            ? mixedKey(draggedItem.value.type, draggedItem.value.item.id)
            : null;
        const targetRects = (candidate?.itemRects ?? [])
            .filter((rect) => rect.shelfId === target && rect.key !== movingKey)
            .sort((a, b) => a.left - b.left);
        let hit = null;
        let place = 'after';

        if (targetRects.length > 0) {
            const nextRect = targetRects.find((rect) => x < rect.left + rect.width / 2);

            if (nextRect) {
                hit = items.find((item) => item.key === nextRect.key) ?? null;
                place = 'before';
            } else {
                const lastRect = targetRects[targetRects.length - 1];
                hit = items.find((item) => item.key === lastRect.key) ?? null;
                place = 'after';
            }
        } else if (items.length > 0) {
            const element = document.elementFromPoint(x, y)?.closest?.('[data-item-key]');
            hit = element ? items.find((item) => item.key === element.dataset.itemKey) ?? null : null;
        }

        if (!hit) {
            if (items.length === 0) {
                insertion.value = { shelfId: target, targetKey: null, position: 'after', anchor: { afterBookId: null, sort: 0 } };

                return;
            }

            const nextItem = items.find((item) => {
                const itemElement = document.querySelector(`[data-item-key="${item.key}"]`);
                const rect = itemElement?.getBoundingClientRect();

                return rect && x < rect.left + rect.width / 2;
            });

            if (nextItem) {
                hit = nextItem;
                place = 'before';
            } else {
                hit = items[items.length - 1];
                place = 'after';
            }
        }

        insertion.value = {
            shelfId: target,
            targetKey: hit.key,
            bookId: hit.type === 'book' ? hit.id : null,
            decorationId: hit.type === 'decoration' ? hit.id : null,
            position: place,
        };
    }

    function autoScroll() {
        if (!isDragging.value) {
            return;
        }

        const height = window.innerHeight;
        let delta = 0;

        if (lastPoint.y < EDGE_SCROLL) {
            delta = -Math.min(MAX_SCROLL, Math.ceil((EDGE_SCROLL - lastPoint.y) / 4));
        } else if (lastPoint.y > height - EDGE_SCROLL) {
            delta = Math.min(MAX_SCROLL, Math.ceil((lastPoint.y - (height - EDGE_SCROLL)) / 4));
        }

        if (delta !== 0) {
            window.scrollBy(0, delta);
            updatePointer(lastPoint.x, lastPoint.y);
        }

        scrollFrame = window.requestAnimationFrame(autoScroll);
    }

    function finishDrag(x, y) {
        const targetId = shelfIdAt(x, y);
        const current = draggedItem.value;
        const currentInsertion = insertion.value;
        const fromShelfId = sourceShelf?.id ?? null;

        cleanup();

        if (!current || targetId === null) {
            return;
        }

        if (current.type === 'decoration' || virtualTargets) {
            onDrop(current, targetId, currentInsertion);

            return;
        }

        const shouldMove = fromShelfId !== null && targetId !== fromShelfId;
        const shouldReorder =
            fromShelfId !== null && targetId === fromShelfId && Boolean(currentInsertion);

        if (shouldMove) {
            onDrop(current, targetId);
        } else if (shouldReorder) {
            onDrop(current, targetId, currentInsertion);
        }
    }

    function onKeyDown(event) {
        if (event.key === 'Escape' && candidate?.activated) {
            cleanup();
        }
    }

    function cleanup() {
        if (candidate?.timer) {
            window.clearTimeout(candidate.timer);
        }

        if (candidate?.activated) {
            suppressClick.value = true;
            window.clearTimeout(suppressTimer);
            suppressTimer = window.setTimeout(() => {
                suppressClick.value = false;
            }, CLICK_SUPPRESSION_MS);
        }

        candidate = null;
        sourceShelf = null;
        draggedItem.value = null;
        dragSize.value = { width: 0, height: 0 };
        isDragging.value = false;
        dropTargetId.value = null;
        insertion.value = null;
        document.body.classList.remove('book-dragging');

        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('pointerup', onPointerUp);
        window.removeEventListener('pointercancel', onPointerCancel);
        window.removeEventListener('touchmove', onTouchMove);
        window.removeEventListener('touchend', onTouchEnd);
        window.removeEventListener('touchcancel', onTouchCancel);
        window.removeEventListener('keydown', onKeyDown);

        if (scrollFrame) {
            window.cancelAnimationFrame(scrollFrame);
        }

        scrollFrame = null;
    }

    function onClickCapture(event) {
        if (!suppressClick.value) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        suppressClick.value = false;
    }

    onBeforeUnmount(() => {
        cleanup();
        window.clearTimeout(suppressTimer);
    });

    return {
        draggedItem,
        dragSize,
        dragMode,
        pointer,
        isDragging,
        dropTargetId,
        insertion,
        onPointerDown,
        onTouchStart,
        onContextMenu,
        onClickCapture,
    };
}
