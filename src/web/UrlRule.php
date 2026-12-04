<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\web;

/**
 * Class UrlRule
 * @package nedarta\translate\web
 */
class UrlRule extends \yii\web\UrlRule
{
    use LanguageUrlTrait;

    /**
     * @inheritdoc
     * @param array<string, mixed> $params
     */
    public function createUrl($manager, $route, $params): bool|string
    {
        $params = $this->checkLanguageParams($params);
        return parent::createUrl($manager, $route, $params);
    }
}