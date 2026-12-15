<?php

namespace WorkSchedule\Repository;

use Core\Database\DB;
use Exception;


class WorkScheduleItemRepository extends \Core\Repository
{

    public function __construct()
    {
        $this->archiveMode = static::ArchiveMode_OnlyExisting;
    }

    public function defaultTable(): string
    {
        return 'work_schedule_item';
    }

    public function getDataTable($options)
    {
        $sqlParams = [];
        $filterSql = $this->generateColumnFilterSql($options->columnFilters, $this->datatableColumnMap(), $sqlParams);
        $start = (int)$options->start;
        $limit = (int)$options->limit;
        $sqlOrder = $this->getOrderSQL($options);
        $rows = DB::funquery("
SELECT wsi.id, wsi.start, wsi.end, wsi.user_id, json_object('id',wsi.user_id, 'name',u.name, 'surname',u.surname, 'color', up.value) as user 
FROM work_schedule_item wsi 
JOIN user u ON u.id = wsi.user_id 
    LEFT JOIN user_preferences up ON up.id_user = u.id AND up.name = 'Common.color'
    WHERE $filterSql
    $sqlOrder 
    LIMIT $start,$limit", $sqlParams)->map(fn($row) => (object)[...(array)$row, 'user' => json_decode($row->user)])->toArray();
        $total = DB::get("SELECT count(*) as count FROM work_schedule_item WHERE $filterSql", $sqlParams)[0]->count;
        return ['rows' => $rows, 'total' => $total];
    }
    private function datatableColumnMap()
    {
        return['id' => 'id', 'user_id' => 'user_id', 'work_schedule_id' => 'work_schedule_id', 'start' => 'start', 'end' => 'end'];}
    private function getOrderSQL($options)
    {
        if (empty($options->sort))
            return "";
        else {
            $mapping = $this->datatableColumnMap();
            if (empty($mapping[$options->sort->col]))
                throw new Exception();
            return ' ORDER BY '.DB::safeKey($mapping[$options->sort->col]).' '.($options->sort->desc ? 'DESC' : 'ASC').' ';
        }
    }

    public function getForUserSummary($startRange, $endRange, $workerId)
    {
        return DB::get("SELECT * FROM work_schedule_item WHERE user_id = ? AND date(start) BETWEEN ? AND ? ORDER BY start", [$workerId, $startRange, $endRange]);
    }

    public function getById(int $id)
    {
        $item = DB::get("SELECT wsi.*, json_object('id',u.id, 'name',u.name, 'surname',u.surname) as user
FROM work_schedule_item wsi
JOIN user u ON u.id = wsi.user_id
         WHERE wsi.id = ?", [$id])[0] ?? null;
        if($item) {
            $item->user = json_decode($item->user);
        }
        return $item;
    }

    public function getNextByUserId($userId, $limit=5)
    {
        return DB::get("SELECT wsi.*, count(c.id) as commentsCount, group_concat(c.contentPlainText ORDER BY c.added ASC) as firstComment
FROM work_schedule_item wsi 
LEFT JOIN comment c ON c.object_type = 'WorkScheduleItem' AND c.object_id = wsi.id
WHERE wsi.user_id = ? AND end > NOW() 
GROUP BY wsi.id
ORDER BY wsi.start ASC LIMIT ".$limit, [$userId]);
    }

    public function getAllForUser($target_user_id)
    {
        return DB::get("SELECT wsi.*, u.name as user_name, u.surname as user_surname
FROM work_schedule_item wsi
JOIN user u ON u.id = wsi.user_id
         WHERE wsi.user_id = ? AND wsi.is_archived = 0", [$target_user_id]);
    }
    public function getAll()
    {
        return DB::get("SELECT wsi.*, u.name as user_name, u.surname as user_surname
FROM work_schedule_item wsi
JOIN user u ON u.id = wsi.user_id
         WHERE wsi.is_archived = 0", []);
    }

    public function getForTimeline(\DateTime $start, \DateTime $end)
    {
        return DB::funquery("SELECT wsi.*, DATE_FORMAT( wsi.start, '%Y-%m-%dT%TZ') as start,DATE_FORMAT( wsi.end, '%Y-%m-%dT%TZ') as end
         FROM work_schedule_item wsi
         WHERE wsi.is_archived = 0", [])->toAssocArray(fn($row) => $row->id);
    }
}
