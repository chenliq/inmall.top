<?php

namespace app\admin\logic;

use app\enum\Status;
use app\enum\task\Status as TaskStatus;
use app\enum\task\Type;
use app\model\Project;
use app\model\ProjectAccount;
use app\model\Task;
use app\model\TaskCopy;
use app\model\TaskFollow;
use support\Context;
use support\Db;

class IndexLogic
{
    public function getHome(): array
    {
        $accountId = Context::get('account')->id;

        Db::enableQueryLog();
        $where       = [
            'assign_to' => $accountId,
            'type'      => Type::Task,
        ];
        $statuses    = [TaskStatus::Waiting, TaskStatus::Doing, TaskStatus::Pause];
        $myTaskCount = Task::where($where)->whereIntegerInRaw('status', $statuses)->count();

        $where['type'] = Type::Bug;
        $myBugCount    = Task::where($where)->whereIntegerInRaw('status', $statuses)->count();

        $copyToMeCount = Task::from('tasks as t')
                             ->join(TaskCopy::getTableName() . ' as c', 'c.task_id', '=', 't.id')
                             ->where(['c.account_id' => $accountId])
                             ->whereIntegerInRaw('t.status', $statuses)
                             ->count();

        $myFollowTaskCount = Task::from('tasks', 't')
                                 ->join(TaskFollow::getTableName() . ' as f', 'f.task_id', '=', 't.id')
                                 ->where(['f.account_id' => $accountId])
                                 ->whereIntegerInRaw('t.status', $statuses)
                                 ->count();

        $limitProjectCount         = 10;
        $query                     = Project::from('projects', 'p')
                                            ->join(ProjectAccount::getTableName() . ' as pa',
                                                   'pa.project_id',
                                                   '=',
                                                   'p.id')
                                            ->where('pa.account_id', '=', $accountId);
        $myParticipantProjectCount = $query->count();
        if ($myParticipantProjectCount) {
            $myParticipantProjects = $query->limit($limitProjectCount)
                                           ->where('status', Status::Enable)
                                           ->orderBy('p.seq_id')
                                           ->get(['p.id', 'p.name', 'p.code', 'p.director'])
                                           ->toArray();
        } else {
            $myParticipantProjects = [];
        }
        $hasMoreProject = ($myParticipantProjectCount > $limitProjectCount);

        dump(Db::getQueryLog());
        Db::flushQueryLog();

        return [
            'myTaskCount'       => $myTaskCount,
            'myBugCount'        => $myBugCount,
            'copyToMeCount'     => $copyToMeCount,
            'myFollowTaskCount' => $myFollowTaskCount,

            'hasMoreProject'        => $hasMoreProject,
            'myParticipantProjects' => $myParticipantProjects,
        ];
    }
}