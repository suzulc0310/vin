<?php

/** @var yii\web\View $this */
?>
<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model app\models\Tests */
/* @var $questionsWithAnswers array */
if (!isset($questionsWithAnswers)) {
    $questionsWithAnswers = [
        [
            'question' => new app\models\Questions(),
            'answers' => [new app\models\Answers()]
        ]
    ];
}
$form = ActiveForm::begin(); ?>   
<!-- Поля теста -->
<?= $form->field($model, 'test_title')->textInput() ?>
<?= $form->field($model, 'test_description')->textarea(['class' => 'no-tiny form-control']) ?>
<!-- Секция вопросов -->
<h3 class="text-center">Вопросы</h3>
<div id="questions-container" class=" d-flex flex-column p-3 justify-content-center align-items-center">
    <?php foreach ($questionsWithAnswers as $qIndex => $item): ?>
        <?php $question = $item['question']; ?>
        <div class="question-item panel panel-default" data-question-id="<?= $question->isNewRecord ? 'new' : $question->question_id ?>">
            <div class="panel-heading">         
                <h4 class="text-center my-3">Вопрос <?= $qIndex + 1 ?></h4>
                <button type="button" class="btn btn-danger btn-xs remove-question">Удалить вопрос</button>
            </div>
            <div class="panel-body d-flex flex-column justify-content-center py-3 align-items-center">
                <?= $form->field($question, "[$qIndex]question_title")->textInput() ?>
                <?= $form->field($question, "[$qIndex]question_description")->textarea(['class' => 'no-tiny form-control']) ?>
                
                <!-- Секция ответов -->
                <h4 class="text-center">Ответы</h4>
                <div class="answers-container">
                    <?php foreach ($item['answers'] as $aIndex => $answer): ?>
                        <div class="answer-item text-center" data-answer-id="<?= $answer->isNewRecord ? 'new' : $answer->answer_id ?>">
                            <?= $form->field($answer, "[$qIndex][$aIndex]answer_title")->textInput() ?>
                            <?= $form->field($answer, "[$qIndex][$aIndex]points")->textInput(['type' => 'number']) ?>
                            <button type="button" class="btn btn-danger mx-auto my-2 btn-xs remove-answer ">Удалить ответ</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-success my-2 btn-xs add-answer">Добавить ответ</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<button type="button" id="add-question" class="btn my-2 btn-success">Добавить вопрос</button>
<?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>

<?php ActiveForm::end(); ?>

<?php
$js = <<<JS
// Добавление нового вопроса
var questionIndex = $qIndex + 1;
$('#add-question').click(function() {
    var newQId = 'new_' + questionIndex;
    var html = '<div class="question-item panel panel-default" data-question-id="' + newQId + '">' +
        '<div class="panel-heading">' +
        '<h4>Вопрос ' + (questionIndex + 1) + '</h4>' +
        '<button type="button" class="btn btn-danger btn-xs remove-question">Удалить вопрос</button>' +
        '</div>' +
        '<div class="panel-body d-flex flex-column justify-content-center py-3 align-items-center">' +
        '<input type="hidden" name="Questions[' + newQId + '][question_id]" value="">' +
        '<div class="form-group field-question-' + newQId + '-question_title">' +
        '<label class="control-label text-center">Вопрос</label>'+
        '<input type="text" class="form-control" name="Questions[' + newQId + '][question_title]">' +
        '</div>' +
        '<div class="form-group field-question-' + newQId + '-question_description">' +
        '<label class="control-label text-center">Описание вопроса</label>'+
        '<textarea class="form-control" name="Questions[' + newQId + '][question_description]"></textarea>' +
        '</div>' +
        '<h4>Ответы</h4>' +
        '<div class="answers-container" data-question-id="' + newQId + '"></div>' +
        '<button type="button" class="btn btn-success btn-xs add-answer" data-question-id="' + newQId + '">Добавить ответ</button>' +
        '</div>' +
        '</div>';
    $('#questions-container').append(html);
    questionIndex++;
});

// Добавление нового ответа
$(document).on('click', '.add-answer', function() {
    var questionId = $(this).data('question-id');
    var answerIndex = Date.now();
    var html = '<div class="answer-item" data-answer-id="new_' + answerIndex + '">' +
        '<input type="hidden" name="Answers[' + questionId + '][new_' + answerIndex + '][answer_id]" value="">' +
        '<div class="form-group">' +
        '<label class="control-label text-center">Ответ</label>'+
        '<input type="text" class="form-control" name="Answers[' + questionId + '][new_' + answerIndex + '][answer_title]">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="control-label text-center">Кол-во баллов</label>'+
        '<input type="number" class="form-control" name="Answers[' + questionId + '][new_' + answerIndex + '][points]">' +
        '</div>' +
        '<button type="button" class="btn btn-danger btn-xs remove-answer">Удалить ответ</button>' +
        '</div>';
    $(this).siblings('.answers-container').append(html);
});

// Удаление вопроса
$(document).on('click', '.remove-question', function() {
    var questionId = $(this).closest('.question-item').data('question-id');
    if (typeof questionId === 'number') {
        // Для существующих вопросов добавляем скрытое поле для удаления
        $(this).closest('.question-item').html('<input type="hidden" name="Questions[' + questionId + '][delete]" value="1">');
    } else {
        // Для новых вопросов просто удаляем
        $(this).closest('.question-item').remove();
    }
});

// Удаление ответа
$(document).on('click', '.remove-answer', function() {
    var answerId = $(this).closest('.answer-item').data('answer-id');
    if (typeof answerId === 'number') {
        // Для существующих ответов добавляем скрытое поле для удаления
        $(this).closest('.answer-item').html('<input type="hidden" name="Answers[' + answerId + '][delete]" value="1">');
    } else {
        // Для новых ответов просто удаляем
        $(this).closest('.answer-item').remove();
    }
});
JS;

$this->registerJs($js);
?>