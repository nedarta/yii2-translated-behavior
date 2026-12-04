<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\models;

use yii\di\Instance;
use yii\caching\CacheInterface;
use yii\caching\TagDependency;

/**
 * Class LangCache
 * @package nedarta\translate\models
 */
class LangCache extends Lang
{
    /**
     * @var string
     */
    public static $cacheKey = 'LangCache::cacheKey';
    /**
     * @var string|array<string, mixed>|CacheInterface
     */
    public $cache = 'cache';

    /**
     * @return CacheInterface
     */
    public function getCache(): CacheInterface
    {
        return Instance::ensure($this->cache, CacheInterface::class);
    }

    /**
     * @inheritdoc
     */
    public function afterDelete(): void
    {
        parent::afterDelete();
        $this->invalidateCache();
    }

    /**
     * @inheritdoc
     * @param bool $insert
     * @param array<string, mixed> $changedAttributes
     */
    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);
        if (!empty($changedAttributes)) {
            $this->invalidateCache();
        }
    }

    /**
     * Invalidate cache for all cached lists
     */
    public function invalidateCache(): void
    {
        TagDependency::invalidate($this->getCache(), static::$cacheKey);
    }

    /**
     * @return TagDependency
     */
    public static function getDependency(): TagDependency
    {
        return new TagDependency(['tags' => static::$cacheKey]);
    }

    /**
     * @param bool $active default false
     * @return array<string, string>
     */
    public static function getList(bool $active = false): array
    {
        return static::getDb()->cache(function() use ($active) {
            return parent::getList($active);
        }, null, static::getDependency());
    }

    /**
     * @param bool $active default true
     * @return array<string, string>
     */
    public static function getLocaleList(bool $active = true): array
    {
        return static::getDb()->cache(function() use ($active) {
            return parent::getLocaleList($active);
        }, null, static::getDependency());
    }
}