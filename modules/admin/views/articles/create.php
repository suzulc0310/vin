<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Lessons $model */

$this->title = Yii::t('app', 'Создать статью');
?>
<section>
    <?php
    $this->params['breadcrumbs'][] = ['label' => 'Панель администратора', 'url' => '/admin'];
    $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Статьи'), 'url' => ['index']];
    $this->params['breadcrumbs'][] = $this->title;
    ?>
    <div class="lessons-create">
    
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    
    </div>
</section>
