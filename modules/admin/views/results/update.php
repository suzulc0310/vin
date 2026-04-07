<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Results $model */
/** @var int $test_id */

$this->title = Yii::t('app', 'Редактировать результат: {name}', [
    'name' => $model->result_title,
]);
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['tests/index']];
$this->params['breadcrumbs'][] = ['label' => 'Результаты', 'url' => ['index', 'test_id' => $test_id]];
$this->params['breadcrumbs'][] = ['label' => $model->result_title, 'url' => ['view', 'result_id' => $model->result_id, 'test_id' => $test_id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Редактировать');
?>
<section>
<div class="results-update ">

    <h1 class="text-center"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>