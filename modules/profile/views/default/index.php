<?php
use yii\bootstrap5\LinkPager;
use yii\helpers\Url;
use app\assets\AppAsset;
use yii\widgets\ActiveForm;
use yii\helpers\Html;
/** @var app\models\Comments $model */
/** @var yii\web\View $this */

$asset = AppAsset::register($this);
?>
<div class="profile">
<center>

<div class="photo" id="1_1667293275789_21">
<img src="<?= $asset->baseUrl ?>/img/lotus-flower_8953832.png" class="user" width="100"height="100" style="margin-left: 0">
</div>
<div class="paga">
    <h1 class="h1"><?php echo (Yii::$app->user->identity->fio) ?></h1>
    <div>
</div>
</div>
<section class="card">
    <h1>Информация о пользователе</h1>
    <div class="card-body">
        <h3 class="card-head">Логин</h3>
        <p><?= Yii::$app->user->identity->login ?></p>
    </div>
    <div class="card-body">
        <h3 class="lead">Электронная почта</h3>
        <a href="mailto:<?= Yii::$app->user->identity->email?>"><?= Yii::$app->user->identity->email?></a>
    </div>
    <div class="card-body">
    <a class="btn" href="/profile/users/update?id=<?= Yii::$app->user->identity->id?>">Редактировать профиль</a>
</div>
</section>
<section class="card">
<h1>Отправить отзыв</h1>
    <div class="card-body">

        <?php $form = ActiveForm::begin(); ?>
        
        <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>
        
        <div class="form-group">
            <?= Html::submitButton(Yii::t('app', 'Отправить отзыв'), ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</section>
<section class="card">
<h2>Ваши комментарии:</h2>
<?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= Html::errorSummary($model) ?>
    </div>
<?php endif; ?>
    <?php if (!empty($comments)): ?>
        <ul>
            <?php foreach ($comments as $model): ?>
                <li>
                    <?= Html::decode($model->body) ?> 
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Вы еще не оставили комментарии.</p>
    <?php endif; ?>
</section>
</div>
</center>
</div>
