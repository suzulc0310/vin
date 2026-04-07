<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Tests $model */

$this->title = $model->test_title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Тесты'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<section>
<div class="tests-view d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Обновить'), ['update', 'test_id' => $model->test_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Удалить'), ['delete', 'test_id' => $model->test_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Вы уверены, что хотите удалить?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'test_id',
            'test_title',
            [
                'attribute' => 'test_description',
                'format' => 'html',
                'value' => function($model) {
                    return $model->test_description;
                }
            ],
        ],
    ]) ?>

</div>
</section>