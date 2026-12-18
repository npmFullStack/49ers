<?php
/**
 * Select component (custom dropdown).
 *
 * Usage:
 *   require_once __DIR__ . '/../components/Select.php';
 *
 *   renderSelect([
 *       'id'          => 'itemCategory',          // id of the hidden input (the trigger gets "{id}Trigger")
 *       'name'        => 'category',              // form field name
 *       'options'     => ['meals' => 'Meals'],    // value => label
 *       'value'       => '',                      // selected value ('' = nothing selected)
 *       'placeholder' => 'Select a category',     // shown while nothing is selected
 *       'label'       => 'Filter by category',    // aria-label (skip it if a <label for="{id}Trigger"> exists)
 *       'attrs'       => ['data-validate' => ''], // extra attributes for the hidden input
 *   ]);
 *
 * The chosen value lives in a hidden input, so it submits with the form and
 * fires a normal "change" event whenever the person picks something.
 */
if (!function_exists('renderSelect')) {
    function renderSelect(array $config): void
    {
        static $assetsPrinted = false;

        $e = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        };

        $id          = $config['id'] ?? ('select' . uniqid());
        $name        = $config['name'] ?? $id;
        $options     = $config['options'] ?? [];
        $placeholder = (string) ($config['placeholder'] ?? '');
        $ariaLabel   = (string) ($config['label'] ?? '');
        $attrs       = $config['attrs'] ?? [];
        $value       = (string) ($config['value'] ?? '');

        // Ignore a value that isn't one of the options
        $values = array_map('strval', array_keys($options));
        if (!in_array($value, $values, true)) {
            $value = '';
        }

        // Without a placeholder there is always a selection: fall back to the first option
        if ($value === '' && $placeholder === '' && $values) {
            $value = $values[0];
        }

        $isPlaceholder = $value === '';
        $currentLabel  = $isPlaceholder ? $placeholder : (string) $options[$value];

        $attrString = '';
        foreach ($attrs as $attr => $attrValue) {
            $attrString .= ' ' . $e($attr) . '="' . $e($attrValue) . '"';
        }

        if (!$assetsPrinted) {
            $assetsPrinted = true;
            echo '<link rel="stylesheet" href="/views/components/components.css">' . "\n";
            echo '<script src="/views/components/components.js" defer></script>' . "\n";
        }
        ?>
        <div class="select" data-select data-placeholder="<?= $e($placeholder) ?>">
            <input type="hidden" id="<?= $e($id) ?>" name="<?= $e($name) ?>" value="<?= $e($value) ?>"<?= $attrString ?>>

            <button type="button"
                    class="select-trigger<?= $isPlaceholder ? ' is-placeholder' : '' ?>"
                    id="<?= $e($id) ?>Trigger"
                    role="combobox"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    aria-controls="<?= $e($id) ?>Menu"
                    <?= $ariaLabel !== '' ? 'aria-label="' . $e($ariaLabel) . '"' : '' ?>>
                <span class="select-value"><?= $e($currentLabel) ?></span>
                <i class="fa-solid fa-chevron-down select-caret" aria-hidden="true"></i>
            </button>

            <ul class="select-menu" id="<?= $e($id) ?>Menu" role="listbox" tabindex="-1" hidden>
                <?php $i = 0; foreach ($options as $optionValue => $optionLabel): ?>
                    <li class="select-option"
                        role="option"
                        id="<?= $e($id) ?>Option<?= $i++ ?>"
                        data-value="<?= $e($optionValue) ?>"
                        aria-selected="<?= (string) $optionValue === $value ? 'true' : 'false' ?>">
                        <span><?= $e($optionLabel) ?></span>
                        <i class="fa-solid fa-check select-check" aria-hidden="true"></i>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
    }
}