<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Answers $model */
/** @var yii\widgets\ActiveForm $form */
?>
<div class="answers-form ">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'answer_title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'points')->textInput(['type' => 'number']) ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Сохранить'), ['class' => 'btn btn-success mt-3']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>