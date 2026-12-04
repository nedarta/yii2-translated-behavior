<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\web;

use Yii;
use nedarta\translate\LocaleHelperTrait;

/**
 * Class LanguageUrlTrait
 * @package nedarta\translate\web
 *
 * @property string $language
 */
trait LanguageUrlTrait
{
    use LocaleHelperTrait;
    /**
     * @var string
     */
    public $languageParam = '_lang';
    /**
     * @var string|null set this language if exist in url params. If not set, it will use the value of
     * [[\yii\base\Application::language]].
     */
    private ?string $_language = null;

    /**
     * @return string
     */
    public function getLanguage(): string
    {
        if ($this->_language === null) {
            $this->setLanguage(Yii::$app->language);
        }
        return $this->_language;
    }

    /**
     * @param string $locale
     */
    public function setLanguage(string $locale): void
    {
        $this->_language = $this->getPrimaryLanguage($locale);
    }

    /**
     * @param array<string, mixed>|string $params
     * @return array<string, mixed>|string
     */
    public function checkLanguageParams(mixed $params): mixed
    {
        if (is_array($params) && empty($params[$this->languageParam])) {
            $params[$this->languageParam] = $this->getLanguage();
        }
        return $params;
    }
}