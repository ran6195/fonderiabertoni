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
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\FormConfigurationException;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;
use ZOOlanders\YOOessentials\Util\Prop;

return [
    'name' => 'yooessentials_form_frcaptcha',
    'title' => 'Friendly Captcha',
    'group' => 'Essentials - Form - Captcha',
    'icon' => '${url:~yooessentials_url/modules/form-captcha/elements/frcaptcha/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form-captcha/elements/frcaptcha/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'control_endpoint' => 'global'
    ],
    'placeholder' => [],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $name = $node->controls->frcaptcha['name'];
            $props = $node->controls->frcaptcha['props'];

            $props['endpoint'] = $props['endpoint'] ?? 'global';

            if (empty($props['language'])) {
                $code = str_replace('_', '-', app()->config->get('locale.code'));
                $props['language'] = explode('-', $code)[0] ?? 'en';
            }

            $node->control = (object) [
                'name' => $name,
                'errors' => $submission->validator()->errors($name) ?? [],
                'value' => $submission->data($name),
                'props' => $props
            ];
        },
    ],
    'controls' => [
        'frcaptcha' => function ($node) {
            $props = Prop::filterByPrefix($node->props, 'control_');
            $name = 'frc-captcha-solution';

            return ['name' => $name, 'props' => $props];
        },
    ],
    'validation' => function ($control, Validator $validator) {
        $siteKey = $control['props']['site_key'] ?? '';
        $secretKey = $control['props']['secret_key'] ?? '';

        if (!$siteKey) {
            throw new FormConfigurationException('Missing Site Key', 'Friendly Captcha Configuration');
        }

        if (!$secretKey) {
            throw new FormConfigurationException('Missing Secret Key', 'Friendly Captcha Configuration');
        }

        $validator->setName('Captcha');
        $validator->callback(function ($value) use ($control, $validator, $siteKey, $secretKey) {
            /** @var HttpClientInterface $client */
            $client = app(HttpClientInterface::class);

            $endpoint = $control['props']['endpoint'] ?? 'global';
            $errorMessage = $control['props']['error_message'] ?? '';

            $endpoints = [
                'global' => 'https://api.friendlycaptcha.com/api/v1/siteverify',
                'eu' => 'https://eu-api.friendlycaptcha.eu/api/v1/siteverify',
            ];

            try {
                /** @var Response $response */
                $response = $client->post($endpoints[$endpoint], [
                    'secret' => $secretKey,
                    'sitekey' => $siteKey,
                    'solution' => $value,
                ]);

                // Check HTTP status
                if ($response->getStatusCode() !== 200) {
                    throw new Exception('Friendly Captcha API returned status ' . $response->getStatusCode());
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
    'submission' => function ($control, FormSubmissionRequest $submission, FormSubmissionResponse $response) {
        $controlName = 'frc-captcha-solution';

        // remove from data, it's not used
        $data = $submission->data();
        unset($data[$controlName]);
        $submission->setData($data);
    },
    'fields' => [
        'control_site_key' => [
            'label' => 'Site Key',
            'type' => 'yooessentials-secret',
            'encrypted' => true,
            'togglable' => true
        ],
        'control_secret_key' => [
            'label' => 'Secret Key',
            'type' => 'yooessentials-secret',
            'encrypted' => true,
            'togglable' => true
        ],
        'control_endpoint' => [
            'label' => 'Endpoint',
            'description' => 'Choose the primary endpoint for the puzzles and verification requests. Note that this feature requires a FriendlyCaptcha premium plan and be specifically enabled in the Dashboard Application configuration.',
            'source' => true,
            'type' => 'select',
            'options' => [
                'Global' => 'global',
                'EU' => 'eu'
            ]
        ],
        'control_theme' => [
            'label' => 'Theme',
            'type' => 'select',
            'description' => 'Choose the widget interface theme.',
            'options' => [
                'Light' => '',
                'Dark' => 'dark'
            ]
        ],
        'control_language' => [
            'label' => 'Language',
            'description' => 'Define the widget interface language. If left empty, defaults to the visitor\'s browser language preference. For an updated list of supported languages, see <a href="https://developer.friendlycaptcha.com/docs/v1/sdk/#data-lang-attribute" target="_blank">FriendlyCaptcha Supported Languages</a>.',
            'source' => true,
            'type' => 'data-list',
            'options' => [
                'English' => 'en',
                'French' => 'fr',
                'German' => 'de',
                'Italian' => 'it',
                'Dutch' => 'nl',
                'Portuguese' => 'pt',
                'Spanish' => 'es',
                'Catalan' => 'ca',
                'Danish' => 'da',
                'Japanese' => 'ja',
                'Russian' => 'ru',
                'Swedish' => 'sv',
                'Greek' => 'el',
                'Ukrainian' => 'uk',
                'Bulgarian' => 'bg',
                'Czech' => 'cs',
                'Slovak' => 'sk',
                'Norwegian' => 'no',
                'Finnish' => 'fi',
                'Latvian' => 'lv',
                'Lithuanian' => 'lt',
                'Polish' => 'pl',
                'Estonian' => 'et',
                'Croatian' => 'hr',
                'Serbian' => 'sr',
                'Slovenian' => 'sl',
                'Hungarian' => 'hu',
                'Romanian' => 'ro'
            ]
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
                            'description' => 'Set the Site and Secret keys obtained from <a href="https://app.friendlycaptcha.eu/dashboard" target="_blank">Friendly Captcha Dashboard</a>.',
                            'name' => '_captcha_keys',
                            'type' => 'grid',
                            'width' => '1-2',
                            'fields' => [
                                'control_site_key',
                                'control_secret_key'
                            ]
                        ],
                        'control_endpoint',
                        'control_theme',
                        'control_language',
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
    ]
];
