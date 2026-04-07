<?php

namespace app\modules\profile\controllers;
use Yii;
use app\models\Results;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ResultsController implements the CRUD actions for Results model.
 */
class ResultsController extends Controller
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
     * Lists all Results models.
     *
     * @return string
     */
    public function actionIndex($test_id)
{
    $dataProvider = new ActiveDataProvider([
        'query' => Results::find()->where(['test_id' => $test_id]),
    ]);

    return $this->render('index', [
        'dataProvider' => $dataProvider,
        'test_id' => $test_id, // передаем test_id в представление
    ]);
}

    /**
     * Displays a single Results model.
     * @param int $result_id Result ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($result_id, $test_id)
{
    return $this->render('view', [
        'model' => $this->findModel($result_id),
        'test_id' => $test_id,
    ]);
}

    /**
     * Creates a new Results model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($test_id)
{
    $model = new Results();
    $model->test_id = $test_id; // устанавливаем test_id по умолчанию

    if ($this->request->isPost) {
        if ($model->load($this->request->post())) {
            Yii::debug('Данные загружены: ' . print_r($model->attributes, true), 'app');
            if ($model->save()) {
                Yii::debug('Модель сохранена, ID: ' . $model->result_id, 'app');
                return $this->redirect(['view', 'result_id' => $model->result_id, 'test_id' => $test_id]);
            } else {
                Yii::error('Ошибки валидации: ' . print_r($model->errors, true), 'app');
                Yii::$app->session->setFlash('error', 'Ошибка сохранения. Проверьте данные.');
            }
        } else {
            Yii::error('Ошибка загрузки данных', 'app');
        }
    } else {
        $model->loadDefaultValues();
    }

    return $this->render('create', [
        'model' => $model,
        'test_id' => $test_id, // передаем test_id в представление
    ]);
}

    /**
     * Updates an existing Results model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $result_id Result ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($result_id, $test_id)
{
    $model = $this->findModel($result_id);

    if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        // Редирект на index с передачей test_id
        return $this->redirect(['index', 'test_id' => $test_id]);
    }

    return $this->render('update', [
        'model' => $model,
        'test_id' => $test_id, // передаем test_id в представление
    ]);
}

    /**
     * Deletes an existing Results model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $result_id Result ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($result_id, $test_id)
{
    $this->findModel($result_id)->delete();
    return $this->redirect(['index', 'test_id' => $test_id]);
}
    /**
     * Finds the Results model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $result_id Result ID
     * @return Results the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($result_id)
    {
        if (($model = Results::findOne(['result_id' => $result_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    public function actionSubmitTest($test_id)
{
    $total_score = 0;
    foreach (Yii::$app->request->post('answers', []) as $answer_id) {
        $total_score += Answers::findOne($answer_id)->points;
    }
    
    $result = Results::getByScore($test_id, $total_score);
    
    return $this->render('result', [
        'result' => $result ?: new Results([
            'result_title' => 'Результат не определен',
            'result_description' => 'Для вашего количества баллов нет интерпретации'
        ]),
        'score' => $total_score
    ]);
}
}
