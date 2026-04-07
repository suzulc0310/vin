<?php

use app\models\Answers;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $question_id integer */
?>
<section>
<?php $this->title = 'Ответы на вопрос';
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['tests/index']];
$this->params['breadcrumbs'][] = ['label' => 'Вопросы', 'url' => ['questions/index', 'test_id' => $question->test_id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="answers-index d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить ответ', ['create', 'question_id' => $question_id], ['class' => 'btn btn-success']) ?>
        <?= Html::a('Назад к вопросам', ['questions/index', 'test_id' => $question->test_id], ['class' => 'btn btn-default']) ?>
        
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],
            'answer_title',
            'points',
            [
                'class' => 'yii\grid\ActionColumn',
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'view') {
                        return Url::to(['view', 'answer_id' => $model->answer_id]);
                    }
                    if ($action === 'update') {
                        return Url::to(['update', 'answer_id' => $model->answer_id]);
                    }
                    if ($action === 'delete') {
                        return Url::to(['delete', 'answer_id' => $model->answer_id]);
                    }
                }
            ],
        ],
    ]); ?>
    <?= Html::a('Добавить результаты', ['results/index', 'test_id' => $question->test_id], ['class' => 'btn btn-info']) ?>
</div>
</section>