<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GoogleSheets\Type;

use YOOtheme\Str;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSource;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSourceInterface;
use ZOOlanders\YOOessentials\Source\HasDynamicFields;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

class GoogleSheetsSheetType extends GenericType implements HasSourceInterface
{
    use HasDynamicFields, HasSource;

    public const NAME = 'googleSheet';
    public const LABEL = 'Record';

    protected SourceInterface $source;

    public function __construct(SourceInterface $source)
    {
        $this->source = $source;
    }

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Record'], true);
    }

    public function config(): array
    {
        try {
            $fields = [];

            foreach ($this->source->headers() as $header) {
                $fields[self::encodeField($header)] = [
                    'type' => 'String',
                    'metadata' => [
                        'label' => self::labelField($header),
                        'fields' => [],
                    ],
                ];
            }

            return [
                'fields' => $fields,
                'metadata' => [
                    'type' => true,
                    'label' => $this->label(),
                ],
            ];
        } catch (\Throwable) {
            return [];
        }
    }
}
