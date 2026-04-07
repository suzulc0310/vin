<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception$exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error">

    <h1><?= Html::encode($this->title) ?></h1>

    <h1>ОШИБКА</h1>
    <p>К сожалению, запрашиваемая вами страница не может быть найдена.</p>
    <p>Пожалуйста, проверьте введенный адрес или <a href="javascript:history.back()">вернитесь назад</a>.</p>

</div>
