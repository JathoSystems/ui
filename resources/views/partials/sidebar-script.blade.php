{{-- Inline, so the saved state is in place before the first paint. --}}
<script @if ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
(() => {
    const side = document.currentScript.closest('[data-ui-sidebar]');
    const find = (selector, root = side) => root.querySelector(selector);
    const all = (selector, root = side) => [...root.querySelectorAll(selector)];
    const app = side.closest('[data-ui-app]') ?? document;
    const nav = find('[data-ui-sidebar-nav]');
    const pill = find('[data-ui-sidebar-pill]');
    const toggle = find('[data-ui-sidebar-toggle]');
    const search = find('[data-ui-sidebar-find]');
    const pinned = find('[data-ui-sidebar-pinned]');
    const pinnedItems = pinned && (find('[data-ui-nav-items]', pinned) ?? find('[data-ui-nav-group]', pinned));
    const resizer = find('[data-ui-sidebar-resize]');
    const phone = matchMedia('(width < 48rem)');
    const calm = matchMedia('(prefers-reduced-motion: reduce)');
    const [minWidth, maxWidth, defaultWidth] = [208, 380, 264];

    // Browsers can block storage.
    const read = (key, fallback, store = 'localStorage') => {
        try { return JSON.parse(window[store].getItem('ui-sidebar:' + key)) ?? fallback; } catch { return fallback; }
    };
    const write = (key, value, store = 'localStorage') => {
        try { window[store].setItem('ui-sidebar:' + key, JSON.stringify(value)); } catch {}
    };

    /* Collapse, peek and phone drawer */
    const collapsed = () => side.hasAttribute('data-collapsed') && ! phone.matches;
    const opener = () => app.querySelector('[data-ui-sidebar-open]');
    const syncToggle = () => {
        const open = phone.matches || ! side.hasAttribute('data-collapsed');
        toggle.setAttribute('aria-expanded', open);
        toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
    };
    const setCollapsed = (value) => {
        side.toggleAttribute('data-collapsed', value);
        side.removeAttribute('data-peek');
        write('collapsed', value);
        syncToggle();
        syncTrees();
    };
    const setDrawer = (open) => {
        side.toggleAttribute('data-open', open);
        const content = app.querySelector('[data-ui-app-content]');
        if (content) content.inert = open;
        opener()?.setAttribute('aria-expanded', open);
        open ? toggle.focus() : opener()?.focus();
    };
    let peekTimer = null;
    let waitForLeave = false;
    const peek = (open) => {
        clearTimeout(peekTimer);
        if (open === side.hasAttribute('data-peek') || (open && ! collapsed())) return;
        side.toggleAttribute('data-peek', open);
        if (! open) side.removeAttribute('data-peek-tree');
        syncTrees();
    };

    /* Highlight: one pill that follows the pointer and rests on the current page */
    const rowOf = (target) => target.closest?.('[data-ui-nav-row]') ?? target.closest?.('.ui-nav-link');
    const currentRow = () => {
        const link = find('.ui-nav-link[aria-current]', nav);
        return link && rowOf(link);
    };
    const glide = (row = find('[data-ui-nav-row]:hover', nav) ?? currentRow()) => {
        if (! row || ! row.offsetHeight || row.closest('.ui-fold')?.matches('[data-closed]')) return pill.style.opacity = 0;
        const top = row.getBoundingClientRect().top - nav.getBoundingClientRect().top + nav.scrollTop;
        Object.assign(pill.style, { transform: `translateY(${top}px)`, height: row.offsetHeight + 'px', opacity: 1 });
        pill.toggleAttribute('data-current', row === currentRow());
        if (row === currentRow()) write('pill', [top, row.offsetHeight], 'sessionStorage');
    };

    /* Faded edges while there is more to scroll to */
    const fadeEdges = () => {
        const below = nav.scrollHeight - nav.clientHeight - nav.scrollTop;
        nav.style.setProperty('--ui-fade-top', Math.min(32, Math.max(0, nav.scrollTop)) + 'px');
        nav.style.setProperty('--ui-fade-bottom', Math.min(32, Math.max(0, below)) + 'px');
    };

    /* Folding groups and trees */
    const setFold = (button, region, open) => {
        button.setAttribute('aria-expanded', open);
        region.toggleAttribute('data-closed', ! open);
    };
    const folded = new Set(read('folded', []));
    const syncFolds = () => all('[data-ui-fold]').forEach((button) => {
        const group = button.closest('[data-ui-nav-group]');
        setFold(button, find('.ui-fold', group), !! search?.value || ! folded.has(group.dataset.uiNavGroup));
    });
    const closedTrees = new Set(read('closed-trees', []));
    // On the rail trees start closed, or peeking would push the icons below them down.
    const syncTrees = () => all('[data-ui-tree-toggle]').forEach((button) => {
        const key = button.closest('[data-ui-nav-row]').dataset.uiNavKey;
        const open = collapsed() ? side.getAttribute('data-peek-tree') === key : ! closedTrees.has(key);
        setFold(button, find('#' + button.getAttribute('aria-controls')), !! search?.value || open);
    });

    /* Pins: the item itself moves, a <template> keeps its place */
    // A row moves together with its tree and its Livewire component.
    const unitOf = (row) => {
        const component = row.closest('[wire\\:id]');
        return component && component !== nav && nav.contains(component) ? component : row.closest('[data-ui-nav-branch]') ?? row;
    };
    const pins = read('pins', []).filter((key) => typeof key === 'string');
    const rowFor = (key) => find(`[data-ui-nav-row][data-ui-nav-key="${CSS.escape(key)}"]`, nav);
    const pin = (row, on) => {
        const button = find('[data-ui-pin]', row);
        if (! button || ! pinnedItems) return;
        if (on && ! pinned.contains(row)) {
            const place = document.createElement('template');
            place.dataset.uiPinPlace = row.dataset.uiNavKey;
            unitOf(row).before(place);
            pinnedItems.append(unitOf(row));
        } else if (! on) {
            find(`template[data-ui-pin-place="${CSS.escape(row.dataset.uiNavKey)}"]`, nav)?.replaceWith(unitOf(row));
        }
        button.setAttribute('aria-pressed', on);
        pinned.hidden = ! find('[data-ui-nav-row]', pinned);
    };
    const animateMoves = (change) => {
        const items = [...new Set(all('[data-ui-nav-row]', nav).map(unitOf))];
        const before = new Map(items.map((el) => [el, el.getBoundingClientRect().top]));
        change();
        glide();
        if (calm.matches) return;
        items.forEach((el) => {
            const offset = before.get(el) - el.getBoundingClientRect().top;
            if (! offset) return;
            const animation = el.animate([{ transform: `translateY(${offset}px)` }, { transform: 'none' }], { duration: 200, easing: 'cubic-bezier(.2, .8, .2, 1)' });
            // Rows sliding past the pointer drag the highlight along.
            animation.onfinish = () => glide();
        });
    };

    /* Find */
    const filter = () => {
        const query = search.value.trim().toLowerCase();
        const matches = (el) => el.textContent.toLowerCase().includes(query);
        all('.ui-nav-link', nav).forEach((link) => {
            const row = rowOf(link);
            const tree = row.nextElementSibling?.matches('[data-ui-tree]') ? row.nextElementSibling : null;
            const own = matches(link);
            let nested = false;
            if (tree) {
                all('.ui-nav-tree-item', tree).forEach((item) => {
                    item.hidden = ! own && ! matches(item);
                    nested ||= ! item.hidden;
                });
                all('[data-ui-nav-tree]', tree).forEach((list) => list.hidden = !! query && ! find('.ui-nav-tree-item:not([hidden])', list));
                tree.hidden = ! own && ! nested;
            }
            row.hidden = ! own && ! nested;
        });
        all('[data-ui-nav-group]', nav).forEach((group) => {
            const links = all('.ui-nav-link', group);
            group.hidden = !! query && links.every((link) => rowOf(link).hidden);
        });
        find('[data-ui-sidebar-empty]').textContent = all('.ui-nav-link', nav).every((link) => rowOf(link).hidden) ? @js(__('ui::ui.no_results')) : '';
        syncFolds();
        syncTrees();
        glide();
    };

    /* Width */
    const setWidth = (value) => {
        const width = Math.round(Math.min(maxWidth, Math.max(minWidth, value)));
        side.style.setProperty('--ui-sidebar-width', width + 'px');
        resizer?.setAttribute('aria-valuenow', width);
        return width;
    };
    let width = setWidth(Number(read('width', defaultWidth)) || defaultWidth);
    const saveWidth = (value) => write('width', width = setWidth(value));

    /* Restore. Livewire can bring back a cached page, so first clear what that left behind. */
    ['data-open', 'data-peek', 'data-ready'].forEach((name) => side.removeAttribute(name));
    // Until someone chooses, a tablet starts on the rail: the full panel would take a third of it.
    side.toggleAttribute('data-collapsed', read('collapsed', matchMedia('(width < 64rem)').matches) === true);
    pins.map(rowFor).filter(Boolean).forEach((row) => pin(row, true));
    all('[data-ui-pin][aria-pressed=true]').map(rowOf).filter((row) => ! pins.includes(row.dataset.uiNavKey)).forEach((row) => pin(row, false));
    folded.delete(currentRow()?.closest('[data-ui-nav-group]')?.dataset.uiNavGroup);
    syncToggle();
    if (search) search.value = '';
    syncFolds();
    syncTrees();
    nav.scrollTop = read('scroll', 0, 'sessionStorage');

    // The pill glides on from where the previous page left it.
    const last = read('pill', null, 'sessionStorage');
    if (last) Object.assign(pill.style, { transform: `translateY(${last[0]}px)`, height: last[1] + 'px', opacity: 1 });
    pill.setAttribute('data-current', '');
    requestAnimationFrame(() => requestAnimationFrame(() => { side.setAttribute('data-ready', ''); glide(currentRow()); }));

    /* Events */
    side.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (event.target.closest('a[href]') && side.hasAttribute('data-open')) return setDrawer(false);
        if (! button) return;

        if (button === toggle) {
            if (phone.matches) return setDrawer(false);
            waitForLeave = true;
            setCollapsed(! side.hasAttribute('data-collapsed'));
        } else if (button.matches('[data-ui-fold]')) {
            const key = button.closest('[data-ui-nav-group]').dataset.uiNavGroup;
            folded.has(key) ? folded.delete(key) : folded.add(key);
            write('folded', [...folded]);
            syncFolds();
        } else if (button.matches('[data-ui-tree-toggle]')) {
            const key = button.closest('[data-ui-nav-row]').dataset.uiNavKey;
            if (collapsed()) {
                side.getAttribute('data-peek-tree') === key ? side.removeAttribute('data-peek-tree') : side.setAttribute('data-peek-tree', key);
            } else {
                closedTrees.has(key) ? closedTrees.delete(key) : closedTrees.add(key);
                write('closed-trees', [...closedTrees]);
            }
            syncTrees();
        } else if (button.matches('[data-ui-pin]')) {
            const row = rowOf(button);
            const on = button.getAttribute('aria-pressed') !== 'true';
            on ? pins.push(row.dataset.uiNavKey) : pins.splice(pins.indexOf(row.dataset.uiNavKey), 1);
            write('pins', pins);
            animateMoves(() => {
                pin(row, on);
                button.focus({ preventScroll: true });
            });
        }
    });
    nav.addEventListener('transitionend', (event) => event.target.matches?.('.ui-fold') && glide());
    nav.addEventListener('pointerover', (event) => rowOf(event.target) && event.pointerType !== 'touch' && glide(rowOf(event.target)));
    nav.addEventListener('pointerleave', () => glide(currentRow()));
    nav.addEventListener('focusin', (event) => rowOf(event.target) && glide(rowOf(event.target)));
    nav.addEventListener('focusout', (event) => nav.contains(event.relatedTarget) || glide());
    nav.addEventListener('scroll', () => {
        fadeEdges();
        write('scroll', nav.scrollTop, 'sessionStorage');
    }, { passive: true });
    const resized = new ResizeObserver(fadeEdges);
    [nav, ...nav.children].forEach((el) => resized.observe(el));

    side.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'touch' && ! waitForLeave) peekTimer = setTimeout(() => peek(true), 260);
    });
    side.addEventListener('pointerleave', () => {
        waitForLeave = false;
        if (! side.querySelector(':focus-visible')) peek(false);
    });
    side.addEventListener('focusin', (event) => event.target !== toggle && event.target.matches(':focus-visible') && peek(true));
    side.addEventListener('focusout', (event) => side.contains(event.relatedTarget) || side.matches(':hover') || peek(false));
    side.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || event.defaultPrevented) return;
        if (search?.value) {
            search.value = '';
            filter();
        } else if (side.hasAttribute('data-open')) {
            setDrawer(false);
        }
    });

    search?.addEventListener('input', filter);
    search?.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || ! search.value) return;
        event.preventDefault();
        all('.ui-nav-tree-item:not([hidden]) a, [data-ui-nav-row]:not([hidden]) .ui-nav-link, .ui-nav-link:not([hidden])', nav)
            .find((link) => link.offsetHeight && link.textContent.toLowerCase().includes(search.value.trim().toLowerCase()))?.click();
    });

    if (resizer) {
        resizer.addEventListener('pointerdown', (event) => {
            if (event.button) return;
            event.preventDefault();
            resizer.setPointerCapture(event.pointerId);
            side.setAttribute('data-resizing', '');
            const start = { x: event.clientX, width };
            const move = (moveEvent) => width = setWidth(start.width + moveEvent.clientX - start.x);
            resizer.addEventListener('pointermove', move);
            resizer.addEventListener('lostpointercapture', () => {
                resizer.removeEventListener('pointermove', move);
                side.removeAttribute('data-resizing');
                saveWidth(width);
            }, { once: true });
        });
        resizer.addEventListener('dblclick', () => saveWidth(defaultWidth));
        resizer.addEventListener('keydown', (event) => {
            const step = { ArrowLeft: -16, ArrowRight: 16 }[event.key];
            if (! step) return;
            event.preventDefault();
            saveWidth(width + step);
        });
    }

    // These listeners outlive the sidebar when Livewire swaps the page, so they clean up after themselves.
    const global = new AbortController();
    const listen = (target, type, handler) => target.addEventListener(type, (event) => side.isConnected ? handler(event) : global.abort(), { signal: global.signal });
    listen(document, 'click', (event) => {
        if (event.target.closest?.('[data-ui-sidebar-open]')) setDrawer(true);
        if (event.target.closest?.('[data-ui-sidebar-scrim]')) setDrawer(false);
    });
    listen(document, 'keydown', (event) => {
        if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey || event.defaultPrevented || ! search) return;
        if (event.target.isContentEditable || event.target.closest?.('input, textarea, select, [role=dialog], dialog')) return;
        event.preventDefault();
        if (phone.matches) setDrawer(true);
        peek(true);
        search.focus();
    });
    listen(phone, 'change', () => {
        if (side.hasAttribute('data-open')) setDrawer(false);
        syncToggle();
        syncTrees();
    });
})();
</script>
