# Silverstripe Download Controller

[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-pricespy.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-pricespy)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-pricespy/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-pricespy/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-pricespy/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-pricespy?branch=master)

[![Latest Stable Version](https://poser.pugx.org/jq/version)](https://packagist.org/packages/jq)
[![License](https://poser.pugx.org/jq/license)](https://packagist.org/packages/jq)
[![Monthly Downloads](https://poser.pugx.org/jq/d/monthly)](https://packagist.org/packages/jq)

## TL;DR

### Features

- Base controller for downloads, with cached copies (`CachedDownload`).
- Controlled access downloads are saved as assets that only administrators can view directly.
- `register_download_asset_from_local_path()` saves a file as a protected asset and deletes the original.

### How to setup:

#### 1. extend `DownloadFile` to add extra functionality / configure how you see fit.

```php
namespace Website\App\Control;
use Sunnysideup\Download\DownloadFile;

class MyDownloadFile extends DownloadFile
{


    protected function getCallbackToCreateDownloadFile(): function
    {
        return function() {
            return $this->renderWith(static::class);
        };
    }

    protected function getMaxAgeInMinutes() : int
    {
        return null; // set to null to use default
    }

    protected function getDeleteOnFlush() : ?bool
    {
        return null; // set to null to use default
    }

    // more fx goes here...

    protected function getContentType(): string
    {
        return 'text/csv';
    }

    protected function getFileName(): string
    {
        return 'mydownload.' . $this->getExtension();
    }

    protected function getExtension(): string
    {
        return '.csv';
    }
}

```

#### 2. add a route to your file

```yml
---
Name: app_downloads_routes
---
SilverStripe\Control\Director:
    rules:
        mydownload.csv: Website\App\Control\MyDownloadFile
```

#### 3. add a template in `themes/mytheme/templates/Website/App/Control/MyDownloadFile.ss`

```html
CSV content goes here...
```

## Requirements

See [composer.json](composer.json) for details.

### Suggested modules

See [composer.json](composer.json) for details.

## Installation

```shell
composer require jq
```

### Configuration

In the `_config` folder you will find the `download.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

1. copy these `download.yml.example` files into your
   `app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
2. remove the .example extension,
3. delete the lines you do not care about, and
4. adjust the configurations that you would like to use.

## Contributing

We welcome any contributions.
See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance

You can pay us to create an improved / adapted version of this module for your own projects.
Please contact us if you like to find out more: [www.sunnysideup.co.nz](https://www.sunnysideup.co.nz).
For example, we can write tests for this module.

## Author

Sunny Side Up Ltd.

## Looking for Silverstripe Modules?

To find other modules, please visit [ssmods.com](https://ssmods.com/).
