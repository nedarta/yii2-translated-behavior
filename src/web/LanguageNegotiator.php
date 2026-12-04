<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate\web;

use yii\filters\ContentNegotiator;
use nedarta\translate\models\Lang;

/**
 * Class LanguageNegotiator
 * @package nedarta\translate\web
 *
 * @extends ContentNegotiator<\yii\base\Component>
 */
class LanguageNegotiator extends ContentNegotiator
{
    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();
        if (empty($this->languages)) {
            $this->languages = Lang::getLocaleList();
        }
    }
}
