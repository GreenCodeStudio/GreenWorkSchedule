<?php

namespace Timeline\Ajax;

use Authorization\Authorization;
use Common\PageAjaxController;
use User\User;
use WorkSchedule\WorkScheduleItem;

class TimelineAjax extends PageAjaxController
{
    public function get(\DateTime $start, \DateTime $end)
    {
        $users = (new User())->getForTimeline();
        $workScheduleItems = (new WorkScheduleItem())->getForTimeline($start, $end);
        return ['users' => $users, 'workScheduleItems' => $workScheduleItems];
    }
}
