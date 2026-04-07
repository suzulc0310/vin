<?php

use app\models\Tests;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = Yii::t('app', 'Тесты');
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
<div class="tests-index d-flex flex-column justify-content-center align-items-center">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Создать тест'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],
            'test_title',
            [
                'attribute' => 'test_description',
                'format' => 'html',
                'value' => function($model) {
                    return $model->test_description;
                }
            ],
            
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {update} {delete} {questions}',
                'buttons' => [
                    'questions' => function ($url, $model, $key) {
                        return Html::a(
                            '<span class="fas fa-info-circle"></span>',
                            ['questions/index', 'test_id' => $model->test_id],
                            ['title' => 'Вопросы теста']
                        );
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::to(['view', 'test_id' => $model->test_id]);
                    }
                    if ($action === 'update') {
                        return Url::to(['update', 'test_id' => $model->test_id]);
                    }
                    if ($action === 'delete') {
                        return Url::to(['delete', 'test_id' => $model->test_id]);
                    }
                }
            ],
        ],
    ]); ?>
</div>
</section>