<?php

namespace WorkSchedule\Api;

use ApiEndpoint;

class WorkScheduleItemApi extends \Core\ApiController
{
    #[ApiEndpoint(
        type: 'get',
        url: 'WorkScheduleItem',
        tags: ['WorkSchedule'],
        description: 'List work schedule (timesheet). ',
        responses: [
            200 => [
                'content' => [
                    'application/json' => [
                        'schema' => [
                            'type' => 'array',
                            'items' => [
                                'type' => 'object',
                                'properties' => [
                                    'id' => [
                                        'type' => 'integer',
                                        'format' => null,
                                    ],
                                    'user' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'id' => [
                                                'type' => 'integer',
                                                'format' => null,
                                            ],
                                            'firstName' => [
                                                'type' => 'string',
                                                'format' => null,
                                            ],
                                            'lastName' => [
                                                'type' => 'string',
                                                'format' => null,
                                            ],
                                        ],
                                    ],
                                    'work_schedule_id' => [
                                        'type' => 'integer',
                                        'format' => null,
                                    ],
                                    'start' => [
                                        'type' => 'string',
                                        'format' => 'date-time',
                                    ],
                                    'end' => [
                                        'type' => 'string',
                                        'format' => 'date-time',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    )]
    public function getList()
    {
        $this->will('WorkScheduleItem', 'show');
        $WorkScheduleItem = new \WorkSchedule\WorkScheduleItem();
        return $WorkScheduleItem->getAll();
    }

    #[ApiEndpoint(
        type: 'get',
        url: 'WorkScheduleItem/{id}',
        tags: ['WorkSchedule'],
        description: 'Get one WorkScheduleItem',
        responses: [
            200 => [
                'content' => [
                    'application/json' => [
                        'schema' => [
                            'type' => 'object',
                            'properties' => [
                                'id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'user_id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'work_schedule_id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'start' => [
                                    'type' => 'string',
                                    'format' => 'date-time',
                                ],
                                'end' => [
                                    'type' => 'string',
                                    'format' => 'date-time',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        parameters: [
            [
                'name' => 'id',
                'in' => 'path',
                'required' => true,
            ],
        ],
    )]
    public function getOneById(int $id)
    {
        $this->will('WorkScheduleItem', 'show');
        $WorkScheduleItem = new \WorkSchedule\WorkScheduleItem();
        return $WorkScheduleItem->getById($id);
    }

    #[ApiEndpoint(
        type: 'post',
        url: 'WorkScheduleItem',
        tags: ['WorkSchedule'],
        description: 'Insert one WorkScheduleItem',
        responses: [
            200 => [
                'content' => [
                    'application/json' => [
                        'schema' => [
                            'type' => 'object',
                            'properties' => [
                                'id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'user_id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'work_schedule_id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'start' => [
                                    'type' => 'string',
                                    'format' => 'date-time',
                                ],
                                'end' => [
                                    'type' => 'string',
                                    'format' => 'date-time',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        requestBody: [
            'content' => [
                'application/json' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'user_id' => [
                                'type' => 'integer',
                                'format' => null,
                                'description'=>'Id from User table',
                            ],
                            'work_schedule_id' => [
                                'type' => 'integer',
                                'format' => null,
                                'description'=>'Can be null',
                            ],
                            'start' => [
                                'type' => 'string',
                                'format' => 'date-time',
                                'description'=>'Datetime format: YYYY-MM-DD HH:MM:SS',
                            ],
                            'end' => [
                                'type' => 'string',
                                'format' => 'date-time',
                                'description'=>'Datetime format: YYYY-MM-DD HH:MM:SS',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    )]
    public function insert($data)
    {
        $this->will('WorkScheduleItem', 'add');
        $WorkScheduleItem = new \WorkSchedule\WorkScheduleItem();
        $id = $WorkScheduleItem->insert($data);
        return $WorkScheduleItem->getById($id);
    }

    #[ApiEndpoint(
        type: 'put',
        url: 'WorkScheduleItem/{id}',
        tags: ['WorkSchedule'],
        description: 'Insert one WorkScheduleItem',
        parameters: [
            [
                'name' => 'id',
                'in' => 'path',
                'required' => true,
            ],
        ],
        requestBody: [
            'content' => [
                'application/json' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'format' => null,
                            ],
                            'user_id' => [
                                'type' => 'integer',
                                'format' => null,
                            ],
                            'work_schedule_id' => [
                                'type' => 'integer',
                                'format' => null,
                            ],
                            'start' => [
                                'type' => 'string',
                                'format' => 'date-time',
                            ],
                            'end' => [
                                'type' => 'string',
                                'format' => 'date-time',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        responses: [
            200 => [
                'content' => [
                    'application/json' => [
                        'schema' => [
                            'type' => 'object',
                            'properties' => [
                                'id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'user_id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'work_schedule_id' => [
                                    'type' => 'integer',
                                    'format' => null,
                                ],
                                'start' => [
                                    'type' => 'string',
                                    'format' => 'date-time',
                                ],
                                'end' => [
                                    'type' => 'string',
                                    'format' => 'date-time',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    )]
    public function update($data, int $id)
    {
        $this->will('WorkScheduleItem', 'edit');
        $WorkScheduleItem = new \WorkSchedule\WorkScheduleItem();
        $WorkScheduleItem->update($id, $data);
        return $WorkScheduleItem->getById($id);
    }

}
