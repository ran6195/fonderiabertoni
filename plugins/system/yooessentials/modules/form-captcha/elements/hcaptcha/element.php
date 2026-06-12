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
    'name' => 'yooessentials_form_hcaptcha',
    'title' => 'hCaptcha',
    'group' => 'Essentials - Form - Captcha',
    'icon' => '${url:~yooessentials_url/modules/form-captcha/elements/hcaptcha/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form-captcha/elements/hcaptcha/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'control_type' => 'checkbox',
        'control_theme' => 'light',
        'control_size' => 'normal',
        'control_threshold' => '0.5',
        'control_compliance' => 'This site is protected by hCaptcha and its <a href="https://hcaptcha.com/privacy">Privacy Policy</a> and <a href="https://hcaptcha.com/terms">Terms of Service</a> apply.'
    ],
    'placeholder' => [],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $name = $node->controls->hcaptcha['name'];
            $props = $node->controls->hcaptcha['props'];

            $node->control = (object) [
                'name' => $name,
                'errors' => $submission->validator()->errors($name) ?? [],
                'value' => $submission->data($name),
                'props' => $props,
            ];
        },
    ],
    'controls' => [
        'hcaptcha' => function ($node) {
            $props = Prop::filterByPrefix($node->props, 'control_');
            $name = 'h-captcha-response';

            return ['name' => $name, 'props' => $props];
        },
    ],
    'validation' => function ($control, Validator $validator) {
        $sitekey = $control['props']['site_key'] ?? '';
        $secretkey = $control['props']['secret_key'] ?? '';

        if (!$sitekey) {
            throw new FormConfigurationException('Missing Site Key', 'hCaptcha Configuration');
        }

        if (!$secretkey) {
            throw new FormConfigurationException('Missing Secret Key', 'hCaptcha Configuration');
        }

        $validator->setName('Captcha');
        $validator->callback(function ($value) use ($control, $validator, $secretkey) {
            /** @var HttpClientInterface $client */
            $client = app(HttpClientInterface::class);

            $errorMessage = $control['props']['error_message'] ?? '';

            try {
                /** @var Response $response */
                $response = $client->post('https://hcaptcha.com/siteverify', [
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

            // Score threshold check (Enterprise only)
            // Higher score = more bot-like (0.0 = human, 1.0 = bot)
            // Fail validation if score is at or above threshold
            $threshold = (float) ($control['props']['threshold'] ?? 0.5);
            $score = $reply['score'] ?? null;

            if ($score !== null && $score >= $threshold) {
                return false;
            }

            return true;
        });

        return $validator;
    },
    'submission' => function ($control, FormSubmissionRequest $submission, FormSubmissionResponse $response) {
        $controlName = 'h-captcha-response';

        // Remove from data, it's not used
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
        'control_type' => [
            'label' => 'Type',
            'type' => 'select',
            'description' => 'Choose between showing a checkbox widget or keep it invisible.',
            'options' => [
                'Checkbox' => 'checkbox',
                'Invisible' => 'invisible'
            ]
        ],
        'control_theme' => [
            'label' => 'Theme',
            'type' => 'select',
            'description' => 'Choose the widget interface theme.',
            'options' => [
                'Light' => 'light',
                'Dark' => 'dark'
            ],
            'show' => 'control_type === \'checkbox\''
        ],
        'control_size' => [
            'label' => 'Size',
            'type' => 'select',
            'description' => 'Choose the widget interface size.',
            'options' => [
                'Normal' => 'normal',
                'Compact' => 'compact'
            ],
            'show' => 'control_type === \'checkbox\''
        ],
        'control_language' => [
            'label' => 'Language',
            'description' => 'Define the widget interface language. If left empty, defaults to the visitor\'s browser language preference. For an updated list of supported languages, see <a href="https://docs.hcaptcha.com/languages" target="_blank">hCaptcha Supported Languages</a>.',
            'source' => true,
            'type' => 'data-list',
            'show' => 'control_type === \'checkbox\'',
            'options' => [
                'Afrikaans' => 'af',
                'Albanian' => 'sq',
                'Amharic' => 'am',
                'Arabic' => 'ar',
                'Armenian' => 'hy',
                'Azerbaijani' => 'az',
                'Basque' => 'eu',
                'Belarusian' => 'be',
                'Bengali' => 'bn',
                'Bulgarian' => 'bg',
                'Bosnian' => 'bs',
                'Burmese' => 'my',
                'Catalan' => 'ca',
                'Cebuano' => 'ceb',
                'Chinese' => 'zh',
                'Chinese Simplified' => 'zh-CN',
                'Chinese Traditional' => 'zh-TW',
                'Corsican' => 'co',
                'Croatian' => 'hr',
                'Czech' => 'cs',
                'Danish' => 'da',
                'Dutch' => 'nl',
                'English' => 'en',
                'Esperanto' => 'eo',
                'Estonian' => 'et',
                'Farsi' => 'fa',
                'Finnish' => 'fi',
                'French' => 'fr',
                'Frisian' => 'fy',
                'Gaelic' => 'gd',
                'Galician' => 'gl',
                'Georgian' => 'ka',
                'German' => 'de',
                'Greek' => 'el',
                'Gujarati' => 'gu',
                'Haitian' => 'ht',
                'Hausa' => 'ha',
                'Hawaiian' => 'haw',
                'Hebrew' => 'he',
                'Hindi' => 'hi',
                'Hmong' => 'hmn',
                'Hungarian' => 'hu',
                'Icelandic' => 'is',
                'Igbo' => 'ig',
                'Indonesian' => 'id',
                'Irish' => 'ga',
                'Italian' => 'it',
                'Japanese' => 'ja',
                'Javanese' => 'jw',
                'Kannada' => 'kn',
                'Kazakh' => 'kk',
                'Khmer' => 'km',
                'Kinyarwanda' => 'rw',
                'Kyrgyz' => 'ky',
                'Korean' => 'ko',
                'Kurdish' => 'ku',
                'Lao' => 'lo',
                'Latin' => 'la',
                'Latvian' => 'lv',
                'Lithuanian' => 'lt',
                'Luxembourgish' => 'lb',
                'Macedonian' => 'mk',
                'Malagasy' => 'mg',
                'Malay' => 'ms',
                'Malayalam' => 'ml',
                'Maltese' => 'mt',
                'Maori' => 'mi',
                'Marathi' => 'mr',
                'Mongolian' => 'mn',
                'Montenegrin (as Bosnian)' => 'me',
                'Nepali' => 'ne',
                'Norwegian' => 'no',
                'Nyanja' => 'ny',
                'Odia' => 'or',
                'Persian' => 'fa',
                'Polish' => 'pl',
                'Portuguese' => 'pt',
                'Pashto' => 'ps',
                'Punjabi' => 'pa',
                'Romanian' => 'ro',
                'Russian' => 'ru',
                'Samoan' => 'sm',
                'Shona' => 'sn',
                'Sindhi' => 'sd',
                'Sinhalese' => 'si',
                'Serbian' => 'sr',
                'Slovak' => 'sk',
                'Slovenian' => 'sl',
                'Somali' => 'so',
                'Southern Sotho' => 'st',
                'Spanish' => 'es',
                'Sundanese' => 'su',
                'Swahili' => 'sw',
                'Swedish' => 'sv',
                'Tagalog' => 'tl',
                'Tajik' => 'tg',
                'Tamil' => 'ta',
                'Tatar' => 'tt',
                'Telugu' => 'te',
                'Thai' => 'th',
                'Turkish' => 'tr',
                'Turkmen' => 'tk',
                'Uyghur' => 'ug',
                'Ukrainian' => 'uk',
                'Urdu' => 'ur',
                'Uzbek' => 'uz',
                'Vietnamese' => 'vi',
                'Welsh' => 'cy',
                'Xhosa' => 'xh',
                'Yiddish' => 'yi',
                'Yoruba' => 'yo',
                'Zulu' => 'zu'
            ]
        ],
        'control_threshold' => [
            'label' => 'Score Threshold (Enterprise only)',
            'description' => 'The threshold <b>over</b> which to consider the submitter a bot, from 0.0 (no risk) to 1.0 (confirmed threat).'
        ],
        'control_compliance' => [
            'label' => 'Compliance',
            'description' => 'A legally required text to comply with online privacy laws. Make sure it links to hCaptcha <a href="https://hcaptcha.com/privacy" target="_blank">Privacy Policy</a> and <a href="https://hcaptcha.com/terms" target="_blank">Terms of Service</a>.',
            'show' => 'control_type === \'invisible\''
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
                            'description' => 'Set the Site and Secret keys obtained from <a href="https://dashboard.hcaptcha.com" target="_blank">hCaptcha Dashboard</a>.',
                            'name' => '_captcha_keys',
                            'type' => 'grid',
                            'width' => '1-2',
                            'fields' => [
                                'control_site_key',
                                'control_secret_key',
                            ]
                        ],
                        'control_type',
                        'control_theme',
                        'control_size',
                        'control_language',
                        'control_compliance',
                        'control_threshold',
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
