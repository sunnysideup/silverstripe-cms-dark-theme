<?php

namespace Sunnysideup\CMSDarkTheme\Control;

use SilverStripe\Control\Controller;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\HTTPResponse;
use SilverStripe\Security\Security;
use Sunnysideup\CMSDarkTheme\Api\LeftAndMainDarkThemeApi;

/**
 * Class \Sunnysideup\CMSDarkTheme\Control\LeftAndMainDarkThemeToggle
 *
 */
class LeftAndMainDarkThemeToggle extends Controller
{
    private static $url_segment = 'admin/displaymode';

    private static $url_rule = '/$Action/$ID/$OtherID';

    // private static $ignore_menuitem = false;

    private static $allowed_actions = [
        'switch',
        'setlightmode',
        'setdarkmode',
    ];

    protected function init()
    {
        parent::init();
        if (! Security::getCurrentUser()) {
            Security::permissionFailure($this);
        }
    }

    /**
     * set mode and then.
     *
     * @param HTTPRequest $request
     *
     * @return HTTPResponse
     */
    public function index($request)
    {
        return $this->switch($request);
    }

    /**
     * set mode and then.
     *
     * @param HTTPRequest $request
     *
     * @return HTTPResponse
     */
    public function switch($request)
    {
        $owner = $this;
        if (LeftAndMainDarkThemeApi::is_dark_mode()) {
            LeftAndMainDarkThemeApi::set_display_mode('Light');
        } else {
            LeftAndMainDarkThemeApi::set_display_mode('Dark');
        }

        return $owner->redirect('/admin/myprofile#Root_Cms');
    }

    public function setlightmode($request): HTTPResponse
    {
        $owner = $this;
        LeftAndMainDarkThemeApi::set_display_mode('Light');

        return $owner->redirect('admin/myprofile#Root_Cms');
    }

    public function setdarkmode($request): HTTPResponse
    {
        $owner = $this;
        LeftAndMainDarkThemeApi::set_display_mode('Dark');

        return $owner->redirect('admin/myprofile#Root_Cms');
    }
}
