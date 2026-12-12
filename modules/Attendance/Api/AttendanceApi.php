<?php
namespace Attendance\Api;

use MKrawczyk\FunQuery\FunQuery;

class AttendanceApi extends \Core\ApiController
{
/**
     * @ApiEndpoint(
 *   'type' => 'get',
 *   'url' => 'Attendance',
 *   'tags' =>
 *   array (
 *     0 => 'Attendance',
 *   ),
 *   'description' => 'Get list of Attendance',
 *   'responses' =>
 *   array (
 *     200 =>
 *     array (
 *       'content' =>
 *       array (
 *         'application/json' =>
 *         array (
 *           'schema' =>
 *           array (
 *             'type' => 'array',
 *             'items' =>
 *             array (
 *               'type' => 'object',
 *               'properties' =>
 *               array (
 *                 'id' =>
 *                 array (
 *                   'type' => 'integer',
 *                   'format' => NULL,
 *                 ),
 *                 'worker_id' =>
 *                 array (
 *                  'type' => 'integer',
 *                   'format' => NULL,
 *                 ),
 *                 'startUser_id' =>
 *                 array (
 *                   'type' => 'integer',
 *                   'format' => NULL,
 *                 ),
 *                 'endUser_id' =>
 *                 array (
 *                  'type' => 'integer',
 *                   'format' => NULL,
 *                 ),
 *                 'startAdded' =>
 *                 array (
 *                   'type' => 'string',
 *                   'format' => 'date-time',
 *                 ),
 *                 'startWorker' =>
 *                 array (
 *                   'type' => 'string',
 *                   'format' => 'date-time',
 *                 ),
 *                 'startSupervisor' =>
 *                 array (
 *                   'type' => 'string',
 *                   'format' => 'date-time',
 *                 ),
 *                 'endAdded' =>
 *                 array (
 *                   'type' => 'string',
 *                   'format' => 'date-time',
 *                 ),
 *                 'endWorker' =>
 *                 array (
 *                   'type' => 'string',
 *                   'format' => 'date-time',
 *                 ),
 *                 'endSupervisor' =>
 *                 array (
 *                   'type' => 'string',
 *                   'format' => 'date-time',
 *                 ),
 *               ),
 *             ),
 *           ),
 *         ),
 *       ),
 *     ),
 *   ),
 * )
     **/
    public function getList()
    {
        $this->will('Attendance', 'show');
        $Attendance = new \Attendance\Attendance();
        $ret=$Attendance->getAll();
        foreach ($ret as $x){
            $x->_links=['details'=>['href'=>"/Attendance/{$x->id}"]];
        }
        return $ret;
    }

    /**
     * @ApiEndpoint(
 *   'type' => 'get',
 *   'url' => 'Attendance/{id}',
 *   'tags' =>
 *   array (
 *     0 => 'Attendance',
 *   ),
 *   'description' => 'Get one Attendance',
 *   'parameters' =>
 *   array (
 *     0 =>
 *     array (
 *       'name' => 'id',
 *       'in' => 'path',
 *       'required' => true,
 *     ),
 *   ),
 *   'responses' =>
 *   array (
 *     200 =>
 *     array (
 *       'content' =>
 *       array (
 *         'application/json' =>
 *         array (
 *           'schema' =>
 *           array (
 *             'type' => 'object',
 *             'properties' =>
 *             array (
 *               'id' =>
 *               array (
 *                 'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'worker_id' =>
 *               array (
 *                'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'startUser_id' =>
 *               array (
 *                'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'endUser_id' =>
 *               array (
 *                'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'startAdded' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'startWorker' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'startSupervisor' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'endAdded' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'endWorker' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'endSupervisor' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *             ),
 *           ),
 *         ),
 *       ),
 *     ),
 *   ),
 * )
     **/
    public function getOneById(int $id)
    {
        $this->will('Attendance', 'show');
        $Attendance = new \Attendance\Attendance();
        return $Attendance->getById($id);
    }
     /**
     * @ApiEndpoint(
 *   'type' => 'post',
 *   'url' => 'Attendance',
 *   'tags' =>
 *   array (
 *     0 => 'Attendance-Attendance',
 *   ),
 *   'description' => 'Insert one Attendance',
 *   'requestBody' =>
 *   array (
 *     'content' =>
 *     array (
 *       'application/json' =>
 *       array (
 *         'schema' =>
 *         array (
 *           'type' => 'object',
 *           'properties' =>
 *           array (
 *             'id' =>
 *             array (
 *               'type' => 'integer',
 *               'format' => NULL,
 *             ),
 *             'worker_id' =>
 *             array (
 *              'type' => 'integer',
 *               'format' => NULL,
 *             ),
 *             'startUser_id' =>
 *             array (
 *             'type' => 'integer',
 *               'format' => NULL,
 *             ),
 *             'endUser_id' =>
 *             array (
 *             'type' => 'integer',
 *               'format' => NULL,
 *             ),
 *             'startAdded' =>
 *             array (
 *               'type' => 'string',
 *               'format' => 'date-time',
 *             ),
 *             'startWorker' =>
 *             array (
 *               'type' => 'string',
 *               'format' => 'date-time',
 *             ),
 *             'startSupervisor' =>
 *             array (
 *               'type' => 'string',
 *               'format' => 'date-time',
 *             ),
 *             'endAdded' =>
 *             array (
 *               'type' => 'string',
 *               'format' => 'date-time',
 *             ),
 *             'endWorker' =>
 *             array (
 *               'type' => 'string',
 *               'format' => 'date-time',
 *             ),
 *             'endSupervisor' =>
 *             array (
 *               'type' => 'string',
 *               'format' => 'date-time',
 *             ),
 *           ),
 *         ),
 *       ),
 *     ),
 *   ),
 *   'responses' =>
 *   array (
 *     200 =>
 *     array (
 *       'content' =>
 *       array (
 *         'application/json' =>
 *         array (
 *           'schema' =>
 *           array (
 *             'type' => 'object',
 *             'properties' =>
 *             array (
 *               'id' =>
 *               array (
 *                 'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'worker_id' =>
 *               array (
 *                'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'startUser_id' =>
 *               array (
 *                'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'endUser_id' =>
 *               array (
 *                 'type' => 'integer',
 *                 'format' => NULL,
 *               ),
 *               'startAdded' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'startWorker' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'startSupervisor' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'endAdded' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'endWorker' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *               'endSupervisor' =>
 *               array (
 *                 'type' => 'string',
 *                 'format' => 'date-time',
 *               ),
 *             ),
 *           ),
 *         ),
 *       ),
 *     ),
 *   ),
 * )
     **/
}
