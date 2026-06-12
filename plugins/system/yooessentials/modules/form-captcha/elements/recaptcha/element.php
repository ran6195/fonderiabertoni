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
    'name' => 'yooessentials_form_recaptcha',
    'title' => 'reCAPTCHA',
    'group' => 'Essentials - Form - Captcha',
    'icon' => '${url:~yooessentials_url/modules/form-captcha/elements/recaptcha/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form-captcha/elements/recaptcha/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'control_type' => 'v2-checkbox',
        'recaptcha_version' => 'v2',
        'control_theme' => 'light',
        'control_size' => 'normal',
        'control_action' => 'yoothemepro_form_submit',
        'control_badge_position' => 'bottomright',
        'control_threshold' => '0.5'
    ],
    'placeholder' => [],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $name = $node->controls->recaptcha['name'];
            $props = $node->controls->recaptcha['props'];

            $node->control = (object) [
                'name' => $name,
                'errors' => $submission->validator()->errors($name) ?? [],
                'value' => $submission->data($name),
                'props' => $props
            ];
        },
    ],
    'controls' => [
        'recaptcha' => function ($node) {
            $props = Prop::filterByPrefix($node->props, 'control_');
            $name = 'g-recaptcha-response';

            return ['name' => $name, 'props' => $props];
        },
    ],
    'validation' => function ($control, Validator $validator) {
        $sitekey = $control['props']['site_key'] ?? '';
        $secretkey = $control['props']['secret_key'] ?? '';

        if (!$sitekey) {
            throw new FormConfigurationException('Missing Site Key', 'reCAPTCHA Configuration');
        }

        if (!$secretkey) {
            throw new FormConfigurationException('Missing Secret Key', 'reCAPTCHA Configuration');
        }

        $validator->setName('Captcha');
        $validator->callback(function ($value) use ($control, $validator, $secretkey) {
            /** @var HttpClientInterface $client */
            $client = app(HttpClientInterface::class);

            $action = $control['props']['action'] ?? '';
            $errorMessage = $control['props']['error_message'] ?? '';

            try {
                /** @var Response $response */
                $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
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

            $type = $control['props']['type'] ?? '';

            // v3 action support
            if ($type === 'v3' && $action && $action !== ($reply['action'] ?? '')) {
                return false;
            }

            // v3 score support
            $threshold = (float) ($control['props']['threshold'] ?? 0.5);
            $score = $reply['score'] ?? 0;

            if ($type === 'v3' && $score < $threshold) {
                return false;
            }

            return true;
        });

        return $validator;
    },
    'submission' => function ($control, FormSubmissionRequest $submission) {
        // Remove from data, it's not used
        $data = $submission->data();

        $controlName = 'g-recaptcha-response';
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
        'control_type' => [
            'label' => 'Type',
            'type' => 'select',
            'description' => 'Choose the reCAPTCHA type to use. If changed make sure to update the Site and Secret keys.',
            'options' => [
                'reCAPTCHA v3' => 'v3',
                'reCAPTCHA v2' => [
                    '"I\'m not a robot" Checkbox' => 'v2-checkbox',
                    'Invisible reCAPTCHA badge' => 'v2-invisible'
                ]
            ]
        ],
        'control_action' => [
            'label' => 'Action',
            'description' => 'The action name for the captcha request. May only contain alphanumeric characters and slashes.',
            'show' => 'control_type === \'v3\''
        ],
        'control_theme' => [
            'label' => 'Theme',
            'type' => 'select',
            'description' => 'Choose the widget interface theme.',
            'options' => [
                'Light' => 'light',
                'Dark' => 'dark'
            ],
            'show' => 'control_type !== \'v3\''
        ],
        'control_badge_position' => [
            'label' => 'Position',
            'type' => 'select',
            'description' => 'Reposition the reCAPTCHA badge. \'inline\' lets you position it with CSS.',
            'options' => [
                'Bottom Right' => 'bottomright',
                'Bottom Left' => 'bottomleft',
                'Inline' => 'inline'
            ],
            'show' => 'control_type === \'v2-invisible\''
        ],
        'control_size' => [
            'label' => 'Size',
            'type' => 'select',
            'description' => 'Choose the widget interface size.',
            'options' => [
                'Normal' => 'normal',
                'Compact' => 'compact'
            ],
            'show' => 'control_type === \'v2-checkbox\''
        ],
        'control_lang' => [
            'label' => 'Language',
            'source' => true,
            'description' => 'Define the widget interface language. If left empty, defaults to the visitor\'s browser language preference. For an updated list of supported languages, see <a href="https://cloud.google.com/recaptcha/docs/language" target="_blank">reCAPTCHA Supported Languages</a>.',
            'show' => 'control_type === \'v2-checkbox\'',
            'type' => 'data-list',
            'options' => [
                'Afrikaans' => 'af',
                'Amharic' => 'am',
                'Arabic' => 'ar',
                'Azerbaijani' => 'az',
                'Bulgarian' => 'bg',
                'Bengali' => 'bn',
                'Catalan' => 'ca',
                'Czech' => 'cs',
                'Danish' => 'da',
                'German' => 'de',
                'German (Austria)' => 'de-AT',
                'German (Switzerland)' => 'de-CH',
                'Greek' => 'el',
                'English' => 'en',
                'English (UK)' => 'en-GB',
                'Spanish' => 'es',
                'Spanish (Latin America)' => 'es-419',
                'Estonian' => 'et',
                'Basque' => 'eu',
                'Persian' => 'fa',
                'Finnish' => 'fi',
                'Filipino' => 'fil',
                'French' => 'fr',
                'French (Canada)' => 'fr-CA',
                'Galician' => 'gl',
                'Gujarati' => 'gu',
                'Hebrew' => 'he',
                'Hindi' => 'hi',
                'Croatian' => 'hr',
                'Hungarian' => 'hu',
                'Armenian' => 'hy',
                'Indonesian' => 'id',
                'Icelandic' => 'is',
                'Italian' => 'it',
                'Japanese' => 'ja',
                'Georgian' => 'ka',
                'Kazakh' => 'kk',
                'Khmer' => 'km',
                'Kannada' => 'kn',
                'Korean' => 'ko',
                'Kyrgyz' => 'ky',
                'Lao' => 'lo',
                'Lithuanian' => 'lt',
                'Latvian' => 'lv',
                'Macedonian' => 'mk',
                'Malayalam' => 'ml',
                'Mongolian' => 'mn',
                'Marathi' => 'mr',
                'Malay' => 'ms',
                'Burmese' => 'my',
                'Nepali' => 'ne',
                'Dutch' => 'nl',
                'Norwegian' => 'no',
                'Punjabi' => 'pa',
                'Polish' => 'pl',
                'Portuguese' => 'pt',
                'Portuguese (Brazil)' => 'pt-BR',
                'Portuguese (Portugal)' => 'pt-PT',
                'Romanian' => 'ro',
                'Russian' => 'ru',
                'Sinhala' => 'si',
                'Slovak' => 'sk',
                'Slovenian' => 'sl',
                'Serbian' => 'sr',
                'Swedish' => 'sv',
                'Swahili' => 'sw',
                'Tamil' => 'ta',
                'Telugu' => 'te',
                'Thai' => 'th',
                'Turkish' => 'tr',
                'Ukrainian' => 'uk',
                'Urdu' => 'ur',
                'Uzbek' => 'uz',
                'Vietnamese' => 'vi',
                'Chinese (Simplified)' => 'zh-CN',
                'Chinese (Hong Kong)' => 'zh-HK',
                'Chinese (Traditional)' => 'zh-TW',
                'Zulu' => 'zu',
            ]
        ],
        'control_label' => [
            'label' => '${yooessentials.form.fields.control_label.label}',
            'description' => '${yooessentials.form.fields.control_label.description}',
            'show' => 'control_type === \'v2-checkbox\' || control_type === \'v2-invisible\'',
            'enable' => 'control_type === \'v2-checkbox\' || control_badge_position === \'inline\''
        ],
        'control_threshold' => [
            'label' => 'Score Threshold',
            'description' => 'reCAPTCHA v3 scores run from 0.0 (bot) to 1.0 (human). This is the threshold <b>below</b> which consider the submitter a bot.',
            'show' => 'control_type === \'v3\''
        ],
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
                        'control_type',
                        [
                            'description' => 'Set the Site and Secret keys obtained from <a href="https://www.google.com/recaptcha/admin" target="_blank">reCAPTCHA Dashboard</a>.',
                            'name' => '_recaptcha_keys',
                            'type' => 'grid',
                            'width' => '1-2',
                            'fields' => [
                                'control_site_key',
                                'control_secret_key'
                            ]
                        ],
                        'control_badge_position',
                        'control_theme',
                        'control_size',
                        'control_lang',
                        'control_threshold',
                        'control_action',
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
