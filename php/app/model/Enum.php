<?php

namespace app\model;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Enum 模型
 *
 * @package app\model
 *
 * @property bool   id
 * @property string title          后台展示标题
 * @property string name           含命名空间的类名，不含 app\enum 部分
 * @property bool   use_base_trait 是否引入基础trait
 * @property bool   useBaseTrait   是否引入基础trait
 * @property bool   use_list       是否使用列表
 * @property bool   useList        是否使用列表
 * @property bool   to_select      是否使用枚举下拉框
 * @property bool   toSelect       是否使用枚举下拉框
 * @property string created_at     创建时间
 * @property string createdAt      创建时间
 * @property string updated_at     更新时间
 * @property string updatedAt      更新时间
 * @property string deleted_at     删除时间
 * @property string deletedAt      删除时间
 */
class Enum extends Base
{

    public function items(): HasMany
    {
        return $this->hasMany(EnumItem::class)
                    ->select(['enum_id', 'name', 'text', 'value']);
    }

}