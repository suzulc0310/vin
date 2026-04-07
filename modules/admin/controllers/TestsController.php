<?php

namespace app\modules\admin\controllers;

use Yii;
use app\models\Tests;
use app\models\Questions;
use app\models\Answers; 
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TestsController implements the CRUD actions for Tests model.
 */
class TestsController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Tests models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Tests::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'test_id' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Tests model.
     * @param int $test_id Test ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($test_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($test_id),
        ]);
    }

    /**
     * Creates a new Tests model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
{
    $model = new Tests();
    $questionsWithAnswers = [
        [
            'question' => new Questions(),
            'answers' => [new Answers()]
        ]
    ];

    if ($model->load(Yii::$app->request->post())) {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                $postQuestions = Yii::$app->request->post('Questions', []);
                $postAnswers = Yii::$app->request->post('Answers', []);
                
                foreach ($postQuestions as $qId => $qData) {
                    // Проверяем, не помечен ли вопрос для удаления
                    if (isset($qData['delete'])) {
                        continue;
                    }
                    
                    // Создаем новый вопрос или загружаем существующий
                    $question = null;
if (strpos($qId, 'new_') === 0) {
    $question = new Questions();
    $question->test_id = $model->test_id; // Устанавливаем связь сразу
} else {
    $question = Questions::findOne((int)$qId);
    if (!$question) {
        $question = new Questions();
        $question->test_id = $model->test_id;
        Yii::warning("Вопрос с ID $qId не найден, создан новый");
    }
}

if ($question === null) {
    throw new \Exception('Не удалось инициализировать вопрос');
}
                    
                    if ($question === null) {
                        throw new \Exception('Не удалось создать или найти вопрос');
                    }
                    
                    $question->attributes = $qData;
                    $question->test_id = $model->test_id;
                    
                    if (!$question->save()) {
                        throw new \Exception('Ошибка сохранения вопроса: ' . json_encode($question->errors));
                    }
                    
                    if (isset($postAnswers[$qId])) {
                        foreach ($postAnswers[$qId] as $aId => $aData) {
                            // Проверяем, не помечен ли ответ для удаления
                            if (isset($aData['delete'])) {
                                continue;
                            }
                            
                            // Создаем новый ответ или загружаем существующий
                            $answer = strpos($aId, 'new_') === 0 
                                ? new Answers() 
                                : Answers::findOne((int)$aId) ?? new Answers();
                            
                            if ($answer === null) {
                                throw new \Exception('Не удалось создать или найти ответ');
                            }
                            
                            $answer->attributes = $aData;
                            $answer->question_id = $question->question_id;
                            
                            if (!$answer->save()) {
                                throw new \Exception('Ошибка сохранения ответа: ' . json_encode($answer->errors));
                            }
                        }
                    }
                }
                
                $transaction->commit();
                return $this->redirect(['view', 'test_id' => $model->test_id]);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
    }

    return $this->render('create', [
        'model' => $model,
        'questionsWithAnswers' => $questionsWithAnswers
    ]);
}

    /**
     * Updates an existing Tests model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $test_id Test ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */

     public function actionUpdate($test_id)
{
    $model = $this->findModel($test_id);
    $questionsWithAnswers = [];
    
    foreach ($model->questions as $question) {
        $answers = $question->answers ?: [new Answers()];
        $questionsWithAnswers[] = [
            'question' => $question,
            'answers' => $answers
        ];
    }

    if (empty($questionsWithAnswers)) {
        $questionsWithAnswers[] = [
            'question' => new Questions(),
            'answers' => [new Answers()]
        ];
    }

    if ($model->load(Yii::$app->request->post())) {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                $postQuestions = Yii::$app->request->post('Questions', []);
                $postAnswers = Yii::$app->request->post('Answers', []);
                
                $existingQuestionIds = array_map(function($q) { 
                    return $q->question_id; 
                }, $model->questions);
                
                $processedQuestionIds = [];
                
                foreach ($postQuestions as $qId => $qData) {
                    // Пропускаем удаленные вопросы
                    if (isset($qData['delete'])) {
                        continue;
                    }
                    
                    $question = is_numeric($qId) 
                        ? Questions::findOne($qId) 
                        : new Questions();
                        
                    if ($question === null) {
                        throw new \Exception('Не удалось создать или найти вопрос');
                    }
                    
                    $question->attributes = $qData;
                    $question->test_id = $model->test_id;
                    
                    if (!$question->save()) {
                        throw new \Exception('Ошибка сохранения вопроса: ' . json_encode($question->errors));
                    }
                    
                    $processedQuestionIds[] = $question->question_id;
                    
                    $existingAnswerIds = $question->isNewRecord 
                        ? [] 
                        : array_map(function($a) { 
                            return $a->answer_id; 
                        }, $question->answers);
                    
                    $processedAnswerIds = [];
                    
                    if (isset($postAnswers[$qId])) {
                        foreach ($postAnswers[$qId] as $aId => $aData) {
                            // Пропускаем удаленные ответы
                            if (isset($aData['delete'])) {
                                continue;
                            }
                            
                            $answer = is_numeric($aId) 
                                ? Answers::findOne($aId) 
                                : new Answers();
                                
                            if ($answer === null) {
                                throw new \Exception('Не удалось создать или найти ответ');
                            }
                            
                            $answer->attributes = $aData;
                            $answer->question_id = $question->question_id;
                            
                            if (!$answer->save()) {
                                throw new \Exception('Ошибка сохранения ответа: ' . json_encode($answer->errors));
                            }
                            
                            $processedAnswerIds[] = $answer->answer_id;
                        }
                    }
                    
                    $answersToDelete = array_diff($existingAnswerIds, $processedAnswerIds);
                    if (!empty($answersToDelete)) {
                        Answers::deleteAll(['answer_id' => $answersToDelete]);
                    }
                }
                
                $questionsToDelete = array_diff($existingQuestionIds, $processedQuestionIds);
                if (!empty($questionsToDelete)) {
                    Questions::deleteAll(['question_id' => $questionsToDelete]);
                }
                
                $transaction->commit();
                return $this->redirect(['view', 'test_id' => $model->test_id]);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
    }

    return $this->render('update', [
        'model' => $model,
        'questionsWithAnswers' => $questionsWithAnswers
    ]);
}
    /**
     * Deletes an existing Tests model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $test_id Test ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($test_id)
    {
        $this->findModel($test_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Tests model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $test_id Test ID
     * @return Tests the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($test_id)
    {
        if (($model = Tests::findOne(['test_id' => $test_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

public function actionGetQuestions($test_id)
{
    $model = $this->findModel($test_id);
    $questions = $model->questions;
    
    return $this->renderPartial('_questions', [
        'questions' => $questions
    ]);
}
}