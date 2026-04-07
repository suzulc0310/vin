<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "results".
 *
 * @property int $result_id
 * @property string|null $result_title
 * @property string|null $result_description
 * @property int $test_id
 * @property int $score
 *
 * @property Tests $test
 */
class Results extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'results';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [
        [['test_id', 'score', 'result_title', 'result_description'], 'required'], // Убедитесь, что все обязательные поля указаны
        [['test_id'], 'integer'],
        [['result_description'], 'string'],
        [['score', 'result_title'], 'string', 'max' => 255],
        ['score', 'match', 'pattern' => '/^(\d+-\d+|\d+)$/'],
        ['score', 'validateScoreRange'],
        [['test_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tests::class, 'targetAttribute' => ['test_id' => 'test_id']],
    ];
}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'result_id' => 'Result ID',
            'result_title' => 'Результат',
            'result_description' => 'Расшифровка результата',
            'test_id' => 'Test ID',
            'score' => 'Ключ набранных баллов',
        ];
    }
    /**
     * Gets query for [[Test]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTest()
    {
        return $this->hasOne(Tests::class, ['test_id' => 'test_id']);
    }
public function validateScoreRange($attribute)
{
    if (strpos($this->$attribute, '-') !== false) {
        $parts = explode('-', $this->$attribute);
        if (count($parts) !== 2 || $parts[0] >= $parts[1]) {
            $this->addError($attribute, 'Некорректный диапазон. Используйте формат "меньшее-большее" (например: 5-20)');
        }
    }
}

    public static function getByScore($test_id, $score)
    {
        $results = static::findAll(['test_id' => $test_id]);
        
        foreach ($results as $result) {
            if (strpos($result->score, '-') !== false) {
                // Диапазон значений
                list($min, $max) = explode('-', $result->score);
                if ($score >= $min && $score <= $max) {
                    return $result;
                }
            } else {
                // Конкретное значение
                if ($score == $result->score) {
                    return $result;
                }
            }
        }
        
        return null;
    }
    public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        // Удаляем пробелы вокруг дефиса
        $this->score = preg_replace('/\s*-\s*/', '-', $this->score);
        return true;
    }
    return false;
}
public function getScoreParts()
{
    if (strpos($this->score, '-') !== false) {
        return explode('-', $this->score);
    }
    return [$this->score, $this->score];
}
}