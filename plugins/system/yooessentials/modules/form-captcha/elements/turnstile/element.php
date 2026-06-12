<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\App;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\HttpClientInterface;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Form\FormConfigurationException;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;
use ZOOlanders\YOOessentials\Util\Prop;

return [
    'name' => 'yooessentials_form_turnstile',
    'title' => 'Turnstile',
    'group' => 'Essentials - Form - Captcha',
    'icon' => '${url:~yooessentials_url/modules/form-captcha/elements/turnstile/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form-captcha/elements/turnstile/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'control_appearance' => 'always',
        'control_theme' => 'light',
        'control_size' => 'normal'
    ],
    'placeholder' => [],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $name = $node->controls->turnstile['name'];
            $props = $node->controls->turnstile['props'];

            $node->control = (object) [
                'name' => $name,
                'errors' => $submission->validator()->errors($name) ?? [],
                'value' => $submission->data($name),
                'props' => $props,
            ];
        },
    ],
    'controls' => [
        'turnstile' => function ($node) {
            $props = Prop::filterByPrefix($node->props, 'control_');
            $name = 'cf-turnstile-response';

            return ['name' => $name, 'props' => $props];
        },
    ],
    'validation' => function ($control, Validator $validator) {
        $sitekey = $control['props']['sitekey'] ?? '';
        $secretkey = $control['props']['secret_key'] ?? '';

        if (!$sitekey) {
            throw new FormConfigurationException('Missing Site Key', 'Turnstile Captcha Configuration');
        }

        if (!$secretkey) {
            throw new FormConfigurationException('Missing Secret Key', 'Turnstile Captcha Configuration');
        }

        $validator->setName('Turnstile');
        $validator->callback(function ($value) use ($control, $validator, $secretkey) {
            /** @var HttpClientInterface $client */
            $client = app(HttpClientInterface::class);

            $errorMessage = $control['props']['error_message'] ?? '';

            try {

                /** @var Response $response */
                $response = $client->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secretkey,
                    'response' => $value,
                ]);

                // Check HTTP status
                if ($response->getStatusCode() !== 200) {
                    throw new Exception('Captcha API returned status ' . $response->getStatusCode());
                }

                // Check response format
                $reply = json_decode($response->getBody(), true);
                if (!is_array($reply)) {
                    throw new Exception('Invalid response from captcha');
                }

                // Check success first
                if (!($reply['success'] ?? false)) {
                    throw new Exception($reply['error-codes'][0] ?? 'Captcha verification failed');

                    return false;
                }
            } catch (Throwable $e) {
                if (app()->config->get('app.debug')) {
                    $validator->setTemplate('Captcha verification failed: ' . $e->getMessage());
                } else {
                    $validator->setTemplate($errorMessage ?: 'Captcha Validation Error');
                }

                return false;
            }

            return true;
        });

        return $validator;
    },
    'submission' => function ($control, FormSubmissionRequest $submission) {
        $controlName = 'cf-turnstile-response';

        // Remove from data, it's not used
        $data = $submission->data();
        unset($data[$controlName]);
        $submission->setData($data);
    },
    'fields' => [
        'control_sitekey' => [
            'label' => 'Site Key',
            'type' => 'yooessentials-secret',
            'encrypted' => true,
            'togglable' => true,
        ],
        'control_secret_key' => [
            'label' => 'Secret Key',
            'type' => 'yooessentials-secret',
            'encrypted' => true,
            'togglable' => true,
        ],
        'control_appearance' => [
            'label' => 'Appearance',
            'type' => 'select',
            'description' => 'Should the widget be always visible, after the challenge begins, or only when visitor interaction is required.',
            'options' => [
                'Always' => 'always',
                'On Execution' => 'execute',
                'Only When Required' => 'interaction-only'
            ]
        ],
        'control_action' => [
            'label' => 'Action',
            'description' => 'A value to categorize widgets for analytics tracking, e.g. login_form, checkout, password_reset. Only allows up to 32 alphanumeric characters including _ and -.'
        ],
        'control_theme' => [
            'label' => 'Theme',
            'type' => 'select',
            'description' => 'Choose the widget interface theme.',
            'options' => [
                'Light' => 'light',
                'Dark' => 'dark'
            ]
        ],
        'control_size' => [
            'label' => 'Size',
            'type' => 'select',
            'description' => 'Choose the widget interface size.',
            'options' => [
                'Normal' => 'normal',
                'Compact' => 'compact'
            ]
        ],
        'control_language' => [
            'label' => 'Language',
            'source' => true,
            'description' => 'Define the widget interface language. If left empty, defaults to the visitor\'s browser language preference. Use an ISO 639-1 code like <code>es</code> or <code>fr</code>, or a regional code such as <code>en-US</code>, <code>es-MX</code>, or <code>pt-BR</code>.',
        ],
        'control_compliance' => [
            'label' => 'Compliance',
            'description' => 'Override the legally required text to comply with online privacy laws. Make sure it links to Turnstile <a href="https://www.cloudflare.com/privacypolicy" target="_blank">Privacy Policy</a> and <a href="https://www.cloudflare.com/website-terms" target="_blank">Terms of Service</a>.'
        ],
        'control_label' => '${yooessentials.form.fields.control_label}',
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
                'hints' => ['.el-element']
            ]
        ]
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        [
                            'description' => 'Set the Site and Secret keys obtained from <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank">Turnstile Dashboard</a>.',
                            'name' => '_keys',
                            'type' => 'grid',
                            'width' => '1-2',
                            'fields' => [
                                'control_sitekey',
                                'control_secret_key'
                            ],
                        ],
                        'control_appearance',
                        'control_theme',
                        'control_size',
                        'control_language',
                        'control_action',
                        'control_compliance',
                        'control_label',
                        'control_error_message'
                    ]
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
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
                                'visibility'
                            ]
                        ]
                    ]
                ],
                '${builder.advanced}'
            ]
        ]
    ],
];
