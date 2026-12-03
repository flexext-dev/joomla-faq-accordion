(function () {
    'use strict';

    function setItemState(item, open) {
        var trigger = item.querySelector('[data-flx-fq-trigger]');
        var panelId = trigger ? trigger.getAttribute('aria-controls') : '';
        var panel = panelId ? document.getElementById(panelId) : null;
        item.classList.toggle('is-open', open);
        if (trigger) {
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (panel) {
            panel.hidden = !open;
        }
    }

    function initFaqBox(root) {
        if (!root || root.dataset.flxInit === '1') {
            return;
        }
        root.dataset.flxInit = '1';

        var mode = root.getAttribute('data-flx-mode') === 'multi' ? 'multi' : 'single';
        var items = root.querySelectorAll('[data-flx-fq-item]');

        for (var i = 0; i < items.length; i++) {
            (function (item) {
                var trigger = item.querySelector('[data-flx-fq-trigger]');
                if (!trigger) {
                    return;
                }
                trigger.addEventListener('click', function () {
                    var willOpen = !item.classList.contains('is-open');
                    if (willOpen && mode === 'single') {
                        for (var j = 0; j < items.length; j++) {
                            if (items[j] !== item) {
                                setItemState(items[j], false);
                            }
                        }
                    }
                    setItemState(item, willOpen);
                });
            })(items[i]);
        }

        var expandBtn = root.querySelector('[data-flx-fq-expand]');
        if (expandBtn) {
            expandBtn.addEventListener('click', function () {
                for (var k = 0; k < items.length; k++) {
                    if (!items[k].hidden) {
                        setItemState(items[k], true);
                    }
                }
            });
        }

        var collapseBtn = root.querySelector('[data-flx-fq-collapse]');
        if (collapseBtn) {
            collapseBtn.addEventListener('click', function () {
                for (var k = 0; k < items.length; k++) {
                    setItemState(items[k], false);
                }
            });
        }

        var searchInput = root.querySelector('[data-flx-fq-search]');
        var emptyEl = root.querySelector('[data-flx-fq-empty]');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                var query = (this.value || '').trim().toLowerCase();
                var visibleCount = 0;
                for (var k = 0; k < items.length; k++) {
                    var hay = items[k].getAttribute('data-flx-fq-haystack') || '';
                    var match = query === '' || hay.indexOf(query) !== -1;
                    items[k].hidden = !match;
                    if (match) {
                        visibleCount++;
                    }
                }
                if (emptyEl) {
                    emptyEl.hidden = visibleCount > 0;
                }
            });
        }
    }

    function boot() {
        var boxes = document.querySelectorAll('[data-flx-faqbox="1"]');
        for (var i = 0; i < boxes.length; i++) {
            initFaqBox(boxes[i]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
