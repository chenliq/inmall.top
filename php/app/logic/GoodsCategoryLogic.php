<?php

namespace app\logic;

use app\model\GoodsCategory;
use app\service\StatusCode;

class GoodsCategoryLogic extends Base
{

    /**
     * 保存数据
     *
     * @param  array       $data
     * @param  string|int  $id
     * @param  bool        $isCreate
     *
     * @return array|int
     */
    public function save(array $data, string|int $id = 0, bool $isCreate = false): array|int
    {
        $pid    = $data['pid'] ?? 0;
        $layer  = $data['layer'] ?? 1;
        $name   = $data['name'] ?? '';
        $image  = $data['image'] ?? '';
        $status = $data['status'] ?? 0;

        // 新增
        if ($isCreate) {
            $exists = GoodsCategory::query()
                                   ->where('pid', '=', $pid)
                                   ->where('name', '=', $name)
                                   ->first();
            if ($exists) {
                return StatusCode::GoodsCategoryNameAlreadyExist;
            }
            $model = new GoodsCategory();
        } else {
            $exists = GoodsCategory::query()
                                   ->where('pid', '=', $pid)
                                   ->where('name', '=', $name)
                                   ->where('id', '<>', $id)
                                   ->first();
            if ($exists) {
                return StatusCode::GoodsCategoryNameAlreadyExist;
            }
            $model = GoodsCategory::find($id);
        }

        $model->pid    = $pid;
        $model->layer  = $layer;
        $model->name   = $name;
        $model->image   = $image;
        $model->status = $status;
        $model->save();

        return ['id' => $model->id];
    }
}