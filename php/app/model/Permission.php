<?php

namespace app\model;

use app\enum\App;
use app\enum\Status;

/**
 * Permission 模型
 *
 * @package app\model
 *
 * @property int    id
 * @property string name       权限名
 * @property string code       标志符
 * @property string method     对应接口请求的方法
 * @property string uri        对应接口路由地址
 * @property string route_name 对应接口路由名称
 * @property string routeName  对应接口路由名称
 * @property string icon       菜单对应的图标样式，前端用
 * @property bool   is_menu    是否菜单
 * @property bool   isMenu     是否菜单
 * @property int    layer      层级
 * @property int    pid        对应接口路由名称
 * @property int    seq_id
 * @property int    seqId     
 * @property bool   status
 */
class Permission extends Base
{
    public $timestamps = false;
}
