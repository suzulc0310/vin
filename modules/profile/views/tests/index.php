<?php

use app\models\Tests;
use app\models\Questions;
use app\models\Answers;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Доступные тесты';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="section d-flex flex-column justify-content-center align-items-center p-5">
    <h1 class="pb-5"><?= Html::encode($this->title) ?></h1>
    
    <div class="test-list">
        <?php foreach ($tests as $test): ?>
            <div class="test-item">
                <h3><?= Html::encode($test->test_title) ?></h3>
                <p><?= Html::encode($test->test_description) ?></p>
                <?= Html::a('Пройти тест', ['view', 'test_id' => $test->test_id], ['class' => 'btn btn-primary']) ?>
            </div>
            <hr>
        <?php endforeach; ?>
    </div>
</div>
