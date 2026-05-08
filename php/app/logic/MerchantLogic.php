<?php

namespace app\logic;

use app\model\Merchant;
use app\service\StatusCode;

class MerchantLogic extends Base
{

    /**
     * 保存商户数据
     *
     * @param  array       $data
     * @param  string|int  $id
     * @param  bool        $isCreate
     *
     * @return array|int
     */
    public function save(array $data, string|int $id = 0, bool $isCreate = false): array|int
    {
        $name   = $data['name'] ?? '';
        $status = $data['status'] ?? 0;

        // 新增
        if ($isCreate) {
            $exists = Merchant::query()
                              ->where('name', '=', $name)
                              ->first();
            if ($exists) {
                return StatusCode::MerchantNameAlreadyExist;
            }
            $project = new Merchant();
        } else {
            $exists = Merchant::query()
                              ->where('name', '=', $name)
                              ->where('id', '<>', $id)
                              ->first();
            if ($exists) {
                return StatusCode::MerchantNameAlreadyExist;
            }
            $project = Merchant::find($id);
        }

        $project->name   = $name;
        $project->status = $status;
        $project->save();

        return ['id' => $project->id];
    }
}