<?php
/** @var string $content */
use app\assets\LoginAsset;

$asset = LoginAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="utf-8">
    <title>Авторизация</title>
    <?php $this->head() ?>

</head>
<?php $this->beginBody() ?>
<body>
<?= $content ?>
<script src="<?= Yii::$app->urlManager->createAbsoluteUrl('/js/mdb.min.css') ?>"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>