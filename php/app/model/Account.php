<?php

namespace app\model;

use app\enum\App;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Account 模型
 *
 * @package app\model
 *
 * @property int    id
 * @property string name          账号名
 * @property string nick          昵称
 * @property string realname
 * @property string password      密码sha1后的值
 * @property string salt          密码盐
 * @property string otp_key       OTP key
 * @property string otpKey        OTP key
 * @property bool   otp_binding   OTP是否已绑定验证
 * @property bool   otpBinding    OTP是否已绑定验证
 * @property bool   dept_id       所属部门ID
 * @property bool   deptId        所属部门ID
 * @property bool   mobile        手机号
 * @property bool   status        账号状态:0-未激活,1-正常
 * @property string last_login_ip 上次登录IP
 * @property string lastLoginIp   上次登录IP
 * @property string last_login_at 上次登录时间
 * @property string lastLoginAt   上次登录时间
 * @property string created_at    账号创建时间
 * @property string createdAt     账号创建时间
 * @property string updated_at    更新时间
 * @property string updatedAt     更新时间
 * @property string deleted_at    删除时间
 * @property string deletedAt     删除时间
 * @property array  roles         角色列表
 * @property array  roleIds       角色ID列表
 */
class Account extends Base
{
    use SoftDeletes;

    protected $hidden = ['password', 'salt', 'otp_key', 'deleted_at'];
    
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'admin_user_roles', 'user_id', 'role_id');
    }
    
    public function roleIds(): HasMany
    {
        return $this->hasMany(AccountRole::class, 'account_id', 'id')
                    ->select(['account_id', 'role_id']);
    }

    public function others(): HasOne
    {
        return $this->hasOne(AccountAssociatedOther::class, 'id', 'id');
    }
    
}
