<?php

use app\models\Questions;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $test_id integer */

$this->title = 'Вопросы теста';
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['tests/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
<div class="questions-index d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить вопрос', ['create', 'test_id' => $test_id], [
    'class' => 'btn btn-success',
    'data' => [
        'method' => 'post',
        'params' => ['test_id' => $test_id],
    ],
]) ?>
        <?= Html::a('Назад к тестам', ['tests/index'], ['class' => 'btn btn-default']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],
            'question_title',
            'question_description',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete} {answers}',
                'buttons' => [
                    'answers' => function ($url, $model, $key) {
                        return Html::a(
                            '<span class="fas fa-info-circle"></span>',
                            ['answers/index', 'question_id' => $model->question_id],
                            ['title' => 'Ответы']
                        );
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::to(['view', 'question_id' => $model->question_id]);
                    }
                    if ($action === 'update') {
                        return Url::to(['update', 'question_id' => $model->question_id]);
                    }
                    if ($action === 'delete') {
                        return Url::to(['delete', 'question_id' => $model->question_id]);
                    }
                }
            ],
        ],
        'pager' => [
            'options' => ['class' => 'pagination justify-content-center'],
            'linkOptions' => ['class' => 'page-link'],
            'firstPageCssClass' => 'page-item',
            'lastPageCssClass' => 'page-item',
            'prevPageCssClass' => 'page-item',
            'nextPageCssClass' => 'page-item',
            'pageCssClass' => 'page-item',
            'activePageCssClass' => 'active',
            'disabledPageCssClass' => 'disabled',
        ],
    ]); ?>
</div>
</section>