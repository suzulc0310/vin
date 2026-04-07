<?php

namespace app\models;

//class User extends ActiveRecord implements IdentityInterface{}

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $fio ФИО
 * @property string $email E-Mail
 * @property string $login Логин
 * @property string $password Пароль
 * @property int|null $role Роль (0 - Администратор, 1 - Пользователь)
 * @property string|null $photo Аватарка
 */
class Users extends \yii\db\ActiveRecord implements \yii\web\IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fio', 'email', 'login', 'password'], 'required'],
            [['role'], 'integer'],
            [['fio', 'email', 'login', 'photo'], 'string', 'max' => 255],
            [['password'], 'string', 'max' => 60],
            [['email'], 'unique'],
            [['login'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fio' => 'ФИО',
            'email' => 'Электронная почта',
            'login' => 'Логин',
            'password' => 'Пароль',
            'role' => 'Уровень доступа',
            'photo' => 'Фото профиля',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return self::findOne($id);
    }

/**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return null;
    }

     /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return true;
        //return $this->authKey === $authKey;
    }

    public static function findByUsername($login)
    {
        return self::find()->where(['login' => $login])->one();
    }

    public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        if ($this->isNewRecord || !empty($this->password)) {
            $this->password = Yii::$app->security->generatePasswordHash($this->password);
        } else {
            unset($this->password);
        }
        return true;
    }
    return false;
}

    public function validatePassword($password) {
        return Yii::$app->getSecurity()->validatePassword($password, $this->password);
    } 
}
