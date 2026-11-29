<?php
declare(strict_types=1);

/*
 * Small view helpers shared by every page, so field markup, error wiring
 * and the brand lockup live in one place.
 */

/** The door-plate "Y" mark. Same artwork as assets/svg/brand-mark.svg. */
function ui_brand(string $href = ''): void
{
    $href = $href !== '' ? $href : APP_URL . '/';
    ?>
    <a class="brand" href="<?= e($href) ?>">
        <svg class="brand-plate" viewBox="0 0 44 44" aria-hidden="true" focusable="false">
            <rect x="1" y="1" width="42" height="42" rx="5" fill="#f2c230" stroke="#15292d" stroke-width="2"/>
            <circle cx="7" cy="7" r="1.7" fill="#15292d" opacity=".55"/>
            <circle cx="37" cy="7" r="1.7" fill="#15292d" opacity=".55"/>
            <circle cx="7" cy="37" r="1.7" fill="#15292d" opacity=".55"/>
            <circle cx="37" cy="37" r="1.7" fill="#15292d" opacity=".55"/>
            <path d="M12 11h7.2l2.8 8.4 2.8-8.4H32l-6.5 14.6V34h-7v-8.4z" fill="#15292d"/>
        </svg>
        <span>
            <span class="brand-name"><?= e(APP_NAME) ?></span>
            <span class="brand-sub">Tenant portal</span>
        </span>
    </a>
    <?php
}

/**
 * Render one labelled form field.
 *
 * Options: id, label, name, type, value, placeholder, autocomplete,
 * error, hint, reveal (password show/hide), rules (live password checklist),
 * match (id of the field this one must equal), aside (trusted HTML beside
 * the label), autofocus.
 */
function ui_field(array $f): void
{
    $id     = $f['id'];
    $name   = $f['name'] ?? $id;
    $type   = $f['type'] ?? 'text';
    $error  = (string)($f['error'] ?? '');
    $hint   = (string)($f['hint'] ?? '');
    $reveal = !empty($f['reveal']);
    $rules  = !empty($f['rules']);
    $match  = (string)($f['match'] ?? '');

    $describedBy = [];
    if ($hint !== '') {
        $describedBy[] = $id . '-hint';
    }
    if ($rules) {
        $describedBy[] = $id . '-rules';
    }
    if ($match !== '') {
        $describedBy[] = $id . '-match';
    }
    if ($error !== '') {
        $describedBy[] = $id . '-error';
    }
    ?>
    <div class="field">
        <div class="field-top">
            <label for="<?= e($id) ?>"><?= e($f['label']) ?></label>
            <?= $f['aside'] ?? '' ?>
        </div>
        <div class="control<?= $reveal ? ' has-reveal' : '' ?><?= $error !== '' ? ' has-error' : '' ?>">
            <input
                type="<?= e($type) ?>"
                id="<?= e($id) ?>"
                name="<?= e($name) ?>"
                <?php if (isset($f['value'])): ?>value="<?= e((string)$f['value']) ?>"<?php endif; ?>
                <?php if (!empty($f['placeholder'])): ?>placeholder="<?= e($f['placeholder']) ?>"<?php endif; ?>
                <?php if (!empty($f['autocomplete'])): ?>autocomplete="<?= e($f['autocomplete']) ?>"<?php endif; ?>
                <?php if ($type === 'email'): ?>inputmode="email" autocapitalize="none" spellcheck="false"<?php endif; ?>
                <?php if ($describedBy): ?>aria-describedby="<?= e(implode(' ', $describedBy)) ?>"<?php endif; ?>
                <?php if ($error !== ''): ?>aria-invalid="true"<?php endif; ?>
                <?php if ($rules): ?>data-rules-for="<?= e($id) ?>-rules"<?php endif; ?>
                <?php if ($match !== ''): ?>data-match="<?= e($match) ?>"<?php endif; ?>
                <?php if (!empty($f['autofocus'])): ?>data-autofocus<?php endif; ?>
                required
            >
            <?php if ($reveal): ?>
                <button class="reveal" type="button" data-reveal="<?= e($id) ?>" aria-pressed="false"
                        aria-label="Show <?= e(strtolower($f['label'])) ?>">Show</button>
            <?php endif; ?>
        </div>
        <?php if ($hint !== ''): ?>
            <p class="field-hint" id="<?= e($id) ?>-hint"><?= e($hint) ?></p>
        <?php endif; ?>
        <?php if ($rules): ?>
            <ul class="rules" id="<?= e($id) ?>-rules">
                <li data-rule="length">8 or more characters</li>
                <li data-rule="upper">An uppercase letter</li>
                <li data-rule="lower">A lowercase letter</li>
                <li data-rule="number">A number</li>
            </ul>
        <?php endif; ?>
        <?php if ($match !== ''): ?>
            <p class="field-hint" id="<?= e($id) ?>-match" aria-live="polite"></p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <p class="field-msg" id="<?= e($id) ?>-error"><?= e($error) ?></p>
        <?php endif; ?>
    </div>
    <?php
}

/** An inline notice. $type is "error" or "success". */
function ui_notice(string $type, string $message): void
{
    ?>
    <div class="notice notice-<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
        <?= e($message) ?>
    </div>
    <?php
}

/** Friendly wording for the activity log. */
function activity_label(string $action): string
{
    return [
        'login_success'            => 'Signed in',
        'login_failed'             => 'Failed sign-in attempt',
        'logout'                   => 'Signed out',
        'registration'             => 'Account created',
        'profile_updated'          => 'Name or email changed',
        'password_changed'         => 'Password changed',
        'password_reset_requested' => 'Password reset requested',
        'password_reset_completed' => 'Password reset',
    ][$action] ?? ucfirst(str_replace('_', ' ', $action));
}
