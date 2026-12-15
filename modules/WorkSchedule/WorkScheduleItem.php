<?php

namespace WorkSchedule;

use Authorization\Authorization;
use CommonBase\UniversalExporter\UeItem;
use CommonBase\UniversalExporter\UniversalExporter;
use User\Repository\UserRepository;
use WorkSchedule\Repository\WorkScheduleItemRepository;

class WorkScheduleItem extends \Core\BussinesLogic
{
    public function __construct()
    {
        $this->defaultDB = new WorkScheduleItemRepository();
    }

    public function getDataTable($options)
    {
        return $this->defaultDB->getDataTable($options);
    }

    public function update(int $id, $data)
    {
        $filtered = $this->filterData($data);
        $this->defaultDB->update($id, $filtered);
        \Core\WebSocket\Sender::sendToUsers(["WorkSchedule", "WorkScheduleItem", "Update", $id]);
    }

    protected function filterData($data)
    {
        $ret = [];
        $ret['user_id'] = $data->user_id ?? $data->user;
        $ret['work_schedule_id'] = empty($data->work_schedule_id) ? null : $data->work_schedule_id;
        $ret['start'] = $data->date.' '.$data->start;
        $ret['end'] = $data->date.' '.$data->end;
        if ($ret['end'] <= $ret['start']) {
            $end = new \DateTime($ret['end']);
            $end->modify('+1 day');
            $ret['end'] = $end->format('Y-m-d H:i:s');
        }

        return $ret;
    }

    public function insert($data): int
    {
        $filtered = $this->filterData($data);

        $id = $this->defaultDB->insert($filtered);
        if (!empty($data->comment)) {
            (new \Comment\Comment())->insert('WorkScheduleItem', $id, Authorization::getUserId(), (object)['contentPlainText' => $data->comment]);
        }
        \Core\WebSocket\Sender::sendToUsers(["WorkSchedule", "WorkScheduleItem", "Insert", $id]);
        return $id;
    }

    public function getAll()
    {
        return $this->defaultDB->getAll();
    }

    public function getSelects()
    {
        $ret = [];
        $user = new UserRepository();
        $ret["user"] = $user->getSelect();
        return $ret;
    }

    public function export(string $type, object $options)
    {
        $options->start = 0;
        $options->limit = 1000000;
        $rows = $this->defaultDB->getDataTable($options)['rows'];
        return (new UniversalExporter('WorkScheduleItem'))->export($type, $rows, fn($row) => [new UeItem('start', 'Start', $row->start), new UeItem('end', 'End', $row->end)]);
    }

    public function getToEdit(int $id)
    {
        $ret = $this->defaultDB->getById($id);
        $ret->date = substr($ret->start, 0, 10);
        $ret->start = substr($ret->start, 11);
        $ret->end = substr($ret->end, 11);
        return $ret;
    }

    public function getNextByUserId($getUserId)
    {
        return $this->defaultDB->getNextByUserId($getUserId);
    }
    public function getForTimeline(\DateTime $start, \DateTime $end)
    {
        return $this->defaultDB->getForTimeline($start, $end);
    }
}
