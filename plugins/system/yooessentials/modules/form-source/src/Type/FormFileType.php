<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Source\Type;

use YOOtheme\File;
use YOOtheme\Path;

class FormFileType
{
    public const NAME = 'YooessentialsFormFile';
    public const LABEL = 'File';

    public static function config(): array
    {
        return [
            'fields' => [
                'value' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Path',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolvePath'
                    ],
                ],
                'name' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Name',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveName'
                    ],
                ],
                'size' => [
                    'type' => 'Int',
                    'metadata' => [
                        'label' => 'Size',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveSize'
                    ],
                ],
                'mimeType' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'MIME Type',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveMimeType'
                    ],
                ],
                'extension' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Extension',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveExtension'
                    ],
                ],
                'checksum' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Checksum',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveChecksum'
                    ],
                ],
            ],
            'metadata' => [
                'type' => true,
                'label' => self::LABEL
            ],
        ];
    }

    public static function resolvePath(string $file): ?string
    {
        return $file;
    }

    public static function resolveName(string $file): ?string
    {
        return basename($file, Path::extname($file));
    }

    public static function resolveSize(string $file): ?int
    {
        return File::getSize($file);
    }

    public static function resolveMimeType(string $file): ?string
    {
        return File::getMimetype($file);
    }

    public static function resolveExtension(string $file): ?string
    {
        return File::getExtension($file);
    }

    public static function resolveChecksum(string $file): ?string
    {
        return hash_file('sha256', $file);
    }
}
