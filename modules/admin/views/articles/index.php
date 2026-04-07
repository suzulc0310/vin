<?php

use app\models\Lessons;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Статьи');

?>
<section>
    <?php
    $this->params['breadcrumbs'][] = ['label' => 'Панель администратора', 'url' => '/admin'];
    $this->params['breadcrumbs'][] = $this->title;
    ?>
    <div class="lessons-index d-flex flex-column justify-content-center align-items-center">
    
        <h1><?= Html::encode($this->title) ?></h1>
    
        <p>
            <?= Html::a(Yii::t('app', 'Создать статью'), ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    
        <?php Pjax::begin(); ?>
    
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                //['class' => 'yii\grid\SerialColumn'],
                'title',
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Lessons $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                     }
                ],
            ],
        ]); ?>
    
        <?php Pjax::end(); ?>
    
    </div>
</section>
