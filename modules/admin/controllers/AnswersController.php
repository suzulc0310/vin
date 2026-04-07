<?php

namespace app\modules\admin\controllers;
use Yii; 
use app\models\Questions;
use app\models\Answers;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * AnswersController implements the CRUD actions for Answers model.
 */
class AnswersController extends Controller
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
     * Lists all Answers models.
     *
     * @return string
     */
    public function actionIndex($question_id = null)
{
    $query = Answers::find();
    $question = null;

    if ($question_id !== null) {
        $query->where(['question_id' => $question_id]);
        // Получаем модель вопроса для breadcrumbs
        $question = \app\models\Questions::findOne($question_id);
        if (!$question) {
            throw new NotFoundHttpException('Вопрос не найден.');
        }
    }

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);

    return $this->render('index', [
        'dataProvider' => $dataProvider,
        'question_id' => $question_id,
        'question' => $question,
        'test_id' => $question ? $question->test_id : null,
    ]);
}

    /**
     * Displays a single Answers model.
     * @param int $answer_id Answer ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($answer_id)
    {
        $model = $this->findModel($answer_id);
    $question_id = $model->question_id; // Получаем ID вопроса из ответа

    return $this->render('view', [
        'model' => $model,
        'question_id' => $question_id, // Передаем в представление
    ]);
    }

    /**
     * Creates a new Answers model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($question_id)
{
    $model = new Answers();
    $model->question_id = $question_id;
    $question = Questions::findOne($question_id);

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        return $this->redirect(['index', 'question_id' => $question_id]);
    }

    return $this->render('create', [
        'model' => $model,
        'question' => $question,
        'question_id' => $question_id,
    ]);
}

    /**
     * Updates an existing Answers model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $answer_id Answer ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($answer_id)
    {
        $model = $this->findModel($answer_id);
        $question_id = $model->question_id;
        $question = Questions::findOne($question_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index', 'question_id' => $question_id]);
        }

        return $this->render('update', [
            'model' => $model,
            'question' => $question,
            'question_id' => $question_id,
        ]);
    }

    /**
     * Deletes an existing Answers model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $answer_id Answer ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($answer_id)
    {
        $model = $this->findModel($answer_id);
    $question_id = $model->question_id; // Получаем question_id из модели
    $model->delete();

    return $this->redirect(['index', 'question_id' => $question_id]);
    }

    /**
     * Finds the Answers model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $answer_id Answer ID
     * @return Answers the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($answer_id)
    {
        if (($model = Answers::findOne(['answer_id' => $answer_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
