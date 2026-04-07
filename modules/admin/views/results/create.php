<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Results $model */
/** @var int $test_id */

$this->title = 'Добавить результат';
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['tests/index']];
$this->params['breadcrumbs'][] = ['label' => 'Результаты', 'url' => ['index', 'test_id' => $test_id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
<div class="results-create">

    <h1 class="text-center"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
</section>