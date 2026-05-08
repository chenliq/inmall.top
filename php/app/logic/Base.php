<?php

namespace app\logic;

use app\enum\App;
use app\service\StatusCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Base implements BaseInterface
{
    public int     $pageNo    = 1;
    public int     $pageSize  = 20;
    public ?string $name      = null;
    public ?string $modelName = null;

    public function __construct()
    {
        if (!$this->name) {
            $this->name = str_replace('Logic', '', getClassBaseName(static::class));
        }
        if (!$this->modelName) {
            $this->modelName = '\app\model\\' . $this->name;
        }
    }

    public function baseList(Builder $query, $orderBy = ['id', 'desc'], $onlyReturnList = false): array
    {
        $total  = $query->count();
        $offset = ($this->pageNo - 1) * $this->pageSize;
        $list   = $query->skip($offset)
                        ->take($this->pageSize)
                        ->orderBy($orderBy[0], $orderBy[1])
                        ->get()
                        ->toArray();

        if ($onlyReturnList) {
            return $list;
        }

        return [
            'total'    => $total,
            'pageNo'   => $this->pageNo,
            'pageSize' => $this->pageSize,
            'list'     => $list,
        ];
    }

    /**
     * 获取空列表数据
     *
     * @return int[]
     */
    public function getEmptyList(): array
    {
        return [
            'total'    => 0,
            'pageNo'   => 1,
            'pageSize' => $this->pageSize,
            'list'     => [],
        ];
    }

    public function getList(string $name = ''): array
    {
        $query = call_user_func_array([$this->modelName, 'query'], []);
        if ($name) {
            $query->where('name', $name);
        }

        //$query->orderBy('status', 'desc');

        return $this->baseList($query);
    }

    public function save(array $data, string|int $id = 0, bool $isCreate = false): array|int
    {
        return [];
    }

    public function get(int|string $id = 0): int|Model
    {
        if (!$id) {
            return StatusCode::NotFound;
        }
        $model = call_user_func_array([$this->modelName, 'find'], [$id]);

        if (!$model) {
            return StatusCode::NotFound;
        } else {
            return $model;
        }
    }

    public function delete($ids): int
    {
        $query = call_user_func_array([$this->modelName, 'query'], []);
        if (isDigit($ids)) {
            $result = $query->where(['id' => $ids])
                            ->delete();
        } elseif (is_array($ids)) {
            $result = $query->whereIn('id', $ids)
                            ->delete();
        } else {
            $result = false;
        }
        if ($result) {
            return StatusCode::Success;
        } elseif ($result === 0) {
            return StatusCode::{'Delete' . Str::plural($this->name) . 'IsNotExist'};
        } else {
            return StatusCode::DeleteFailed;
        }
    }
}