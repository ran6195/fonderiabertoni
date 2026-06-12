<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Source\Type;

use YOOtheme\Builder\Source;
use ZOOlanders\YOOessentials\Form\Form;

class FormQueryType
{
    public static function register(Source $source, Form $form): void
    {
        $source->objectType(FormFileType::NAME, FormFileType::config());
        $source->objectType(FormOptionType::NAME, FormOptionType::config());
        $source->objectType(FormType::NAME, FormType::config($form->controls()));

        $source->queryType(self::config());
    }

    public static function config(): array
    {
        return [
            'fields' => [
                'yooessentials_form_query' => [
                    'type' => FormType::NAME,
                    'metadata' => [
                        'group' => 'Submission',
                        'label' => FormType::LABEL,
                        'description' => 'Form submission source',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolve',
                    ],
                ],
            ],
        ];
    }

    public static function resolve($data)
    {
        return $data['submissionData'] ?? null;
    }
}
