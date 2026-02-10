<?php

namespace tests;

use tests\models\PostWithTimestamp;

class TimestampTest extends DatabaseTestCase
{
    public function testUpdatedAt()
    {
        $model = new PostWithTimestamp([
            'titleLang' => 'title',
            'description' => 'description',
            'status_id' => 1
        ]);

        $this->assertTrue($model->save(false));
        $initialUpdatedAt = $model->updated_at;
        $this->assertNotEmpty($initialUpdatedAt);

        // Wait a bit to ensure timestamp changes
        sleep(1);

        $model = PostWithTimestamp::findOne($model->id);
        $model->titleLang = 'new title';
        
        $this->assertTrue($model->save(false));
        
        $this->assertGreaterThan($initialUpdatedAt, $model->updated_at, 'updated_at should be updated when translation is changed');
    }
}
