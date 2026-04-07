<?php

namespace app\modules\profile\controllers;
use Yii;
use app\models\Tests;
use app\models\Results;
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
            $tests = Tests::find()->all(); // Получаем все тесты
    
            if (empty($tests)) {
                Yii::$app->session->setFlash('warning', 'Тесты не найдены!');
            }
    
            return $this->render('index', [
                'tests' => $tests, // Передаем в представление
            ]);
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
    }

    /**
     * Displays a single Tests model.
     * @param int $test_id Test ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($test_id)
    {
        $test = $this->findModel($test_id); // Переименовываем $model в $test
        $questions = Questions::find()->where(['test_id' => $test_id])->all();

        return $this->render('view', [
            'test' => $test, // Теперь передаем как 'test'
            'questions' => $questions,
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

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'test_id' => $model->test_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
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

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'test_id' => $model->test_id]);
        }

        return $this->render('update', [
            'model' => $model,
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

    public function actionSubmitTest($test_id)
{
    $totalScore = 0;
    $postAnswers = Yii::$app->request->post('answers', []);
    
    // Считаем общий балл на основе выбранных ответов
    foreach ($postAnswers as $questionId => $answerId) {
        $answer = Answers::findOne($answerId);
        if ($answer) {
            $totalScore += $answer->points;
        }
    }
    // Получаем все возможные результаты для теста
    $allResults = Results::find()
        ->where(['test_id' => $test_id])
        ->all();
    
    $matchedResult = null;
    
    // Ищем подходящий результат
    foreach ($allResults as $result) {
        // Если score содержит диапазон (например, "10-20")
        if (strpos($result->score, '-') !== false) {
            list($min, $max) = explode('-', $result->score);
            if ($totalScore >= $min && $totalScore <= $max) {
                $matchedResult = $result;
                break;
            }
        } 
        // Если точное значение
        elseif ($result->score == $totalScore) {
            $matchedResult = $result;
            break;
        }
    }
    
    // Если результат не найден, создаем временный объект
    if (!$matchedResult) {
        $matchedResult = new \stdClass();
        $matchedResult->result_title = 'Результат не определен';
        $matchedResult->result_description = 'Для вашего результата нет специальной интерпретации.';
    }
    
    return $this->render('result', [
        'result' => $matchedResult,
        'score' => $totalScore,
        'test_id' => $test_id,
        'test_title' => Tests::findOne($test_id)->test_title
    ]);
}
}
