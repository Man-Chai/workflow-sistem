/* KorlasSync — small, dependency-free interactions */
(() => {
    'use strict';

    const body = document.body;

    /* Sidebar (mobile) */
    const openSidebar = () => body.classList.add('sidebar-open');
    const closeSidebar = () => body.classList.remove('sidebar-open');

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            body.classList.toggle('sidebar-open');
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((element) => {
        element.addEventListener('click', closeSidebar);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    /* Dismissable alerts */
    document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('.alert');
            if (alert) {
                alert.style.display = 'none';
            }
        });
    });

    /* Confirm destructive forms/links */
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        const message = element.getAttribute('data-confirm');
        const handler = (event) => {
            if (!window.confirm(message || 'Yakin ingin melanjutkan?')) {
                event.preventDefault();
            }
        };

        if (element.tagName === 'FORM') {
            element.addEventListener('submit', handler);
        } else {
            element.addEventListener('click', handler);
        }
    });

    /* Password visibility */
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.getAttribute('data-password-toggle'));
        if (!input) return;

        button.addEventListener('click', () => {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.classList.toggle('is-visible', isPassword);
            button.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    /* Demo account shortcuts on the login page */
    document.querySelectorAll('[data-demo-email]').forEach((button) => {
        button.addEventListener('click', () => {
            const email = document.getElementById('email');
            const password = document.getElementById('password');

            if (email) email.value = button.getAttribute('data-demo-email') || '';
            if (password) password.value = button.getAttribute('data-demo-password') || 'password';

            if (email) {
                email.focus();
                email.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });

    /* Auto-submit filter selects */
    document.querySelectorAll('[data-auto-submit]').forEach((select) => {
        select.addEventListener('change', () => select.form?.submit());
    });

    /* Responsive tables: copy header text into each cell so CSS can render
       rows as stacked cards on small screens (see "Mobile app layer"). */
    document.querySelectorAll('table.table').forEach((table) => {
        const headRow = table.querySelector('thead tr');
        if (!headRow) return;

        const labels = [];
        headRow.querySelectorAll('th').forEach((th) => {
            const span = th.colSpan || 1;
            const text = th.textContent.replace(/\s+/g, ' ').trim();
            for (let i = 0; i < span; i++) labels.push(text);
        });

        table.querySelectorAll('tbody tr').forEach((row) => {
            let col = 0;
            Array.from(row.children).forEach((cell) => {
                const span = cell.colSpan || 1;
                const label = labels[col] || '';
                if (span > 1 && span >= labels.length) {
                    cell.classList.add('cell-span');
                } else if (label) {
                    cell.setAttribute('data-label', label);
                    if (cell.childNodes.length) {
                        const wrap = document.createElement('div');
                        wrap.className = 'cell-val';
                        while (cell.firstChild) wrap.appendChild(cell.firstChild);
                        cell.appendChild(wrap);
                    }
                } else {
                    cell.classList.add('cell-actions');
                }
                col += span;
            });
        });
    });

    /* Close the mobile drawer after choosing a destination */
    document.querySelectorAll('.sidebar a').forEach((link) => {
        link.addEventListener('click', closeSidebar);
    });
})();

/* Class switcher (bottom sheet) + small list filters */
(() => {
    'use strict';

    const body = document.body;
    const normalize = (value) => value.toLowerCase().trim();

    const bindFilter = (input, scope) => {
        const items = [...scope.querySelectorAll('[data-filter-item]')];
        const empty = scope.querySelector('[data-filter-empty]');

        input.addEventListener('input', () => {
            const term = normalize(input.value);
            let visible = 0;

            items.forEach((item) => {
                const match = term === '' || (item.getAttribute('data-filter-text') || '').includes(term);
                item.hidden = !match;
                if (match) {
                    visible += 1;
                }
            });

            if (empty) {
                empty.hidden = visible > 0;
            }
        });
    };

    document.querySelectorAll('[data-list-filter]').forEach((input) => {
        const scope = document.querySelector(input.getAttribute('data-list-filter'));
        if (scope) {
            bindFilter(input, scope);
        }
    });

    const sheet = document.getElementById('class-sheet');
    if (!sheet) {
        return;
    }

    const sheetFilter = sheet.querySelector('[data-sheet-filter]');
    if (sheetFilter) {
        bindFilter(sheetFilter, sheet);
    }

    let opener = null;

    const openSheet = (trigger) => {
        opener = trigger;
        sheet.setAttribute('aria-hidden', 'false');
        body.classList.add('sheet-open');
        sheet.focus({ preventScroll: true });
    };

    const closeSheet = () => {
        if (!body.classList.contains('sheet-open')) {
            return;
        }
        body.classList.remove('sheet-open');
        sheet.setAttribute('aria-hidden', 'true');
        if (opener) {
            opener.focus({ preventScroll: true });
        }
    };

    document.querySelectorAll('[data-sheet-open]').forEach((button) => {
        button.addEventListener('click', () => openSheet(button));
    });

    document.querySelectorAll('[data-sheet-close]').forEach((element) => {
        element.addEventListener('click', closeSheet);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSheet();
        }
    });
})();

/* Mobile: tapping an announcement card opens the full announcement */
(() => {
    'use strict';

    const mobile = window.matchMedia('(max-width: 640px)');

    document.addEventListener('click', (event) => {
        if (!mobile.matches || event.defaultPrevented) {
            return;
        }

        const card = event.target.closest('.announcement-card[data-href]');
        if (!card || event.target.closest('a, button, form, input, select, textarea, summary, label')) {
            return;
        }

        window.location.href = card.getAttribute('data-href');
    });
})();