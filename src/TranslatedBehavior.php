<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate;

use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * Class TranslatedBehavior
 * @package nedarta\translate\TranslatedBehavior
 *
 * ================ Example use ================
 * public function behaviors()
 * {
 *     return [
 *         [
 *             'class' => TranslatedBehavior::class,
 *             'translateRelation' => 'postLangs',
 *             'translateAttributes' => ['titleLang', 'description'],
 *             'updateOwnerAttributes' => ['updated_at'],
 *         ],
 *     ];
 * }
 *
 * @property ActiveRecord[] $currentTranslate
 * @property array<string, mixed> $hasTranslate
 * @property ActiveRecord $translation
 * @property ActiveRecord $owner
 */
class TranslatedBehavior extends BaseTranslatedBehavior
{
    /**
     * @var string the translations relation name
     */
    public string $translateRelation;
    /**
     * @var string the translations model language attribute name
     */
    public string $languageAttribute = 'lang_id';
    /**
     * @var string[] list of owner attributes to be changed when translation is changed.
     * This is useful to trigger TimestampBehavior on the owner model.
     * For example: ['updated_at']
     */
    public array $updateOwnerAttributes = [];

    /**
     * @inheritdoc
     * @return array<string, string>
     */
    public function events(): array
    {
        return [
            ActiveRecord::EVENT_BEFORE_DELETE => 'eventBeforeDelete',
            ActiveRecord::EVENT_AFTER_INSERT => 'eventAfterSave',
            ActiveRecord::EVENT_AFTER_UPDATE => 'eventAfterSave',
        ];
    }

    public function eventAfterSave(): void
    {
        $this->owner->link($this->translateRelation, $this->getTranslation());
        // link() appends to an already populated relation, which duplicates the translation next to
        // its language key; re-index the relation so it stays keyed by language.
        $this->setTranslateRelations($this->getTranslateRelations());
    }

    public function eventBeforeDelete(): void
    {
        $this->owner->unlinkAll($this->translateRelation, true);
    }

    /**
     * Returns the translation model for the specified language.
     * @param string|null $language
     * @return ActiveRecord
     */
    public function getTranslation(?string $language = null): ActiveRecord
    {
        $language = $language ?: $this->getLanguage();

        $translations = $this->getTranslateRelations();
        if (isset($translations[$language])) {
            $translation = $translations[$language];
            if (is_array($translation)) {
                $class = $this->getRelation()->modelClass;
                /** @var ActiveRecord $model */
                $model = new $class();
                $model->setAttributes($translation, false);
                $model->setIsNewRecord(false);
                $translations[$language] = $model;
                $this->setTranslateRelations($translations);
                return $model;
            }
            return $translation;
        }

        $sourceLanguage = $this->getSourceLanguage();
        $attributes = isset($translations[$sourceLanguage]) ?
            ArrayHelper::toArray($translations[$sourceLanguage]) : [];

        $translations[$language] = $this->createTranslation($language, $attributes);

        $this->setTranslateRelations($translations);

        return $translations[$language];
    }

    /**
     * @return array<string, ActiveRecord|array<string, mixed>>
     */
    protected function getTranslateRelations(): array
    {
        if ($this->owner->isRelationPopulated($this->translateRelation)) {
            $translations = ArrayHelper::index($this->owner->__get($this->translateRelation), $this->languageAttribute);
            $this->setTranslateRelations($translations);
        } else {
            $this->setTranslateRelations($this->owner['currentTranslate']);
        }
        return (array)$this->owner->__get($this->translateRelation);
    }

    /**
     * @param array<string, ActiveRecord|array<string, mixed>> $models
     */
    protected function setTranslateRelations(array $models): void
    {
        $this->owner->populateRelation($this->translateRelation, $models);
    }

    /**
     * @param string $language
     * @param array<string, mixed> $attributes
     * @return ActiveRecord
     */
    protected function createTranslation(string $language, array $attributes = []): ActiveRecord
    {
        $class = $this->getRelation()->modelClass;
        /** @var ActiveRecord $model */
        $model = new $class();
        $attributes[$this->languageAttribute] = $language;
        $model->setAttributes($attributes, false);
        return $model;
    }

    /**
     * @return \yii\db\ActiveQuery<ActiveRecord>
     */
    protected function getRelation(): \yii\db\ActiveQuery
    {
        /** @var \yii\db\ActiveQuery<ActiveRecord> $relation */
        $relation = $this->owner->getRelation($this->translateRelation);
        if ($relation->multiple === false) {
            throw new InvalidConfigException("{$this->translateRelation} must have a one-to-many relationship ->hasMany()");
        }
        return $relation;
    }

    /**
     * @inheritdoc
     */
    public function canGetProperty($name, $checkVars = true): bool
    {
        return $this->isAttribute($name) ||
            parent::canGetProperty($name, $checkVars) ||
            $this->getTranslation()->canGetProperty($name, $checkVars);
    }

    /**
     * @inheritdoc
     */
    public function canSetProperty($name, $checkVars = true): bool
    {
        return $this->isAttribute($name) ||
            parent::canSetProperty($name, $checkVars) ||
            $this->getTranslation()->canSetProperty($name, $checkVars);
    }

    /**
     * @inheritdoc
     */
    public function __get($name): mixed
    {
        $getter = 'get' . $name;
        if (method_exists($this, $getter)) {
            return $this->$getter();
        }
        $name = $this->getTranslateAttributeName($name) ?: $name;
        return $this->getTranslation()[$name];
    }

    /**
     * @inheritdoc
     */
    public function __set($name, $value): void
    {
        $setter = 'set' . $name;
        if (method_exists($this, $setter)) {
            $this->$setter($value);
        } else {
            $name = $this->getTranslateAttributeName($name) ?: $name;
            $translation = $this->getTranslation();
            if ($translation->hasAttribute($name)) {
                $oldValue = $translation->getAttribute($name);
                $translation->setAttribute($name, $value);

                if ($this->owner->getIsNewRecord() === false &&
                    $translation->getIsNewRecord() === false &&
                    (string)$oldValue !== (string)$value
                ) {
                    foreach ($this->updateOwnerAttributes as $attribute) {
                        if ($this->owner->hasAttribute($attribute)) {
                            $this->owner->markAttributeDirty($attribute);
                        }
                    }
                }
            } else {
                $translation->$name = $value;
            }
        }
    }

    /**
     * Returns a value indicating whether a method is defined.
     *
     * The default implementation is a call to php function `method_exists()`.
     * You may override this method when you implemented the php magic method `__call()`.
     * @param string $name the method name
     * @return boolean whether the method is defined
     */
    public function hasMethod($name): bool
    {
        return parent::hasMethod($name) || $this->getTranslation()->hasMethod($name);
    }

    /**
     * Calls the named method which is not a class method.
     *
     * Do not call this method directly as it is a PHP magic method that
     * will be implicitly called when an unknown method is being invoked.
     * @param string $name the method name
     * @param array<int, mixed> $params method parameters
     * @return mixed the method return value
     */
    public function __call($name, $params): mixed
    {
        return call_user_func_array([$this->getTranslation(), $name], $params);
    }

    /**
     * @return bool
     */
    public function isTranslated(): bool
    {
        return $this->isSourceLanguage() === false && $this->getTranslation()->getIsNewRecord() === false;
    }

    /**
     * This read only relations designed for method $this->hasTranslate()
     * @return \yii\db\ActiveQuery<array<string, mixed>>
     */
    public function getHasTranslate(): \yii\db\ActiveQuery
    {
        $relations = $this->getRelation();
        $select = array_keys($relations->link);
        $select[] = $this->languageAttribute;

        return $relations
            ->select($select)
            ->indexBy($this->languageAttribute)
            ->asArray();
    }

    /**
     * @return \yii\db\ActiveQuery<array<string, mixed>>
     */
    public function getCurrentTranslate(): \yii\db\ActiveQuery
    {
        $langList = [$this->getLanguage(), $this->getSourceLanguage()];
        $langList = array_unique($langList);

        $query = $this->getRelation();
        /** @var class-string<ActiveRecord> $class */
        $class = $query->modelClass;
        $table = $class::tableName();

        return $query
            ->onCondition([$table . '.' . $this->languageAttribute => $langList])
            ->indexBy($this->languageAttribute)
            ->asArray();
    }
}
