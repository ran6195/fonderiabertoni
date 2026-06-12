<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\App;
use YOOtheme\Metadata;

/** @var Metadata $metadata */
$metadata = app(Metadata::class);

$sitekey = $node->control->props['site_key'] ?? '';
$secretkey = $node->control->props['secret_key'] ?? '';

if (!$sitekey || !$secretkey) {
    return;
}

$type = $node->control->props['type'];
$theme = $node->control->props['theme'] ?? 'light';
$size = $node->control->props['size'] ?? 'normal';
$badge = $node->control->props['badge_position'] ?? 'bottomright';
$action = $node->control->props['action'] ?? '';

if ($type === 'v3') {
    $metadata->set('script:ye-form-recaptcha-api', [
        'src' => "https://www.google.com/recaptcha/api.js?render={$sitekey}",
        'defer' => true,
    ]);
} else {
    $lang = $node->control->props['lang'] ?? '';

    if (!$lang) {
        $lang = explode('_', (string) app()->config->get('locale.code'))[0] ?? '';
    }

    $metadata->set('script:ye-form-recaptcha-api', [
        'src' => "https://www.google.com/recaptcha/api.js?hl={$lang}&render=explicit",
        'defer' => true
    ]);
}

$el = $this->el('div');
$inline = $type === 'v2-checkbox' || $badge === 'inline';
$control = $this['ye-form']->control($node->control->name, $node->control->props['label'] ?? '', true);
?>

<?= $el($props, $attrs) ?>
<?php if ($inline): ?>
    <?= $control() ?>
<?php endif; ?>

<div data-ye-form-captcha="recaptcha"
    data-type="<?= $type ?>"
    data-sitekey="<?= $sitekey ?>"
    data-theme="<?= $theme ?>"
    data-size="<?= $size ?>"
    data-badge="<?= $badge ?>"
    data-action="<?= $action ?>">
</div>

<?php if ($inline): ?>
    <?= $control->end() ?>
<?php endif; ?>
<?= $el->end() ?>
