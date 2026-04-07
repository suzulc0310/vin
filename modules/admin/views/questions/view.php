<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Questions $model */

$this->title = $model->question_title;
$this->params['breadcrumbs'] = [
    ['label' => Yii::t('app', 'Тесты'), 'url' => ['tests/index']],
    ['label' => Yii::t('app', 'Вопросы'), 'url' => ['index', 'test_id' => $model->test_id]],
    $this->title,
];
?>
<section>
<div class="questions-view d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Редактировать'), ['update', 'question_id' => $model->question_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Удалить'), ['delete', 'question_id' => $model->question_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Вы действительно хотите удалить?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'question_id',
            'question_title',
            'question_description',
            //'test_id',
        ],
    ]) ?>

</div>
</section>