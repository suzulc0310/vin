<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Results $result */
/** @var int $score */
/** @var int $test_id */

$this->title = 'Результат теста';
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $test_title, 'url' => ['view', 'test_id' => $test_id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
<div class="test-result d-flex flex-column justify-content-center align-items-center p-5">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="result-summary">
        <h2 class="text-center"><?= Html::encode($result->result_title) ?></h2>
        <p class="text-center"><?= Html::decode($result->result_description) ?></p>
    </div>
    
    <div class="mt-4">
        <?= Html::a('Вернуться к тестам', ['index'], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Пройти еще раз', ['view', 'test_id' => $test_id], ['class' => 'btn btn-secondary']) ?>
</div>
</section>