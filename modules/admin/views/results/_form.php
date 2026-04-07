<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Results $model */
/** @var yii\widgets\ActiveForm $form */
?>
<style>
    label{
        margin: 1rem 0;
    }
</style>
<div class="results-form ">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'test_id')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'result_title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'result_description')->textarea(['maxlength' => true]) ?>

    <?= $form->field($model, 'score')->textInput([
    'placeholder' => 'Например: 5 или 10-20',
    'pattern' => '\d+(-\d+)?', // HTML5 валидация
    'title' => 'Используйте цифры и дефис для диапазона (например: 5 или 10-20)'
]) ?>
    <?php
        $js = <<<JS
        $('#result-score').on('input', function() {
            this.value = this.value.replace(/[^\d-]/g, '');
        });
        JS;
        $this->registerJs($js);
    ?>
    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Сохранить'), ['class' => 'btn btn-success my-3']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
