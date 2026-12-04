<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate;

use Yii;
use yii\base\Behavior;

/**
 * Class BaseTranslatedBehavior
 * @package nedarta\translate
 *
 * @extends Behavior<\yii\base\Component>
 *
 * @property array<string, string> $translateAttributes
 * @property string $language
 * @property string $sourceLanguage
 */
class BaseTranslatedBehavior extends Behavior
{
    use LocaleHelperTrait;
    /**
     * @var string|null the current translate language. If not set, it will use the value of
     * [[\yii\base\Application::language]].
     */
    private ?string $language = null;
    /**
     * @var string|null the language that the original messages are in. If not set, it will use the value of
     * [[\yii\base\Application::sourceLanguage]].
     */
    private ?string $sourceLanguage = null;
    /**
     * @var array<string, string> virtual attribute name => translation table column
     */
    private array $attributes = [];

    /**
     * @return string
     */
    public function getLanguage(): string
    {
        if (empty($this->language)) {
            $this->setLanguage(Yii::$app->language);
        }
        return $this->language;
    }

    /**
     * @param string $locale
     */
    public function setLanguage(string $locale): void
    {
        $this->language = $this->getPrimaryLanguage($locale);
    }

    /**
     * @return string
     */
    public function getSourceLanguage(): string
    {
        if (empty($this->sourceLanguage)) {
            $this->setSourceLanguage(Yii::$app->sourceLanguage);
        }
        return $this->sourceLanguage;
    }

    /**
     * @param string $locale
     */
    public function setSourceLanguage(string $locale): void
    {
        $this->sourceLanguage = $this->getPrimaryLanguage($locale);
    }

    /**
     * @return array<string, string>
     */
    public function getTranslateAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * @param array<int|string, string> $attributes the list of translateAttributes to be translated
     */
    public function setTranslateAttributes(array $attributes): void
    {
        $this->attributes = [];
        foreach ($attributes as $key => $value) {
            $key = is_int($key) ? $value : $key;
            $this->attributes[$key] = $value;
        }
    }

    /**
     * @param string $name
     * @return bool
     */
    protected function isAttribute(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    /**
     * @param string $name
     * @return string|null
     */
    public function getTranslateAttributeName(string $name): ?string
    {
        return $this->isAttribute($name) ? $this->attributes[$name] : null;
    }

    /**
     * @return bool
     */
    public function isSourceLanguage(): bool
    {
        return $this->getLanguage() === $this->getSourceLanguage();
    }
}