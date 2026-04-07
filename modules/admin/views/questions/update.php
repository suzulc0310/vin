<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Questions $model */?>

<?php $this->title = Yii::t('app', 'Редактировать Вопрос: {name}', [
    'name' => $model->question_title,
]);
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Вопросы'), 
    'url' => ['index', 'test_id' => $model->test_id]
];
$this->params['breadcrumbs'][] = ['label' => $model->question_title, 'url' => ['view', 'question_id' => $model->question_id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Редактировать');
?>
<section>
<div class="questions-update">

    <h1 class="mb-3"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>