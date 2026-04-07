<?php

namespace app\modules\profile\controllers;

use Yii;
use app\models\Users;
use app\models\Comments;
use yii\web\Controller;

/**
 * Default controller for the `profile` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        $model = new Comments();
        // Получаем текущего пользователя
        $userId = Yii::$app->user->id;

        // Загружаем комментарии текущего пользователя
        $comments = Comments::find()->where(['user_id' => $userId])->all();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Устанавливаем user_id текущего пользователя
                $model->user_id = Yii::$app->user->id; // Получаем ID текущего пользователя
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Комментарий успешно отправлен.');
                    return $this->redirect(['index']);
                }
            }
        } else {
            $model->loadDefaultValues();
        }
        
        return $this->render('index', [
            'model' => $model, // Передаем модель в представление
            'comments' => $comments
        ]);
    }

    /**
     * Creates a new Comments model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Comments();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Устанавливаем user_id текущего пользователя
                $model->user_id = Yii::$app->user->id; // Получаем ID текущего пользователя
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Комментарий успешно отправлен.');
                    return $this->redirect(['index']);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Finds the Comments model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Comments the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Comments::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

}
   
    
