<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Results $model */

$this->title = $model->result_title;
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['tests/index']];
$this->params['breadcrumbs'][] = ['label' => 'Результаты', 'url' => ['index', 'test_id' => $test_id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<section>
<div class="results-view d-flex flex-column justify-content-center align-items-center">

    <h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Редактировать'), ['update', 'result_id' => $model->result_id, 'test_id' => $test_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Удалить'), ['delete', 'result_id' => $model->result_id], [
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
            //'result_id',
            'result_title',
            [
                'attribute' => 'result_description',
                'format' => 'html',
                'value' => function($model) {
                    return $model->result_description;
                }
            ],
            //'test_id',
            'score',
        ],
    ]) ?>

</div>
</section>