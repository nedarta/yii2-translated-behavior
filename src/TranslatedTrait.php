<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate;

use yii\db\ActiveRecord;

/**
 * Class TranslatedTrait
 * @package nedarta\translate
 *
 * @mixin TranslatedBehavior
 */
trait TranslatedTrait
{
    public function transactions(): array
    {
        return [
            ActiveRecord::SCENARIO_DEFAULT => ActiveRecord::OP_ALL,
        ];
    }

    /**
     * @param string $language
     * @return bool
     */
    public function hasTranslate(string $language): bool
    {
        return isset($this['hasTranslate'][$language]);
    }

    /**
     * @param string $name the name of the attribute.
     * @param boolean $identical whether the comparison of new and old value is made for
     * identical values using `===`, defaults to `true`. Otherwise `==` is used for comparison.
     * @return boolean whether the attribute has been changed
     */
    public function isAttributeChanged($name, $identical = true): bool
    {
        if (parent::isAttributeChanged($name, $identical) === true) {
            return true;
        }
        $attributeName = $this->getTranslateAttributeName($name);
        if ($attributeName === null) {
            return false;
        }
        return $this->getTranslation()->isAttributeChanged($attributeName, $identical);
    }

    /**
     * Returns the old value of the specified attribute.
     * @param string $name the name of the attribute.
     * @return mixed the old attribute value. `null` if the attribute is not found.
     */
    public function getOldAttribute($name): mixed
    {
        $attributeName = $this->getTranslateAttributeName($name);
        if ($attributeName !== null) {
            return $this->getTranslation()->getOldAttribute($attributeName);
        }
        return parent::getOldAttribute($name);
    }

    /**
     * Returns the old attribute values.
     * @return array the old attribute values (name-value pairs).
     */
    public function getOldAttributes(): array
    {
        $attributes = parent::getOldAttributes();
        foreach ($this->getTranslateAttributes() as $name => $translateName) {
            $attributes[$name] = $this->getTranslation()->getOldAttribute($translateName);
        }
        return $attributes;
    }
}