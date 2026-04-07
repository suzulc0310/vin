<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Answers $model */ ?>
<section>
<?php $this->title = Yii::t('app', 'Новый ответ');
$this->params['breadcrumbs'] = [
    ['label' => Yii::t('app', 'Тесты'), 'url' => ['tests/index']],
    ['label' => Yii::t('app', 'Вопросы'), 'url' => ['questions/index', 'test_id' => $question->test_id ?? null]],
    ['label' => Yii::t('app', 'Ответы'), 'url' => ['index', 'question_id' => $question_id]],
    $this->title,
];
?>

<div class="answers-create d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>