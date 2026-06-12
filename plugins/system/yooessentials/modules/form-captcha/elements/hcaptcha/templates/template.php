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

$sitekey = $node->control->props['site_key'] ?? false;
$secretkey = $node->control->props['secret_key'] ?? false;

$type = $node->control->props['type'];
$size = $node->control->props['size'];
$theme = $node->control->props['theme'];
$lang = $node->control->props['language'] ?? null;
$compliance = $node->control->props['compliance'] ?? '';

if (!$sitekey or !$secretkey) {
    return;
}

$metadata->set('script:ye-form-hcaptcha', [
    'src' => 'https://js.hcaptcha.com/1/api.js?render=explicit&recaptchacompat=off' . ($lang ? "&hl={$lang}" : ''),
    'defer' => true,
]);

if ($type === 'invisible') {
    $size = 'invisible';
}

$el = $this->el('div');
$control = $this['ye-form']->controlFieldset($node->control->name, $node->control->props['label'] ?? '', true);
?>

<?= $el($props, $attrs) ?>
<?= $control() ?>

<?php if ($type === 'invisible'): ?>
    <?= $compliance ?:
        'This site is protected by hCaptcha and its <a href="https://hcaptcha.com/privacy">Privacy Policy</a> and <a href="https://hcaptcha.com/terms">Terms of Service</a> apply.' ?>
<?php endif; ?>

<div data-ye-form-captcha="hcaptcha"
    data-sitekey="<?= $sitekey ?>"
    data-hl="<?= $lang ?>"
    data-size="<?= $size ?>"
    data-theme="<?= $theme ?>">
</div>

<?= $control->end() ?>
<?= $el->end() ?>
