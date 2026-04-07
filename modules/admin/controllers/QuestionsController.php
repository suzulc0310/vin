<?php

namespace app\modules\admin\controllers;
use Yii; 
use app\models\Tests;
use app\models\Questions;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\Pagination;

/**
 * QuestionsController implements the CRUD actions for Questions model.
 */
class QuestionsController extends Controller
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
     * Lists all Questions models.
     *
     * @return string
     */
    public function actionIndex($test_id = null)
{
    $query = Questions::find();
    
    if ($test_id !== null) {
        $query->where(['test_id' => $test_id]);
        $this->view->params['test_id'] = $test_id;
    }

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);
    
    return $this->render('index', [
        'dataProvider' => $dataProvider,
        'test_id' => $test_id,
    ]);
}

    /**
     * Displays a single Questions model.
     * @param int $question_id
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($question_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($question_id),
        ]);
    }

    /**
     * Creates a new Questions model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($test_id)
{
    $model = new Questions();
    $model->test_id = $test_id;

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        return $this->redirect(['index', 'test_id' => $test_id]);
    }

    return $this->render('create', [
        'model' => $model,
        'test_id' => $test_id,
    ]);
}

    /**
     * Updates an existing Questions model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $question_id
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($question_id)
    {
        $model = $this->findModel($question_id);
        $test_id = $model->test_id; // Извлекаем test_id из модели

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index', 'test_id' => $test_id]);
        }

        return $this->render('update', [
            'model' => $model,
            'test_id' => $test_id,
        ]);
    }

    /**
     * Deletes an existing Questions model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $question_id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($question_id)
    {
        $model = $this->findModel($question_id); // Получаем модель вопроса
    $test_id = $model->test_id; // Извлекаем test_id из модели
    $model->delete();

    return $this->redirect(['index', 'test_id' => $test_id]);
    }

    /**
     * Finds the Questions model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $question_id
     * @return Questions the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($question_id)
    {
        if (($model = Questions::findOne(['question_id' => $question_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
