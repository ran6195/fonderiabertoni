<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;
use ZOOlanders\YOOessentials\Source\Type\AbstractSourceType;
use ZOOlanders\YOOessentials\Source\Resolver\HasCacheTimes;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Integrations\Joomla\InteractsWithApi;
use ZOOlanders\YOOessentials\Integrations\Joomla\Api\JoomlaApiInterface;

class JoomlaApiSource extends AbstractSourceType implements SourceInterface, HasCacheTimes
{
    use CachesResolvedSourceData, InteractsWithApi;

    public Type\JoomlaTagType $tagType;
    public Type\JoomlaUserType $userType;
    public Type\JoomlaFieldsType $userFieldsType;
    public Type\JoomlaMediaType $mediaType;
    public Type\JoomlaArticleType $articleType;
    public Type\JoomlaFieldsType $articleFieldsType;
    public Type\JoomlaCategoryType $categoryType;
    public Type\JoomlaFieldsType $categoryFieldsType;
    public Type\JoomlaFieldChoiceType $fieldChoiceType;
    public Type\JoomlaFieldOsMapMarkerType $fieldOsMapMarkerType;

    public function types(): array
    {
        $this->tagType = new Type\JoomlaTagType($this);
        $this->userType = new Type\JoomlaUserType($this);
        $this->mediaType = new Type\JoomlaMediaType($this);
        $this->articleType = new Type\JoomlaArticleType($this);
        $this->categoryType = new Type\JoomlaCategoryType($this);
        $this->fieldChoiceType = new Type\JoomlaFieldChoiceType($this);
        $this->fieldOsMapMarkerType = new Type\JoomlaFieldOsMapMarkerType($this);

        // Fetch and construct field types with metadata
        $userFieldsMeta = $this->api()->list('fields/users');
        $articleFieldsMeta = $this->api()->list('fields/content/articles');
        $categoryFieldsMeta = $this->api()->list('fields/content/categories');

        // Build field types with subform support
        $userFieldTypes = (new Type\JoomlaFieldsType($this, 'UserFields', $userFieldsMeta))->types();
        $articleFieldTypes = (new Type\JoomlaFieldsType($this, 'ArticleFields', $articleFieldsMeta))->types();
        $categoryFieldTypes = (new Type\JoomlaFieldsType($this, 'CategoryFields', $categoryFieldsMeta))->types();

        // Capture parent field types by reference
        $this->userFieldsType = $userFieldTypes[0];
        $this->articleFieldsType = $articleFieldTypes[0];
        $this->categoryFieldsType = $categoryFieldTypes[0];

        return [
            $this->tagType,
            $this->userType,
            $this->mediaType,
            $this->articleType,
            $this->categoryType,
            $this->fieldChoiceType,
            $this->fieldOsMapMarkerType,
            new Type\JoomlaArticleQueryType($this),
            new Type\JoomlaArticlesQueryType($this),
            new Type\JoomlaCategoryQueryType($this),
            new Type\JoomlaCategoriesQueryType($this),
            new Type\JoomlaTagQueryType($this),
            new Type\JoomlaTagsQueryType($this),
            new Type\JoomlaUserQueryType($this),
            new Type\JoomlaUsersQueryType($this),
            ...$articleFieldTypes,
            ...$categoryFieldTypes,
            ...$userFieldTypes,
        ];
    }

    public static function getCacheKey(): string
    {
        return 'joomla-source';
    }

    public function defaultName(): string
    {
        return 'Joomla';
    }

    public function url(): ?string
    {
        return $this->config('url') ?: app()->config->get('yooessentials.siteUrl', '');
    }

    public function api(): ?JoomlaApiInterface
    {
        return $this->getApiInstance($this->url(), $this->config('auth'));
    }

    public function defaultCacheTime(): int
    {
        return $this->config('cache_default', HasCacheTimes::DEFAULT_CACHE_TIME);
    }

    public function minCacheTime(): int
    {
        return 0;
    }
}
