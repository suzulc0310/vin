<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "answers".
 *
 * @property int $answer_id
 * @property string|null $answer_title
 * @property int $question_id
 * @property int $points
 *
 * @property Questions $question
 */
class Answers extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'answers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
       return [
        [['answer_title', 'points', 'question_id'], 'required'],
        [['question_id', 'points'], 'integer'],
        [['answer_title'], 'string', 'max' => 255],
    ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'answer_id' => 'Answer ID',
            'answer_title' => 'Ответ',
            'question_id' => 'Question ID',
            'points' => 'Кол-во баллов',
        ];
    }

    /**
     * Gets query for [[Question]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQuestion()
    {
        return $this->hasOne(Questions::class, ['question_id' => 'question_id']);
    }
}
