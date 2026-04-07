<?php

namespace app\modules\profile\controllers;

use yii\web\Controller;
use app\models\Lessons;
use yii\data\Pagination;

/**
 * Default controller for the `profile` module
 */
class ArticleController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
            $query = Lessons::find();
            $limit = 10;
            $pages = new Pagination(['totalCount' => $query->count(), 'pageSize' => $limit]);
            $posts = $query->offset($pages->offset)
                            ->limit($pages->limit)
                            ->all();

        return $this->render('index', compact('posts', 'pages'));
    }

    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionView($id = null)
    {
        $post = Lessons::findOne($id);

        if (!$post) {
            throw new \yii\web\NotFoundHttpException;
        }

        return $this->render('view', compact('post'));
    }
}