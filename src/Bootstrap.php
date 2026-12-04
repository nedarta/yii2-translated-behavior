<?php
/**
 * @link https://github.com/nedarta/yii2-translated-behavior
 * @copyright Copyright (c) 2015 nedarta!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate;

use Yii;
use yii\base\BootstrapInterface;
use yii\base\Event;
use yii\base\Controller;
use nedarta\translate\web\LanguageNegotiator;

/**
 * Class Bootstrap
 * @package nedarta\translate
 */
class Bootstrap implements BootstrapInterface
{
    /**
     * @inheritdoc
     */
    public function bootstrap($app): void
    {
        Event::on(Controller::class, Controller::EVENT_BEFORE_ACTION, function ($event) {
            /** @var LanguageNegotiator $negotiator */
            $negotiator = Yii::createObject([
                'class' => LanguageNegotiator::class,
            ]);
            /** @var \yii\base\ActionEvent<\yii\base\Action<\yii\base\Controller<\yii\base\Module>>> $event */
            $negotiator->attach($event->action);
            $negotiator->negotiate();
        });
    }
}
