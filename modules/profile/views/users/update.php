<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Users $model */

$this->title = Yii::t('app', 'Редактирование профиля', [
    'name' => $model->id,
]);

?>
    <section>
        <div class="users-update">
        
            <?= $this->render('_form', [
                'model' => $model,
            ]) ?>
        
        </div>
    </section>

