<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
$this->context->layout = 'logIn';
?>
<div id="page-flex-center">
<style>
.invalid-feedback {
    color: red
}

</style>
        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "<div><div>{label}\n{input}\n</div>{error}</div>",
            ],
            //'options' => ['style' => 'background-image: url("/img/veb2.png");'] 
        ]); ?>
        <div class="text-center mb-4">
            <h2 class="form">АВТОРИЗАЦИЯ</h2>
            <!--<a href="#">
                 <img src='' alt="Logo" width="200px" /> 
            </a>-->
        </div>
        <!-- инпут для логина -->
        <?= $form->field($model, 'login')->textInput(['autofocus' => true, 'class' => 'form']) ?>
        <!-- инпут для пароля -->
        <?= $form->field($model, 'password')->passwordInput(['class' => 'form']) ?>
        <!-- галочка "запомнить меня" -->
        <?= $form->field($model, 'rememberMe')->checkbox(['class' => 'form']) ?>

        <div class="form-group">
            <div class="row"> <!-- кнопки -->
                <a href="javascript:window.history.back();"><?= Html::Button('Назад', ['class' => 'btn', 'name' => 'login-button']) ?></a>
                    <?= Html::submitButton('Войти', ['class' => 'btn', 'name' => 'login-button']) ?>
                </div>
        </div>

<p>Нет аккаунта? <a href="/site/signup">Создать его</a></p>

        <?php ActiveForm::end(); ?>

</div>
