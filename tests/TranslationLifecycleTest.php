<?php

namespace tests;

use Yii;
use tests\models\Post;
use tests\models\PostLang;
use yii\db\IntegrityException;

/**
 * Regression tests for translation persistence lifecycle edge cases that the original test suite
 * does not cover: validation failures, read-only fallbacks, repeated saves, relation consistency and
 * database exceptions.
 */
class TranslationLifecycleTest extends DatabaseTestCase
{
    /**
     * @inheritdoc
     */
    protected function setUp(): void
    {
        parent::setUp();

        Yii::$app->language = Yii::$app->sourceLanguage;
        Yii::$container->set('nedarta\translate\TranslatedBehavior', []);
    }

    public function testOwnerValidationUsesTranslatedAttributes()
    {
        $model = new Post([
            'title' => 'Only the untranslated property',
            'description' => 'Description',
            'status_id' => 1,
        ]);

        $this->assertFalse($model->save());
        $this->assertTrue($model->hasErrors('titleLang'));
        $this->assertSame(2, (int)Post::find()->count());
    }

    public function testMissingTranslationFallsBackWithoutPersistingARow()
    {
        /** @var Post $model */
        $model = Post::findOne(1);
        Yii::$app->language = 'fr';

        $this->assertSame('title of the first post', $model->titleLang);
        $this->assertSame('description the first post', $model->description);
        $this->assertSame(0, $this->translationCount(1, 'fr'));
    }

    public function testInvalidTranslationIsNotStored()
    {
        /** @var Post $model */
        $model = Post::findOne(1);
        $original = PostLang::findOne(['post_id' => 1, 'lang_id' => 'ru']);
        $this->assertNotNull($original);

        $translation = $model->getTranslation('ru');
        $translation->title = '';
        $translation->description = '';

        $this->assertFalse($translation->save());
        $this->assertTrue($translation->hasErrors('title'));

        $stored = PostLang::findOne(['post_id' => 1, 'lang_id' => 'ru']);
        $this->assertSame($original->title, $stored->title);
        $this->assertSame($original->description, $stored->description);
    }

    public function testRepeatedSavesKeepOneTranslationRow()
    {
        /** @var Post $model */
        $model = Post::findOne(2);
        $model->titleLang = 'first title';
        $this->assertTrue($model->save(false));

        $model->titleLang = 'second title';
        $this->assertTrue($model->save(false));
        $this->assertTrue($model->save(false));

        $this->assertSame(1, $this->translationCount(2, 'en'));
        $this->assertSame('second title', PostLang::findOne(['post_id' => 2, 'lang_id' => 'en'])->title);
        $this->assertCount(1, $model->postLangs);
    }

    public function testRelationContainsOneEntryPerLanguageAfterSave()
    {
        $model = new Post([
            'titleLang' => 'New post',
            'description' => 'New description',
            'status_id' => 1,
        ]);

        $this->assertTrue($model->save(false));

        $this->assertSame(['en'], array_keys($model->postLangs));
        $this->assertSame('New post', $model->postLangs['en']->title);
    }

    public function testDuplicateTranslationKeyRaisesDatabaseException()
    {
        $translation = new PostLang([
            'post_id' => 1,
            'lang_id' => 'en',
            'title' => 'duplicate',
            'description' => 'duplicate',
        ]);

        $this->expectException(IntegrityException::class);

        $translation->save(false);
    }

    private function translationCount(int $postId, string $language): int
    {
        return (int)PostLang::find()
            ->where(['post_id' => $postId, 'lang_id' => $language])
            ->count();
    }
}
