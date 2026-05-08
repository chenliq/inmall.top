<?php

namespace app\model\observers;

use app\model\Account as AccountModel;

class Account
{

    /**
     * 创建记录前执行
     *
     * @param  AccountModel $model
     */
    public function saving(AccountModel $model): void
    {
    }

    /**
     * 数据保存后（created or updated）执行
     *
     * @param  AccountModel $model
     *
     * @return bool
     */
    public function saved(AccountModel $model): bool
    {
        return true;
    }

}