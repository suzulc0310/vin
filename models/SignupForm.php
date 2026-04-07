<?php
namespace app\models;
use yii\base\Model;

class SignupForm extends Model{
    
    public $email;
    public $fio;
    public $username;
    public $password;
    
    public function rules() {
        return [
            [['fio','email','username', 'password'], 'required'],
            ['email', 'email']
        ];
    }
    
    public function attributeLabels() {
        return [
            'email' => 'Почта',
            'fio' => 'ФИО',
            'username' => 'Логин',
            'password' => 'Пароль',
            
        ];
    }
    
    


}