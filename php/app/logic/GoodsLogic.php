<?php

namespace app\logic;

use app\model\Good;
use app\service\StatusCode;

class GoodsLogic extends Base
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
        $title       = $data['title'] ?? '';
        $cover       = $data['cover'] ?? '';
        $status      = $data['status'] ?? 0;
        $costPrice   = $data['costPrice'] ?? 0;
        $marketPrice = $data['marketPrice'] ?? 0;
        $price       = $data['price'] ?? 0;
        $stock       = $data['stock'] ?? 0;
        $alarmStock  = $data['alarmStock'] ?? 0;
        $categoryId  = $data['categoryId'] ?? 0;
        $merchantId  = $data['merchantId'] ?? 0;
        $brandId     = $data['brandId'] ?? 0;
        $expressFee  = $data['expressFee'] ?? 0;
        $specData    = $data['specData'] ?? [];

        // 新增
        if ($isCreate) {
            $exists = Good::query()
                          ->where('title', '=', $title)
                          ->first();
            if ($exists) {
                return StatusCode::GoodsNameAlreadyExist;
            }
            $model = new Good();
        } else {
            $exists = Good::query()
                          ->where('title', '=', $title)
                          ->where('id', '<>', $id)
                          ->first();
            if ($exists) {
                return StatusCode::GoodsNameAlreadyExist;
            }
            $model = Good::find($id);
        }

        if ($specData) {

        }

        $model->title       = $title;
        $model->cover       = $cover;
        $model->status      = $status;
        $model->costPrice   = $costPrice;
        $model->marketPrice = $marketPrice;
        $model->price       = $price;
        $model->stock       = $stock;
        $model->alarmStock  = $alarmStock;
        $model->categoryId  = $categoryId;
        $model->merchantId  = $merchantId;
        $model->brandId     = $brandId;
        $model->expressFee  = $expressFee;
        $model->specData    = $specData;
        $model->save();

        return ['id' => $model->id];
    }
}