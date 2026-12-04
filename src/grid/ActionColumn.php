<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\grid;

use yii\helpers\Html;
use yii\helpers\Url;

/**
 * Class ActionColumn
 * @package nedarta\translate\grid
 */
class ActionColumn extends \yii\grid\ActionColumn
{
    /** @var string */
    public $header = 'Translate';
    /** @var string */
    public $template = '';
    /** @var array<string, string> */
    public $languages = [];
    /** @var string */
    public $languageAttribute = 'lang_id';
    /** @var bool */
    public $ajax = false;
    /** @var string */
    public $buttonTextTemplate = '<span class="glyphicon glyphicon-pencil"></span> {lang}';
    /** @var string */
    public $successTranslateButtonClass = 'btn-info';
    /** @var string */
    public $notTranslateButtonClass = 'btn-default';
    /** @var array<string, mixed> */
    public $buttonOptions = [
        'class' => 'btn btn-xs',
    ];

    /**
     * @inheritdoc
     */
    protected function initDefaultButtons(): void
    {
        foreach ($this->languages as $lang_id => $lang) {
            $name = "update-{$lang_id}";
            $this->template .= ' {' . $name . '}';
            if (!isset($this->buttons[$name])) {
                $this->buttons[$name] = function($_url, $model, $key) use ($lang, $lang_id) {
                    /** @var \yii\db\ActiveRecord $model */
                    $params = is_array($key) ? $key : ['id' => (string) $key];
                    $params[$this->languageAttribute] = $lang_id;
                    $params[0] = $this->controller ? $this->controller . '/update' : 'update';

                    $url = Url::toRoute($params);

                    $title = "Edit {$lang} version";
                    $options = array_merge([
                        'title' => $title,
                        'aria-label' => $title,
                        'data-pjax' => '0',
                    ], $this->buttonOptions);

                    // The column is used with models that use TranslatedTrait; the trait provides
                    // hasTranslate().
                    $color = call_user_func([$model, 'hasTranslate'], $lang_id) ?
                        $this->successTranslateButtonClass :
                        $this->notTranslateButtonClass;
                    Html::addCssClass($options, $color);

                    $text = str_replace('{lang}', $lang, $this->buttonTextTemplate);
                    if ($this->ajax) {
                        $options['data-href'] = $url;
                        return Html::button($text, $options);
                    }
                    return Html::a($text, $url, $options);
                };
            }
        }
    }
} 