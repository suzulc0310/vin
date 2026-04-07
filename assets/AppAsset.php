<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AppAsset extends AssetBundle
{
    /**
     * {@inheritdoc}
     */
    public $sourcePath = '@app/resources';

    public $css = [
        'css/site.css',
        //'css/login.css',
        'https://use.fontawesome.com/releases/v5.3.1/css/all.css',
    ];

    public $js = [
        'js/script.js',
        'tinymce/tinymce.min.js'
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
