<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "comments".
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $body
 *
 * @property Users $user
 */
class Comments extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'comments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id'], 'integer'],
            [['body'], 'string'],
            //[['user_id'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'Имя пользователя',
            'body' => 'Комментарий',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function getUserFio()
    {
        return $this->user ? $this->user->fio : null;
    }
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Устанавливаем user_id текущего пользователя
            if ($this->isNewRecord) {
                $this->user_id = Yii::$app->user->id; // Получаем ID текущего пользователя
            }
            return true;
        }
        return false;
    }
}
