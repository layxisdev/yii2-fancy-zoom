# Yii2 Fancy Zoom

A Yii 2 asset bundle that exposes Fancy Zoom’s CSS/JS via Composer so your widgets can register the lightbox without manually mirroring the upstream files.

## Installation

1. Add the repository to your project (if hosting privately) or require the package directly:

```bash
composer require layxis/yii2-fancy-zoom
```

2. Make sure Asset Packagist (https://asset-packagist.org) is configured in your root `composer.json` if you rely on Bower assets from Packagist.

## Usage

```php
use Layxis\FancyZoom\FancyZoomAsset;

FancyZoomAsset::register($this);
```

Once registered, the bundle publishes `css/fancyzoom.css` and `src/fancyzoom.js` from the Composer-installed Bower package, and depends on `yii\web\JqueryAsset`.

## License

MIT
