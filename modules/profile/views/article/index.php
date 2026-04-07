<?php
use yii\bootstrap5\LinkPager;
use yii\helpers\Url;
?>

<section class="d-flex flex-column justify-content-center align-items-center">
    <?php foreach($posts as $post): ?>
        <div class="card">
            <div class="card-head"><?= $post->title ?></div>
            <a class="card-link" href="<?= Url::to(['article/view', 'id' => $post->id]) ?>">Перейти</a>
        </div>
    <?php endforeach; ?>
    
    
    
    <?= LinkPager::widget([
        'pagination' => $pages,
    ]); ?>
</section>

