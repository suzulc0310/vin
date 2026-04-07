<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Lessons $model */

$this->title = $model->title;
?>
<section>
<?php
    
    $this->params['breadcrumbs'][] = ['label' => 'Панель администратора', 'url' => '/admin'];
    $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Статьи'), 'url' => ['index']];
    $this->params['breadcrumbs'][] = $this->title;
    \yii\web\YiiAsset::register($this);
    ?>
    <div class="lessons-view">
        <p>
            <?= Html::a(Yii::t('app', 'Редактировать'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a(Yii::t('app', 'Удалить'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('app', 'Вы уверены, что хотите удалить?'),
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'title',
                [
                    'attribute' => 'body',
                    'format' => 'raw', // Указываем формат как 'raw' для возможности обработки
                    'value' => function($model) {
                        return strip_tags($model->body); // Убираем HTML-теги
                    },
                ],
            ],
        ]) ?>
    
    </div>
</section>
