<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use function YOOtheme\app;
use YOOtheme\Arr;
use YOOtheme\File;
use YOOtheme\Path;
use YOOtheme\Str;
use YOOtheme\Url;
use YOOtheme\Http\Message\UploadedFile;
use ZOOlanders\YOOessentials\Util;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Form\Validation\Size;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Exceptions\ContainsAnyException;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Exceptions\RegexException;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Exceptions\ValidationException;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Factory;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Rules\Extension;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Rules\Mimetype;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;

return [
    'name' => 'yooessentials_form_upload',
    'title' => 'Upload',
    'group' => 'Essentials - Form',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form_upload/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form_upload/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'layout' => 'default',
        'button_style' => 'default',
        'button_icon_align' => 'left',
        'content' => 'Select File',
        'control_unique_filenames' => true,
        'control_id_inherit' => true
    ],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function (object $node, array $params) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $controlName = $node->controls->field['name'];
            $controlProps = $node->controls->field['props'];

            $fieldset = Util\Node::findClosestType($params, 'yooessentials_form_fieldset');

            if ($fieldset && !$fieldset->props['fields_show_label']) {
                $controlProps['label'] = '';
            }

            $node->control = (object) [
                'name' => $controlName,
                'id' => $controlProps['id'] ?? null,
                'errors' => $submission->validator()->errors($controlName) ?? [],
                'value' => $submission->data($controlName),
                'props' => $controlProps,
            ];

            $node->button = Util\Prop::filterByPrefix($node->props, 'button_');
        },
    ],
    'controls' => [
        'field' => function ($node) {
            $props = Util\Prop::filterByPrefix($node->props, 'control_');

            return ['props' => $props];
        },
    ],
    'validation' => function ($control, Validator $validator, FormSubmissionRequest $submission) {
        $props = $control['props'];
        $files = $submission->request()->getUploadedFile($control['name']);

        $mimeTypes = $props['mimetypes'] ?? '';
        $mimeTypes = array_filter(explode(',', str_replace(' ', '', $mimeTypes)));

        $extensions = $props['extensions'] ?? '';
        $extensions = array_filter(explode(',', str_replace([' ', '.'], '', $extensions)));

        /** @var UploadedFile $file */
        foreach (Arr::wrap($files) as $file) {
            if ($file->getError()) {
                continue;
            }

            try {
                if (count($mimeTypes) > 0) {
                    try {
                        $v = clone $validator;

                        $validations = array_map(fn ($type) => Validator::regex('#' . str_replace('*', '[a-z]*', $type) . '#'), $mimeTypes);

                        $fileMimeType = $file->getClientMediaType();

                        // Forcibly read it from disk to get the REAL mimetype, not the one
                        // from the extension of the file, see
                        // https://github.com/joolanders/yooessentials/issues/414
                        $tmpFilePath = $file->getStream()->getMetadata('uri');
                        if ($tmpFilePath) {
                            $finfo = new \finfo();
                            $storedFileMimeType = $finfo->file($tmpFilePath, \FILEINFO_MIME_TYPE);
                            if ($storedFileMimeType) {
                                $fileMimeType = $storedFileMimeType;
                            }
                        }

                        $v->anyOf(...$validations)->check($fileMimeType);
                    } catch (RegexException $e) {
                        throw Factory::getDefaultInstance()->exception(new Mimetype(implode(',', $mimeTypes)), $e->getId());
                    }
                }

                if (count($extensions) > 0) {
                    try {
                        $v = clone $validator;
                        $v->containsAny($extensions)->check($file->getClientFilename());
                    } catch (ContainsAnyException $e) {
                        throw Factory::getDefaultInstance()->exception(
                            new Extension(implode(',', $extensions)),
                            $e->getId()
                        );
                    }
                }

                $minSize = str_replace(' ', '', trim($props['min_filesize'] ?? ''));
                $maxSize = str_replace(' ', '', trim($props['max_filesize'] ?? ''));

                if ($minSize || $maxSize) {
                    try {
                        (new Size($minSize, $maxSize))->check($file);
                    } catch (ValidationException) {
                        throw Factory::getDefaultInstance()->exception(new Size($minSize, $maxSize), $validator->getName());
                    }
                }
            } catch (ValidationException $e) {
                throw $e;
            }
        }

        $required = $props['required'] ?? false;

        if ($required) {
            $v = clone $validator;
            $v->notOptional();

            foreach (Arr::wrap($files) as $file) {
                $v->notOptional()->check($file->getClientFilename());
            }
        }

        return $validator;
    },
    'submission' => function ($control, FormSubmissionRequest $submission, FormSubmissionResponse $response) {
        $props = $control['props'];
        $path = trim($props['upload_path'] ?? '');
        $controlName = $control['name'];
        $uniqueFilenames = $props['unique_filenames'] ?? true;
        $overrideFilename = trim($props['upload_filename'] ?? '');
        $errorTmpl = 'File Submission Error: %s';
        $childDir = app()->config->get('theme.childDir');

        try {
            if (!$path || Url::isValid($path)) {
                throw new \RuntimeException('Destination path is missing or is invalid.');
            }

            if (!Str::startsWith($path, '~') && !Str::startsWith($path, '/')) {
                $path = "~/$path";
            }

            // when using child theme the base path base must be resolved independently
            if (Str::startsWith($path, '~theme') && $childDir) {
                $path = Path::join($childDir, str_replace('~theme', '', $path));
            } else {
                $path = Path::resolve($path);
            }

            // resolve path tags
            $path = $submission->parseTags($path);

            if (@File::makeDir($path, 0777, true) === false) {
                throw new \RuntimeException('Destination path is not reachable.');
            }
        } catch (\Throwable $e) {
            return $response->withConfigurationError(
                'File Upload Configuration Error',
                sprintf("Configuration error for field '%s': %s", $controlName, $e->getMessage())
            );
        }

        // Fix php converting spaces and dots into underscores
        // @see https://www.php.net/manual/en/language.variables.external.php
        $phpControlName = str_replace('.', '_', str_replace(' ', '_', $controlName));
        $files = Arr::wrap($submission->request()->getUploadedFile($phpControlName));

        // Try to use the normal control name, php is weird
        if (count($files) <= 0 && $phpControlName !== $controlName) {
            $files = Arr::wrap($submission->request()->getUploadedFile($controlName));
        }

        /** @var UploadedFile $file */
        foreach ($files as $i => $file) {
            if (!$file instanceof UploadedFile || $file->getError()) {
                continue;
            }

            $filename = $file->getClientFilename();

            if (!empty($overrideFilename)) {
                $extension = File::getExtension($filename);
                $filename = "$overrideFilename.$extension";
            }

            $destination = "$path/$filename";

            if ($uniqueFilenames) {
                $destination = Util\File::getUniqueFilepath($destination);
            }

            try {
                $file->moveTo(Path::get($destination));

                // Override submission data
                $data = $submission->data();
                $relative = Path::relative('~', $destination);

                if ($props['multiple'] ?? false) {
                    $data[$controlName][$i] = $relative;
                } else {
                    $data[$controlName] = $relative;
                }

                $submission->setData($data);
            } catch (\Throwable $e) {
                $response->withError(sprintf($errorTmpl, $e->getMessage()), 'File Submission Error');

                break;
            }
        }
    },
    'fields' => [
        'layout' => [
            'label' => 'Display',
            'text' => 'Choose the output layout.',
            'type' => 'select',
            'options' => [
                'Button & Input' => 'default',
                'Button' => 'button',
                'Link' => 'link',
                'Native' => 'native'
            ]
        ],
        'content' => [
            'label' => 'Text',
            'description' => 'Set the text that will be rendered in the Button or Link.',
            'show' => 'layout !== \'native\''
        ],
        'control_upload_path' => [
            'label' => 'Upload To',
            'description' => 'Set the path to the local folder where the submitted files will be uploaded to. Use the <code>~/</code> prefix to reference the site root, <code>~theme/cache</code> as a temporal folder if files don\'t need to be persisted, or an absolute path from the server root to store the files outside the public domain, which is recommended.',
            'type' => 'link',
            'source' => true
        ],
        'control_upload_filename' => [
            'label' => 'Filename',
            'description' => 'Optionally overwrite the name of the submitted file.',
            'source' => true
        ],
        'control_multiple' => [
            'label' => 'Multiple',
            'text' => 'Allow multiple uploads',
            'type' => 'checkbox'
        ],
        'control_unique_filenames' => [
            'label' => 'Unique Filenames',
            'text' => 'Avoid filename collisions',
            'type' => 'checkbox'
        ],
        'control_mimetypes' => [
            'label' => 'MimeTypes',
            'description' => 'Comma-separated list of allowed mimetypes, e.g: <code>image/png</code>, <code>video/*</code>.',
            'source' => true,
            'attrs' => [
                'placeholder' => 'Any MimeType'
            ]
        ],
        'control_extensions' => [
            'label' => 'Extensions',
            'description' => 'Comma-separated list of allowed extensions, e.g: <code>png</code>, <code>jpg</code>, <code>gif</code>.',
            'source' => true,
            'attrs' => [
                'placeholder' => 'Any Extension'
            ]
        ],
        'control_min_filesize' => [
            'source' => true,
            'attrs' => [
                'placeholder' => 'Min Size'
            ]
        ],
        'control_max_filesize' => [
            'source' => true,
            'attrs' => [
                'placeholder' => 'Max Size'
            ]
        ],
        'button_size' => [
            'label' => 'Size',
            'type' => 'select',
            'options' => [
                'Small' => 'small',
                'Default' => '',
                'Large' => 'large'
            ]
        ],
        'button_fullwidth' => [
            'type' => 'checkbox',
            'label' => 'Fullwidth',
            'text' => 'Expand width.'
        ],
        'button_style' => [
            'label' => 'Style',
            'description' => 'Set the button style.',
            'type' => 'select',
            'options' => [
                'Default' => 'default',
                'Primary' => 'primary',
                'Secondary' => 'secondary',
                'Danger' => 'danger',
                'Text' => 'text',
                'Link' => '',
                'Link Muted' => 'link-muted',
                'Link Text' => 'link-text'
            ]
        ],
        'control_attrs' => '${yooessentials.form.fields.control_attrs}',
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_label' => '${yooessentials.form.fields.control_label}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'button_icon' => '${yooessentials.form.fields.control_icon}',
        'button_icon_align' => '${yooessentials.form.fields.control_icon_align}',
        'control_icon' => '${yooessentials.form.fields.control_icon}',
        'control_icon_align' => '${yooessentials.form.fields.control_icon_align}',
        'control_required' => '${yooessentials.form.fields.control_required}',
        'control_error_message' => '${yooessentials.form.fields.control_error_message}',
        'control_size' => '${yooessentials.form.fields.control_size}',
        'control_width' => '${yooessentials.form.fields.control_width}',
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
        'transform' => '${builder.transform}',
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
                        'control_name',
                        'control_upload_path',
                        'control_upload_filename',
                        'control_required',
                        'control_mimetypes',
                        'control_extensions',
                        [
                            'label' => 'Min/Max File Size',
                            'description' => 'The min and/or max allowed file size in B, KB, MB, GB, TB, PB, EB, ZB and YB units, e.g. 10MB.',
                            'name' => '_file_size',
                            'type' => 'grid',
                            'width' => '1-2',
                            'fields' => [
                                'control_min_filesize',
                                'control_max_filesize'
                            ]
                        ],
                        'control_error_message'
                    ]
                ],
                [
                    'title' => 'Field',
                    'fields' => [
                        'control_label',
                        'control_id',
                        'control_id_inherit',
                        'control_attrs'
                    ]
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'Field',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'control_multiple',
                                'control_unique_filenames'
                            ]
                        ],
                        [
                            'label' => 'Display',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'layout',
                                'content'
                            ]
                        ],
                        [
                            'label' => 'Input',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'control_size',
                                'control_width',
                                'control_icon',
                                'control_icon_align'
                            ],
                            'show' => 'layout === \'default\''
                        ],
                        [
                            'label' => 'Button',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'button_fullwidth',
                                'button_style',
                                'button_size',
                                'button_icon',
                                'button_icon_align'
                            ],
                            'show' => 'layout === \'default\' || layout === \'button\''
                        ],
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
