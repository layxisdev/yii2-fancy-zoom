<?php

declare(strict_types=1);

namespace Layxis\FancyZoom\Tests;

use Layxis\FancyZoom\FancyZoomAsset;
use PHPUnit\Framework\TestCase;
use Yii;

final class FancyZoomAssetTest extends TestCase
{
    public function testAssetConfiguration(): void
    {
        $asset = new FancyZoomAsset();

        $this->assertSame(Yii::getAlias('@vendor/layxis/yii2-fancy-zoom/assets'), $asset->sourcePath);
        $this->assertSame(['css/fancyzoom.css'], $asset->css);
        $this->assertSame(['src/fancyzoom.js'], $asset->js);
        $this->assertContains('yii\web\JqueryAsset', $asset->depends);
    }
}
