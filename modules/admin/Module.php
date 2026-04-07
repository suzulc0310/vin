<?php

namespace app\modules\admin;

use Yii;

/**
 * admin module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\admin\controllers';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role != 0) {
            throw new \yii\web\ForbiddenHttpException;
            //throw new \yii\web\NotFoundHttpException;
        }

        // custom initialization code goes here
    }
}
