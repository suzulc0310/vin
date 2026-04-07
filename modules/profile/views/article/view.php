<?php
use yii\helpers\Url;


$this->title = $post->title;
$this->params['breadcrumbs'][] = ['label' => 'Все статьи', 'url' => Url::to(['article/index'])];
$this->params['breadcrumbs'][] = $post->title;
?>
<main>
    <div class="panel panel-default">
        <h1 class="panel-heading"><?= $post->title ?></h1>
        <?= $post->body ?>
    </div>
</main>