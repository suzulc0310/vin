<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Answers $model */

$this->title = Yii::t('app', 'Редактировать ответ: {name}', [
    'name' => $model->answer_title,
]);
$this->params['breadcrumbs'] = [
    ['label' => Yii::t('app', 'Тесты'), 'url' => ['tests/index']],
    ['label' => Yii::t('app', 'Вопросы'), 'url' => ['questions/index', 'test_id' => $question->test_id ?? null]],
    ['label' => Yii::t('app', 'Ответы'), 'url' => ['index', 'question_id' => $question_id]],
];
$this->params['breadcrumbs'][] = ['label' => $model->answer_title, 'url' => ['view', 'answer_id' => $model->answer_id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Редактировать');
?>
<section>
<div class="answers-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>