<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

// Image
if ($props['image']) {
    $icon = $this->el('image', [
        'src' => $props['image'],
        'alt' => true,
        'loading' => $element['image_loading'] ? false : null,
        'width' => $element['icon_width'] ?: 20,
        'height' => $element['icon_width'] ?: 20,
        'uk-svg' => $element['image_svg_inline'],
        'thumbnail' => true,
    ]);

// Icon
} else {
    $icon = $this->el('span', [
        'uk-icon' => [
            'icon: {0};' => $props['icon'] ?: 'copy',
            'width: {icon_width};',
            'height: {icon_width};',
        ],
    ]);
}

// Link
$url = !empty($props['link_url']) ? $props['link_url'] : null;
$message = !empty($props['link_message']) ? $props['link_message'] : null;

$link = $this->el('a', [
    'class' => array_merge(
        [
            'el-link',
            'uk-icon-link {@!link_style}',
            'uk-icon-button {@link_style: button}',
            'uk-link-{link_style: muted|text|reset}',
        ],
        $attrs['class']
    ),
    // anchor kept for styling only — never navigate
    'href' => '#',
    'data-clipboard-url' => $url ?: '',
    'role' => 'button',
    'title' => $props['link_title'],
    'aria-label' => $props['link_aria_label'] ?: $element['link_aria_label'],
    'onkeydown' => 'if (event.key === " " || event.key === "Spacebar" || event.key === "Enter") { event.preventDefault(); this.click(); }',
    'onclick' => 'const url = this.dataset.clipboardUrl || window.location.href; const msg = ' . json_encode($message) . '; navigator.clipboard.writeText(url); msg && window.UIkit?.notification?.(msg); return false;',
]);

?>

<?= $link($element, $icon($element, '')) ?>
