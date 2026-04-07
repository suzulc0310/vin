<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Tests $model */

$this->title = Yii::t('app', 'Редактировать тест: {name}', [
    'name' => $model->test_title,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Тесты'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->test_title, 'url' => ['view', 'test_id' => $model->test_id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Редактировать');
?>
<section>
<div class="tests-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>