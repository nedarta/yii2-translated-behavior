<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\web;

/**
 * Class UrlManager
 * @package nedarta\translate\web
 */
class UrlManager extends \yii\web\UrlManager
{
    use LanguageUrlTrait;

    /**
     * @inheritdoc
     * @param array<string, mixed>|string $params
     */
    public function createUrl($params): string
    {
        $params = $this->checkLanguageParams($params);
        return parent::createUrl($params);
    }
}