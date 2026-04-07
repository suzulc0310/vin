<?php

use app\models\Comments;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\models\Users;

/** @var app\models\Users $model */
/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$users = Users::find()->all();
$userList = [$users, 'id', 'fio'];
$this->title = Yii::t('app', 'Комментарии');
$this->params['breadcrumbs'][] = $this->title;
?>
<section>
    <div class="comments-index d-flex flex-column justify-content-center align-items-center">
    
        <h1><?= Html::encode($this->title) ?></h1>
    
        <p>
            <?= Html::a(Yii::t('app', 'Написать комментарий'), ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    
    
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
    
                //'id',
                'user.fio',
                [
                    'attribute' => 'body',
                    'format' => 'raw', // Указываем формат как 'raw' для возможности обработки
                    'value' => function($model) {
                        return strip_tags($model->body); // Убираем HTML-теги
                    },
                ],
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Comments $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                     }
                ],
            ],
        ]); ?>
        </div>
</section>



