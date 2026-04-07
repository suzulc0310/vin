<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Lessons $model */

$this->title = Yii::t('app', 'Обновить статью: {name}', [
    'name' => $model->title,
]);
?>
<section>
<?php
$this->params['breadcrumbs'][] = ['label' => 'Панель администратора', 'url' => '/admin'];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Статьи'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Редактировать');
?>
<div class="lessons-update">


    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
    </section>