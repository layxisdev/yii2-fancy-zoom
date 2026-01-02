<?php

declare(strict_types=1);

namespace Layxis\FancyZoom;

use yii\web\AssetBundle;

/**
 * FancyZoomAsset provides the Fancy Zoom lightbox files via Composer.
 */
final class FancyZoomAsset extends AssetBundle
{
    public $sourcePath = '@vendor/layxis/yii2-fancy-zoom/assets';

    public $css = [
        'css/fancyzoom.css',
    ];

    public $js = [
        'src/fancyzoom.js',
    ];

    public $depends = [
        'yii\web\JqueryAsset',
    ];
}
