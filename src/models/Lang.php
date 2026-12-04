<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\models;

use Yii;
use yii\db\ActiveRecord;
use nedarta\translate\LocaleHelperTrait;

/**
 * This is the model class for table "lang".
 *
 * @property string $id
 * @property string $locale
 * @property string $name
 * @property integer $status
 *
 * @property array<int, string> $statusList
 * @property string $statusName
 */
class Lang extends ActiveRecord
{
    use LocaleHelperTrait;

    const STATUS_DISABLE = 1;

    const STATUS_ACTIVE = 10;

    const PATTERN = '[a-z]{2}';

    /**
     * @inheritdoc
     */
    public static function tableName(): string
    {
        return '{{%lang}}';
    }

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['id'], 'trim'],
            [['id'], 'required'],
            [['id'], 'string', 'min' => 2, 'max' => 2],
            [['id'], 'match', 'pattern' => '/^' . self::PATTERN . '$/'],
            [['id'], 'unique'],

            [['name'], 'trim'],
            [['name'], 'required'],
            [['name'], 'string', 'max' => 32],
            [['name'], 'unique'],

            [['locale'], 'trim'],
            [['locale'], 'required'],
            [['locale'], 'string', 'max' => 8],

            [['status'], 'integer'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['status'], 'in', 'range' => array_keys($this->getStatusList())],

            [['id', 'status', 'locale'], function($attribute) {
                if ($this->isAttributeChanged($attribute, false) && $this->isSourceLanguage()) {
                    $this->addError($attribute, Yii::t('app', 'This field is not editable.'));
                }
            }],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'locale' => Yii::t('app', 'Locale'),
            'name' => Yii::t('app', 'Name'),
            'status' => Yii::t('app', 'Status'),
        ];
    }

    public function isSourceLanguage(): bool
    {
        return $this->getOldAttribute('id') == $this->getPrimaryLanguage(Yii::$app->sourceLanguage);
    }

    /**
     * @return string[]
     */
    public function getStatusList(): array
    {
        return [
            static::STATUS_ACTIVE => Yii::t('app', 'Active'),
            static::STATUS_DISABLE => Yii::t('app', 'Disable'),
        ];
    }

    /**
     * @return string|null
     */
    public function getStatusName(): ?string
    {
        return $this->getStatusList()[$this->status] ?? null;
    }

    /**
     * @param bool $active default false so it is most often used in backend
     * @return array<string, string>
     */
    public static function getList(bool $active = false): array
    {
        $query = static::find()
            ->select(['name', 'id'])
            ->orderBy('id')
            ->indexBy('id');

        if ($active === true) {
            $query->active();
        }

        return $query->column();
    }

    /**
     * @param bool $active default true so it is most often used in frontend
     * @return array<string, string>
     */
    public static function getLocaleList(bool $active = true): array
    {
        $query = static::find()
            ->select(['locale', 'id'])
            ->indexBy('id');

        if ($active === true) {
            $query->active();
        }

        return $query->column();
    }

    /**
     * @inheritdoc
     * @return LangQuery the active query used by this AR class.
     */
    public static function find(): LangQuery
    {
        return new LangQuery(static::class);
    }
}
