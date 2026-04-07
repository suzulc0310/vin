<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var int $test_id */

$this->title = 'Результаты теста';
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['tests/index']];
$this->params['breadcrumbs'][] = ['label' => 'Результаты', 'url' => ['index', 'test_id' => $test_id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
<div class="results-index d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить результат', ['create', 'test_id' => $test_id], ['class' => 'btn btn-success']) ?>
        <?= Html::a('Назад к тестам', ['tests/index'], ['class' => 'btn btn-default']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'result_title',
            //'result_description',
            'score',
            [
                'class' => 'yii\grid\ActionColumn',
                'urlCreator' => function ($action, $model, $key, $index) use ($test_id) {
                    if ($action === 'view') {
                        return Url::to(['view', 'result_id' => $model->result_id, 'test_id' => $test_id]);
                    }
                    if ($action === 'update') {
                        return Url::to(['update', 'result_id' => $model->result_id, 'test_id' => $test_id]);
                    }
                    if ($action === 'delete') {
                        return Url::to(['delete', 'result_id' => $model->result_id, 'test_id' => $test_id]);
                    }
                }
            ],
        ],
    ]); ?>
</div>
</section>