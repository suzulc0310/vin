<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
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
        ]) ?>
<div class="text-center mb-4">        
<h2 class="form">РЕГИСТРАЦИЯ</h2>
</div>
<?= $form->field($model, 'email')->textInput(['autofocus' => true, 'class' => 'form'])?>
<?= $form->field($model, 'fio') ->textInput(['class' => 'form'])?>
<?= $form->field($model, 'username') ->textInput(['class' => 'form'])?>
<?= $form->field($model, 'password')->passwordInput(['class' => 'form']) ?>
<div class="form-group">
    <div class="row">
        <a href="javascript:window.history.back();"><?= Html::Button('Назад', ['class' => 'btn', 'name' => 'login-button']) ?></a>
        <?= Html::submitButton('Регистрация', ['class' => 'btn btn-success']) ?>
    </div>
</div>
<p>Есть аккаунт?<a href="/site/login">Войти</a></p>
</div>
<?php ActiveForm::end() ?>