<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Tests $model */

$this->title = Yii::t('app', 'Новый тест');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Тесты'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tests-create d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>