document.addEventListener('DOMContentLoaded', () => {
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

    /* Show / hide password */
    $$('[data-reveal]').forEach((button) => {
        const input = document.getElementById(button.dataset.reveal);
        if (!input) return;
        const noun = (button.getAttribute('aria-label') || 'Show password').replace(/^Show /, '');

        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Hide' : 'Show';
            button.setAttribute('aria-pressed', String(show));
            button.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + noun);
        });
    });

    /* Live password checklist */
    const tests = {
        length: (v) => v.length >= 8,
        upper: (v) => /[A-Z]/.test(v),
        lower: (v) => /[a-z]/.test(v),
        number: (v) => /\d/.test(v),
    };

    $$('[data-rules-for]').forEach((input) => {
        const list = document.getElementById(input.dataset.rulesFor);
        if (!list) return;

        const update = () => {
            $$('[data-rule]', list).forEach((item) => {
                item.classList.toggle('met', tests[item.dataset.rule](input.value));
            });
        };
        input.addEventListener('input', update);
        update();
    });

    /* Confirm-password match */
    $$('[data-match]').forEach((input) => {
        const original = document.getElementById(input.dataset.match);
        const message = document.getElementById(input.id + '-match');
        if (!original || !message) return;

        const update = () => {
            if (input.value === '') {
                message.textContent = '';
                message.classList.remove('is-ok');
                return;
            }
            const same = input.value === original.value;
            message.textContent = same ? 'Passwords match.' : 'Passwords don’t match yet.';
            message.classList.toggle('is-ok', same);
        };
        input.addEventListener('input', update);
        original.addEventListener('input', update);
    });

    /* Land on the first problem, otherwise the field the page wants focused */
    const invalid = document.querySelector('[aria-invalid="true"]');
    if (invalid) {
        invalid.focus();
    } else {
        // preventScroll keeps the heading in view on short screens
        const first = document.querySelector('[data-autofocus]');
        if (first) first.focus({ preventScroll: true });
    }
});
