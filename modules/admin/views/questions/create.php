<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Questions $model */

$this->title = Yii::t('app', 'Новый вопрос');
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Вопросы'), 
    'url' => ['index', 'test_id' => $model->test_id ?? Yii::$app->request->get('test_id')]
];
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
<div class="questions-create d-flex flex-column justify-content-center align-items-center">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>