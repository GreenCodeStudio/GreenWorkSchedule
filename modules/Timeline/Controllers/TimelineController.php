<?php

namespace Timeline\Controllers;

use Authorization\Authorization;
use Authorization\Permissions;
use Common\PageStandardController;
use Core\Exceptions\NotFoundException;

class TimelineController extends PageStandardController
{

    function index()
    {
        $this->addView('Timeline', 'Timeline');
        $this->pushBreadcrumb(['title' => 'Timeline', 'url' => '/Timeline']);

    }
}
