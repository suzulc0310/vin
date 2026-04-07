<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Answers $model */?>
<section>
<?php $this->title = $model->answer_title;
$this->params['breadcrumbs'] = [
    ['label' => Yii::t('app', 'Тесты'), 'url' => ['tests/index']],
    ['label' => Yii::t('app', 'Вопросы'), 'url' => ['questions/index', 'test_id' => $model->question->test_id ?? null]],
    ['label' => Yii::t('app', 'Ответы'), 'url' => ['index', 'question_id' => $question_id]],
];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="answers-view d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Редактировать'), ['update', 'answer_id' => $model->answer_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Удалить'), ['delete', 'answer_id' => $model->answer_id], [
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
            //'answer_id',
            'answer_title',
            //'question_id',
            'points',
        ],
    ]) ?>

</div>
</section>