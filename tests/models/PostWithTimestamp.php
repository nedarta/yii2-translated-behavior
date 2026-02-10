<?php

namespace tests\models;

use yii\behaviors\TimestampBehavior;
use nedarta\translate\TranslatedBehavior;

class PostWithTimestamp extends Post
{
    public function behaviors()
    {
        return [
            [
                'class' => TranslatedBehavior::class,
                'translateRelation' => 'postLangs',
                'translateAttributes' => [
                    'titleLang' => 'title',
                    'description',
                ],
                'updateOwnerAttributes' => ['updated_at'],
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => false,
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }
}
