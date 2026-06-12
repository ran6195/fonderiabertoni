<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use function YOOtheme\trans;
use YOOtheme\Str;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSource;
use ZOOlanders\YOOessentials\Source\GraphQL\HasSourceInterface;

class WordPressPostType extends GenericType implements HasSourceInterface
{
    use HasSource;

    public const LABEL = 'Post';

    public function __construct(SourceInterface $source)
    {
        $this->source = $source;
    }

    public function name(): string
    {
        return Str::camelCase([$this->source->queryName(), 'Post'], true);
    }

    public function config(): array
    {
        $fields = $this->fields();

        return [
            'fields' => $fields,
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
        ];
    }

    protected function fields(): array
    {
        return [
            'title' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Title'),
                    'filters' => ['limit', 'preserve'],
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveTitle',
                ],
            ],
            'slug' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Slug'),
                ],
            ],
            'type' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Type'),
                ],
            ],
            'link' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('URL'),
                ],
            ],
            'status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Status'),
                ],
            ],
            'comment_status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Comment Status'),
                ],
            ],
            'ping_status' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Ping Status')
                ],
            ],
            'sticky' => [
                'type' => 'Boolean',
                'metadata' => [
                    'label' => trans('Sticky'),
                ],
            ],
            'format' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Format')
                ],
            ],
            'excerpt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Excerpt'),
                    'filters' => ['limit', 'preserve'],
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveExcerpt',
                ],
            ],
            'content' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Content'),
                    'filters' => ['limit', 'preserve'],
                ],
                'extensions' => [
                    'call' => __CLASS__ . '::resolveContent',
                ],
            ],
            'date' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Published'),
                    'filters' => ['date'],
                ],
            ],
            'date_gmt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Published (GMT)'),
                    'filters' => ['date'],
                ],
            ],
            'modified' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Modified'),
                    'filters' => ['date'],
                ],
            ],
            'modified_gmt' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('Modified (GMT)'),
                    'filters' => ['date'],
                ],
            ],
            'featured_media' => [
                'type' => $this->source->mediaType->name(),
                'metadata' => [
                    'label' => trans('Featured Media')
                ],
            ],
            'author' => [
                'type' => $this->source->userType->name(),
                'metadata' => [
                    'label' => trans('Author'),
                ],
            ],
            'tags' => [
                'type' => ['listOf' => $this->source->tagType->name()],
                'metadata' => [
                    'label' => trans('Tags'),
                ],
            ],
            'categories' => [
                'type' => ['listOf' => $this->source->categoryType->name()],
                'metadata' => [
                    'label' => trans('Categories'),
                ],
            ],
            'id' => [
                'type' => 'String',
                'metadata' => [
                    'label' => trans('ID'),
                ],
            ],
            'field' => [
                'type' => $this->source->postFieldsType->name(),
                'extensions' => [
                    'call' => __CLASS__ . '::resolveFields',
                ],
            ],
        ];
    }

    public static function resolveTitle(array $post): string
    {
        return $post['title']['rendered'] ?? '';
    }

    public static function resolveExcerpt(array $post): string
    {
        return $post['excerpt']['rendered'] ?? '';
    }

    public static function resolveContent(array $post): string
    {
        return $post['content']['rendered'] ?? '';
    }

    public static function resolveFields(array $post): array
    {
        return $post['acf'] ?? [];
    }
}
