<?php

namespace app\models;

use Yii;
/**
 * This is the model class for table "tests".
 *
 * @property int $test_id айди
 * @property string|null $test_title имя теста
 * @property string|null $test_description описание
 *
 * @property Questions[] $questions
 * @property Results[] $results
 */
class Tests extends \yii\db\ActiveRecord implements \yii\web\IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tests';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['test_title', 'test_description'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'test_id' => 'Test ID',
            'test_title' => 'Название теста',
            'test_description' => 'Описание теста',
        ];
    }

    /**
     * Gets query for [[Questions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuestions()
    {
        return $this->hasMany(Questions::class, ['test_id' => 'test_id']);
    }

    /**
     * Gets query for [[Results]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Results::class, ['test_id' => 'test_id']);
    }

    public static function findIdentity($test_id)
    {
        return static::findOne($test_id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->test_id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return null;
    }
    public static function findByTestname($test_title)
    {
        return Tests::findone(['test_title' => $test_title]);
    }
}
