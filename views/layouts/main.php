<?php
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use app\widgets\Alert;

$asset = AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" data-thema="blue">
<head>
    <meta charset="utf-8">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
        <div class="content">
          <?php
          NavBar::begin([
              'brandLabel' => Html::img( $asset->baseUrl . '/img/logo.webp',['class' => 'logo', 'alt' => 'logo', 'width' => '50px']).
              Html::tag('h1', 'Vin', ['class' => 'logo']),
              'brandUrl' => Yii::$app->homeUrl,
              'options' => [
                  'class' => 'navbar navbar-expand-lg'
              ],
          ]);
          $items = [];
          if(Yii::$app->user->isGuest){ //Гость
              $items[] = ['label' => '<h1 class="navigation">Авторизация</h1>', 'url' => ['/site/login'], 'encode' => false];
              //$items[] = ['label' => '<h1 class="navigation">Регистрация</h1>', 'url' => ['/site/signup'], 'encode' => false];
          }
          else{
              if(Yii::$app->user->identity->role == 1){ //Пользователи
                  $items[] = ['label' => '<h1 class="navigation">Личный кабинет</h1>', 'url' => ['/profile'], 'encode' => false];
                  $items[] = ['label' => '<h1 class="navigation">Статьи</h1>', 'url' => ['/profile/article'], 'encode' => false];
                  $items[] = ['label' => '<h1 class="navigation">Тесты</h1>', 'url' => ['/profile/tests'], 'encode' => false];
          }
              else { //Админ
                  $items[] = ['label' => '<h1 class="navigation">Админпанель</h1>', 'url' => ['/admin'], 'encode' => false];
              }
              $items[] = '<li>'
                  . Html::beginForm(['/site/logout'], 'post', ['class' => 'form-inline'])
                  . Html::submitButton(
                      '<h1 class="navigation">Выход (' . Yii::$app->user->identity->login . ')</h1>',
                      ['class' => 'nav-link','style'=> '
                      transition: none;
                      background-color: transparent;
                      background-repeat: no-repeat;
                      border: none;
                      cursor: pointer;
                      overflow: hidden;
                      outline: none;
                      ','encode' => false]
                  )
                  . Html::endForm()
                  . '</li>';
          }
          echo Nav::widget([
              'options' => ['class' => 'navbar-nav'],
              'items' => $items,
          ]);
          NavBar::end();
          
          ?>
          <a class="back" href="javascript:window.history.back();">
            <svg viewBox="0 0 1024 1024" fill="var(--black)" class="back_img"  version="1.1" xmlns="http://www.w3.org/2000/svg">
              <path d="M669.6 849.6c8.8 8 22.4 7.2 30.4-1.6s7.2-22.4-1.6-30.4l-309.6-280c-8-7.2-8-17.6 0-24.8l309.6-270.4c8.8-8 9.6-21.6 2.4-30.4-8-8.8-21.6-9.6-30.4-2.4L360.8 480.8c-27.2 24-28 64-0.8 88.8l309.6 280z" fill=""/>
            </svg>
          </a>
          
          <?php if (!empty($this->params['breadcrumbs'])): ?>
              <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
          <?php endif ?>
          <?= Alert::widget() ?>
          <?= $content ?>
          
        </div>
        <?php $this->endBody() ?>
        <footer>
  <div>
    <div>
      <div>
      </div>
      <div class="footer-columns">
        <div class="footer-column">
          <h3>Обо мне</h3>
          <p>
          ГАПОУ КО "КТК". 3ИСиП3
          <br>
          Разработала Шмелёва Дарья
          </p>
        </div>
        <div class="footer-column" style="display: block">
          <h3>Свяжитесь со мной</h3>
          <p>
            Вы можете отправить ваши вопросы и предложения по данным контактам:
            <br>
            <strong>Email: <a href="#">dara.shmeleva.24@gmail.com</a></strong>
            <div class="contacts">
            <a href="https://vk.com/little_maniak">
              <div class="vk"></div>
            </a>
            <a href="https://t.me/@SuzuLC">
              <div class="tg"></div>
            </a>
            <a href="https://wa.me/79290614591">
              <div class="wsup"></div>
            </a>
            </div>
          </p>
        </div>
      </div>
    </div>
    <center>
      <small>Copyright &copy; <?php echo date('Y') ?></small>
    </center>
  </div>
</footer>
        <script>
    tinymce.init({
        selector: 'textarea:not(.no-tiny)',
        language_url: '/resources/tinymce/langs/ru.js',
        language: 'ru',
        plugins: [
            'a11ychecker','advlist','advcode','advtable','autolink','checklist','export',
            'lists','link','image','charmap','preview','anchor','searchreplace','visualblocks',
            'powerpaste','fullscreen','formatpainter','insertdatetime','media','table','help','wordcount',
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role == 0): ?>
            'file-manager'
            <?php endif ?>
        ],
        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role == 0): ?>
        Flmngr: {
          apiKey: "zJVHEVUEE3dfL57enE1nJpMh", 
          urlFileManager: '<?= $_SERVER['REQUEST_SCHEME'] ?>://<?= $_SERVER['HTTP_HOST'] ?>/flmngr/flmngr.php',
          urlFiles: '<?= $_SERVER['REQUEST_SCHEME'] ?>://<?= $_SERVER['HTTP_HOST'] ?>/uploads'
        },
        <?php endif ?>
        toolbar: 'undo redo | formatpainter casechange blocks | bold italic backcolor | ' +
            'alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist checklist outdent indent | removeformat | a11ycheck code table help'
    });
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
	document.documentElement.setAttribute('data-bs-theme', 'dark');
}

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
    const newColorScheme = event.matches ? "dark" : "light";
	document.documentElement.setAttribute('data-bs-theme', newColorScheme);
});
</script>
</body>
</html>
<?php $this->endPage() ?>