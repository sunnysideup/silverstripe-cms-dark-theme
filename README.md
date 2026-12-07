# Silverstripe cms-dark-theme module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-cms-dark-theme.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-cms-dark-theme)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-cms-dark-theme/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-cms-dark-theme/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-cms-dark-theme/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-cms-dark-theme?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/cms-dark-theme/version)](https://packagist.org/packages/sunnysideup/cms-dark-theme)
[![License](https://poser.pugx.org/sunnysideup/cms-dark-theme/license)](https://packagist.org/packages/sunnysideup/cms-dark-theme)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/cms-dark-theme/d/monthly)](https://packagist.org/packages/sunnysideup/cms-dark-theme)

## Documentation

### How it works

Whether the user gets to see the Light or Dark theme in the CMS depends on one of these three settings (each of which, if set, overrules the previous one):

1. browser default
2. _site config_ default setting for all users - see `admin/settings`
3. _user_ specific settting - see `/admin/myprofile`

There is also the option in the bottom-left-hand _Silverstripe Logo_ help menu to switch. 

Direct links are:

- `admin/displaymode/switch`
- `admin/displaymode/setdarkmode`
- `admin/displaymode/setlightmode`

### Settings

![Settings](/docs/en/images/settings.png)

### Dark mode

![dark-mode](/docs/en/images/dark-mode.png)

### Light mode

![light-mode](/docs/en/images/light-mode.png)

## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/cms-dark-theme
```

### Configuration



In the `_config` folder you will find the `cms-dark-theme.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `cms-dark-theme.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
