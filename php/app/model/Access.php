<?php

namespace app\model;

/**
 * Access 模型
 *
 * @package app\model
 *
 * @property int    id
 * @property string name
 * @property string method     授权对应的请求方法
 * @property string uri        授权对应的请求路径
 * @property string controller 控制器
 * @property string action     动作方法
 * @property string deletedat
 */
class Access extends Base
{
    public $timestamps = false;

}