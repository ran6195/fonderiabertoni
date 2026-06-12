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

$sitekey = $node->control->props['sitekey'] ?? '';
$secretkey = $node->control->props['secret_key'] ?? '';

if (!$sitekey or !$secretkey) {
    return;
}

$metadata->set('script:ye-form-turnstile', [
    'src' => 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit',
    'defer' => true,
]);

$size = $node->control->props['size'] ?? 'normal';
$theme = $node->control->props['theme'] ?? 'light';
$appearance = $node->control->props['appearance'] ?? 'always';
$compliance = $node->control->props['compliance'] ?? '';
$language = $node->control->props['language'] ?? 'auto';
$action = $node->control->props['action'] ?? '';

$el = $this->el('div');
$control = $this['ye-form']->controlFieldset($node->control->name, $node->control->props['label'] ?? '', true);
?>

<?= $el($props, $attrs) ?>
<?= $control() ?>

<div data-ye-form-captcha="turnstile"
    data-sitekey="<?= $sitekey ?>"
    data-size="<?= $size ?>"
    data-theme="<?= $theme ?>"
    data-action="<?= $action ?>"
    data-language="<?= $language ?>"
    data-appearance="<?= $appearance ?>">
</div>

<?php if ($appearance === 'interaction-only'): ?>
    <?= $compliance ?:
        'This site is protected by Cloudflare Turnstile, its <a href="https://www.cloudflare.com/privacypolicy" target="_blank">Privacy Policy</a> and <a href="https://www.cloudflare.com/website-terms" target="_blank">Terms of Service</a> apply.' ?>
<?php endif; ?>

<?= $control->end() ?>
<?= $el->end() ?>
