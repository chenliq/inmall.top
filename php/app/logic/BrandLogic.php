<?php

namespace app\logic;

use app\model\Brand;
use app\service\StatusCode;

class BrandLogic extends Base
{

    /**
     * 保存品牌数据
     *
     * @param  array       $data
     * @param  string|int  $id
     * @param  bool        $isCreate
     *
     * @return array|int
     */
    public function save(array $data, string|int $id = 0, bool $isCreate = false): array|int
    {
        $name       = $data['name'] ?? '';
        $status     = $data['status'] ?? 0;
        $merchantId = $data['merchantId'] ?? 0;

        // 新增
        if ($isCreate) {
            $exists = Brand::query()
                           ->where('name', '=', $name)
                           ->first();
            if ($exists) {
                return StatusCode::BrandNameAlreadyExist;
            }
            $project = new Brand();
        } else {
            $exists = Brand::query()
                           ->where('name', '=', $name)
                           ->where('id', '<>', $id)
                           ->first();
            if ($exists) {
                return StatusCode::BrandNameAlreadyExist;
            }
            $project = Brand::find($id);
        }

        $project->merchantId = $merchantId;
        $project->name       = $name;
        $project->status     = $status;
        $project->save();

        return ['id' => $project->id];
    }
}