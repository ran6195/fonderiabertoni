<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;
use ZOOlanders\YOOessentials\Source\Type\AbstractSourceType;
use ZOOlanders\YOOessentials\Source\Resolver\HasCacheTimes;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Integrations\WordPress\InteractsWithApi;
use ZOOlanders\YOOessentials\Integrations\WordPress\Api\WordPressApiInterface;

class WordPressApiSource extends AbstractSourceType implements SourceInterface, HasCacheTimes
{
    use CachesResolvedSourceData, InteractsWithApi;

    public Type\WordPressTagType $tagType;
    public Type\WordPressPostType $postType;
    public Type\WordPressPageType $pageType;
    public Type\WordPressUserType $userType;
    public Type\WordPressMediaType $mediaType;
    public Type\WordPressCommentType $commentType;
    public Type\WordPressCategoryType $categoryType;
    public Type\WordPressPostFieldsType $postFieldsType;
    public Type\WordPressPageFieldsType $pageFieldsType;
    public Type\WordPressFieldLinkType $fieldLinkType;
    public Type\WordPressFieldGmapsType $fieldGmapsType;
    public Type\WordPressFieldValueType $fieldValueType;
    public Type\WordPressFieldChoiceType $fieldChoiceType;
    // public Type\WordPressWidgetType $widgetType;

    public function types(): array
    {
        $this->tagType = new Type\WordPressTagType($this);
        $this->postType = new Type\WordPressPostType($this);
        $this->pageType = new Type\WordPressPageType($this);
        $this->userType = new Type\WordPressUserType($this);
        $this->mediaType = new Type\WordPressMediaType($this);
        $this->commentType = new Type\WordPressCommentType($this);
        $this->categoryType = new Type\WordPressCategoryType($this);
        $this->postFieldsType = new Type\WordPressPostFieldsType($this);
        $this->pageFieldsType = new Type\WordPressPageFieldsType($this);
        $this->fieldLinkType = new Type\WordPressFieldLinkType();
        $this->fieldGmapsType = new Type\WordPressFieldGmapsType();
        $this->fieldValueType = new Type\WordPressFieldValueType();
        $this->fieldChoiceType = new Type\WordPressFieldChoiceType();
        // $this->widgetType = new Type\WordPressWidgetType;

        return [
            $this->tagType,
            $this->postType,
            $this->pageType,
            $this->userType,
            $this->mediaType,
            $this->commentType,
            $this->categoryType,
            $this->postFieldsType,
            $this->pageFieldsType,
            $this->fieldLinkType,
            $this->fieldGmapsType,
            $this->fieldValueType,
            $this->fieldChoiceType,
            // $this->widgetType,
            new Type\WordPressPostQueryType($this),
            new Type\WordPressPostsQueryType($this),
            new Type\WordPressPageQueryType($this),
            new Type\WordPressPagesQueryType($this),
            new Type\WordPressTagQueryType($this),
            new Type\WordPressTagsQueryType($this),
            new Type\WordPressCategoryQueryType($this),
            new Type\WordPressCategoriesQueryType($this),
            new Type\WordPressUserQueryType($this),
            new Type\WordPressUsersQueryType($this),
            new Type\WordPressCommentQueryType($this),
            new Type\WordPressCommentsQueryType($this),
            // new Type\WordPressMediaItemQueryType($this),
            // new Type\WordPressMediaItemsQueryType($this),
            // new Type\WordPressWidgetQueryType($this),
            // new Type\WordPressWidgetsQueryType($this),
        ];
    }

    public static function getCacheKey(): string
    {
        return 'wordpress-source';
    }

    public function defaultName(): string
    {
        return 'WordPress';
    }

    public function url(): ?string
    {
        return $this->config('url') ?: app()->config->get('yooessentials.siteUrl', '');
    }

    public function api(): ?WordPressApiInterface
    {
        return $this->getApiInstance($this->url(), $this->config('auth'));
    }

    public function defaultCacheTime(): int
    {
        return $this->config('cache_default', HasCacheTimes::DEFAULT_CACHE_TIME);
    }

    public function minCacheTime(): int
    {
        return HasCacheTimes::MIN_CACHE_TIME;
    }
}
