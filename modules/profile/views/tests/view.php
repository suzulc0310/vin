<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ActiveForm;
/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = $test->test_title;
$this->params['breadcrumbs'][] = ['label' => 'Тесты', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="section d-flex flex-column justify-content-center align-items-center p-5">
    <h1><?= Html::encode($test->test_title) ?></h1>
    <p><?= Html::encode($test->test_description) ?></p>
    <?php $form = ActiveForm::begin([
    'action' => ['tests/submit-test', 'test_id' => $test->test_id],
    'method' => 'post'
]); ?>


    <div class="questions-list d-flex flex-column justify-content-center align-items-center p-5">
        <?php foreach ($questions as $question): ?>
            <div class="question-item d-flex flex-column justify-content-center align-items-center">
                <h3><?= Html::encode($question->question_title) ?></h3>
                
                <div class="answers-list d-flex flex-column justify-content-center">
                    <?php foreach ($question->answers as $answer): ?>
                        <div class="answer-item">
                            <label>
                                <input type="radio" 
                                       name="answers[<?= $question->question_id ?>]" 
                                       value="<?= $answer->answer_id ?>">
                                <?= Html::encode($answer->answer_title) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <hr>
        <?php endforeach; ?>
    </div>

<?= Html::submitButton('Отправить ответы', ['class' => 'btn btn-success']) ?>

<?php ActiveForm::end(); ?>

</div>
