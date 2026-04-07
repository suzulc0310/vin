<?php

namespace app\modules\profile;

use Yii;

/**
 * profile module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\profile\controllers';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        if (Yii::$app->user->isGuest) {
            throw new \yii\web\ForbiddenHttpException;
            //throw new \yii\web\NotFoundHttpException;
        }
        // custom initialization code goes here
    }
}
