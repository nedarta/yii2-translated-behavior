<?php

namespace tests;

use nedarta\translate\web\LanguageNegotiator;
use nedarta\translate\models\Lang;

class LanguageNegotiatorTest extends DatabaseTestCase
{
    public function testInit()
    {
        $negotiator = new LanguageNegotiator();
        $negotiator->init();

        $expected = [
            'en' => 'en',
            'ru' => 'ru',
        ];

        $this->assertEquals($expected, $negotiator->languages);
    }

    public function testCustomLanguages()
    {
        $negotiator = new LanguageNegotiator([
            'languages' => ['en-US', 'lv-LV']
        ]);
        $negotiator->init();

        $expected = ['en-US', 'lv-LV'];
        $this->assertEquals($expected, $negotiator->languages);
    }
}
