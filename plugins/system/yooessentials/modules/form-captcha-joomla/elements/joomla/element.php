<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use Joomla\CMS\Language\Text;
use function YOOtheme\App;
use Joomla\CMS\Factory;
use Joomla\CMS\Captcha\Captcha;
use Joomla\CMS\Plugin\PluginHelper;
use ZOOlanders\YOOessentials\Form\FormConfigurationException;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Util\Prop;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;

$lang = Factory::getApplication()->getLanguage();
$captchaOptions = ['- Use Joomla Default -' => ''];
foreach (PluginHelper::getPlugin('captcha') as $plugin) {
    $source = JPATH_PLUGINS . '/captcha/' . $plugin->name;
    $extension = 'plg_captcha_' . $plugin->name;
    $lang->load($extension . '.sys', JPATH_ADMINISTRATOR) || $lang->load($extension . '.sys', $source);

    $captchaOptions[Text::_('PLG_CAPTCHA_' . strtoupper($plugin->name))] = $plugin->name ;
}

return [
    'name' => 'yooessentials_form_captcha_joomla',
    'title' => 'Joomla Captcha',
    'group' => 'Essentials - Form - Captcha',
    'icon' => '${url:~yooessentials_url/modules/integrations/Joomla/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/integrations/Joomla/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'control_name' => 'captcha',
        'control_id_inherit' => true,
    ],
    'placeholder' => [],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
    ],
    'transforms' => [
        'render' => function ($node) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $name = $node->controls->joomla_captcha['name'];
            $props = $node->controls->joomla_captcha['props'];

            $node->control = (object) [
                'name' => $name,
                'errors' => $submission->validator()->errors($name) ?? [],
                'value' => $submission->data($name),
                'props' => $props,
            ];
        },
    ],
    'controls' => [
        'joomla_captcha' => function ($node) {
            $props = Prop::filterByPrefix($node->props, 'control_');
            $name = trim((string) ($props['name'] ?? 'captcha')) ?: 'captcha';

            return ['name' => $name, 'props' => $props];
        },
    ],
    'validation' => function ($control, Validator $validator) {
        $app = Factory::getApplication();
        $default = $app->get('captcha');
        if ($app->isClient('site')) {
            $default = $app->getParams()->get('captcha', $default);
        }

        $plugin = $control['props']['plugin'] ?? $default;

        if (!$plugin) {
            throw new FormConfigurationException('Missing Captcha Plugin', 'Joomla Captcha Configuration');
        }

        $validator->setName('Captcha');
        $validator->callback(function ($value) use ($control, $plugin, $validator) {
            $errorMessage = $control['props']['error_message'] ?? '';

            try {
                $captcha = Captcha::getInstance($plugin);

                if ($captcha === null) {
                    throw new Exception(sprintf('Captcha plugin "%s" is not available.', $plugin));
                }

                if (!$captcha->checkAnswer($value)) {
                    throw new Exception('Captcha verification failed.');
                }
            } catch (Throwable $e) {
                if (app()->config->get('app.debug')) {
                    $validator->setTemplate('Captcha verification failed: ' . $e->getMessage());

                    return false;
                }

                $validator->setTemplate($errorMessage ?: 'Captcha Validation Error');

                return false;
            }

            return true;
        });

        return $validator;
    },
    'submission' => function ($control, FormSubmissionRequest $submission) {
        $data = $submission->data();
        unset($data[$control['name']]);
        $submission->setData($data);
    },
    'fields' => [
        'control_plugin' => [
            'label' => 'Captcha Plugin',
            'type' => 'select',
            'description' => 'Choose which enabled Joomla captcha plugin to render. Leave empty to use the Joomla global default captcha.',
            'options' => $captchaOptions,
        ],
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_label' => '${yooessentials.form.fields.control_label}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'control_error_message' => '${yooessentials.form.fields.control_error_message}',
        'position' => '${builder.position}',
        'position_left' => '${builder.position_left}',
        'position_right' => '${builder.position_right}',
        'position_top' => '${builder.position_top}',
        'position_bottom' => '${builder.position_bottom}',
        'position_z_index' => '${builder.position_z_index}',
        'blend' => '${builder.blend}',
        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
        'maxwidth' => '${builder.maxwidth}',
        'maxwidth_breakpoint' => '${builder.maxwidth_breakpoint}',
        'block_align' => '${builder.block_align}',
        'block_align_breakpoint' => '${builder.block_align_breakpoint}',
        'block_align_fallback' => '${builder.block_align_fallback}',
        'text_align' => '${builder.text_align}',
        'text_align_breakpoint' => '${builder.text_align_breakpoint}',
        'text_align_fallback' => '${builder.text_align_fallback}',
        'animation' => '${builder.animation}',
        '_parallax_button' => '${builder._parallax_button}',
        'visibility' => '${builder.visibility}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'source' => '${builder.source}',
        'css' => [
            'label' => 'CSS',
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>.',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element'],
            ],
        ],
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        'control_plugin',
                        'control_name',
                        'control_label',
                        'control_error_message',
                    ],
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
                                'control_id',
                                'position',
                                'position_left',
                                'position_right',
                                'position_top',
                                'position_bottom',
                                'position_z_index',
                                'blend',
                                'margin_top',
                                'margin_bottom',
                                'maxwidth',
                                'maxwidth_breakpoint',
                                'block_align',
                                'block_align_breakpoint',
                                'block_align_fallback',
                                'text_align',
                                'text_align_breakpoint',
                                'text_align_fallback',
                                'animation',
                                '_parallax_button',
                                'visibility',
                            ],
                        ],
                        [
                            'label' => 'Advanced',
                            'type' => 'group',
                            'fields' => [
                                'name',
                                'status',
                                'id',
                                'class',
                                'attributes',
                                'source',
                                'css',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
