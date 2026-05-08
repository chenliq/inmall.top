<?php

namespace app\logic;

use app\enum\App;
use app\enum\Status;
use app\model\Account;
use app\model\AccountRole;
use app\model\Permission;
use app\model\Role;
use app\model\RolePermission;
use app\service\AES;
use app\service\DateTime;
use app\service\StatusCode;
use app\service\Token;
use Illuminate\Support\Str;
use support\Db;
use support\Redis;
use support\Request;
use support\Context;

class AccountLogic extends Base
{

    public function get(null|int|string $id = null, ?string $name = null, $useCache = true): int|Account
    {
        if ($id) {
            $key = $this->getKey($id);
        } elseif ($name) {
            $key = $this->getAccountNameKey($name);
        } else {
            return StatusCode::BadArgument;
        }

        if ($useCache) {
            $account = Redis::hGetAll($key);
            if ($account) {
                $model         = new Account($account);
                $model->exists = true;

                return $model;
            }
        }

        if ($id) {
            $account = Account::find($id);
        } else {
            $account = Account::fetchOne(['name' => $name]);
        }

        if (!$account) {
            return StatusCode::NotFound;
        } else {
            return $account;
        }
    }

    /**
     * 保存后台账号数据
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
        $nick   = $data['nick'] ?? '';
        $status = $data['status'] ?? 0;
        $mobile = $data['mobile'] ?? 0;

        // 新增用户
        if ($isCreate) {
            $password = $data['password'] ?? '';

            $where  = [
                'name' => $name,
            ];
            $exists = Account::query()->where($where)->first();
            if ($exists) {
                return StatusCode::AccountNameAlreadyExist;
            }

            $account = new Account();

            $account->name = $name;

            $salt     = Str::random(10);
            $password = $this->hashPassword($password, $salt);

            $account->password = $password;
            $account->salt     = $salt;
        } else {
            $account = Account::find($id);
        }

        $account->nick   = $nick;
        $account->mobile = $mobile;
        $account->status = $status;
        $account->save();

        return ['id' => $account->id];
    }

    public function delete($ids): int
    {
        if (
            (isDigit($ids) && $ids == App::SUPER_ADMIN_ID) ||
            (is_array($ids) && in_array(App::SUPER_ADMIN_ID, $ids))
        ) {
            return StatusCode::CannotDeleteSuperAdmin;
        }

        return parent::delete($ids);
    }

    public function changePassword(array $data, $isMine): array|int
    {
        $account = Account::find($data['id']);

        if (!$account) {
            return StatusCode::NotFound;
        }

        if ($isMine) {
            $oldPwd = $this->hashPassword($data['oldPassword'], $account->salt);
            if ($oldPwd != $account->password) {
                return StatusCode::PasswordVerifyFailed;
            }
        }

        $password = $data['password'];

        $salt     = Str::random(10);
        $password = $this->hashPassword($password, $salt);

        $account->password = $password;
        $account->salt     = $salt;
        $account->save();

        return StatusCode::Success;
    }

    public function login(array $data, Request $request): array|int
    {
        $username = $data['user'];
        $password = $data['pass'];

        $account = Account::fetchOne(['name' => $username]);
        if (!$account) {
            return StatusCode::NotFound;
        }

        $password = $this->hashPassword($password, $account->salt);
        if ($password != $account->password) {
            return StatusCode::LoginFailed;
        }
        if ($account->status == Status::Disable) {
            return StatusCode::AccountIsDisabled;
        }

        $account->lastLoginAt = DateTime::now();
        $account->lastLoginIp = $request->getRemoteIp();
        $account->save();

        Context::set('account', $account);

        $token = new Token();

        $data = $token->setData($this->toData($account));

        $this->cache($account);

        $aes = new AES();
        $aes->setKey($data['token'] . $aes->getKey());
        $id            = sprintf('%08d', $data['id']);
        $data['token'] .= '.' . $aes->encrypt($id) . '.' . $aes->getTag();
        return $data;
    }

    public function logout(): int
    {
        $token = Context::get('token');
        if (!$token) {
            return StatusCode::Unauthorized;
        }

        $result = $token->getHeaderToken();
        if (!$result) {
            return $result;
        }
        [$tokenStr, $id] = $result;

        return $token->remove($id, $tokenStr);
    }

    public function hashPassword($password, $salt): string
    {
        return sha1(md5($password) . md5($salt) . config('security.password_global_salt'));
    }

    public function toData(Account $account): array
    {
        return [
            'id'   => $account->id,
            'name' => $account->name,
            'nick' => $account->nick,
        ];
    }

    public function cache(Account|string|int $account): int
    {
        if (is_string($account) && empty($account)) {
            return StatusCode::AccountNameIsEmpty;
        } elseif (empty($account)) {
            return StatusCode::AccountNameIsEmpty;
        }

        if (isDigit($account)) {
            $account = Account::find($account);
        } elseif (is_string($account)) {
            $account = Account::fetchOne(['name' => $account]);
        }
        if (!$account) {
            return StatusCode::AccountIsNotExist;
        }

        $accountData = $account->toArray();

        Redis::hMSet($this->getKey($account->id), $accountData);

        return StatusCode::Success;
    }

    public function getKey($id): string
    {
        return 'a:' . $id;
    }

    public static function updateTokens($id, $token, ?int $exp = null): void
    {
        $key = 'atks:' . $id;
        if ($exp) {
            Redis::hSet($key, $token, $exp);
        } else {
            Redis::hDel($key, $token);
        }
    }

    /**
     * 获取用户名的缓存 KEY
     *
     * @param $name
     *
     * @return string
     */
    public function getAccountNameKey($name): string
    {
        return 'account:' . $name;
    }

    public function resetPwd($username, $password): array
    {
        if (!$username) {
            return [StatusCode::AccountNameIsEmpty, trans('AccountNameIsEmpty')];
        }

        if (!$password) {
            $password = Str::random(8);
        }

        /**
         * @var Account $account
         */
        $account = Account::fetchOne(['name' => $username]);
        if (!$account) {
            return [StatusCode::AccountIsNotExist, trans('AccountNameIsEmpty')];
        }

        $salt              = Str::random(12);
        $account->salt     = $salt;
        $account->password = $this->hashPassword($password, $salt);
        $account->save();

        return [StatusCode::Success, $password];
    }

    public function getRoleIds($accountId): array
    {
        return AccountRole::query()->where('account_id', $accountId)->pluck('role_id')->toArray();
    }

    public function hasRole($accountId, $roleId): bool
    {
        return RbacUserRole::query()
                           ->where(['account_id' => $accountId, 'role_id' => $roleId])
                           ->exists();
    }

    public function hasPermission($accountId, $method, $uri, $routeName = ''): bool
    {
        // 账号ID为1，默认拥有所有权限
        if ($accountId === App::SUPER_ADMIN_ID) {
            return true;
        }

        $roleIds = $this->getRoleIds($accountId);
        // 拥有角色ID为1的账号，默认拥有所有权限
        if (in_array(App::SUPER_ADMIN_ID, $roleIds)) {
            return true;
        }

        if (!$roleIds) {
            return false;
        }
        $permissionIds = RolePermission::query()
                                       ->whereIn('role_id', $roleIds)
                                       ->pluck('permission_id')
                                       ->toArray();

        if (!$permissionIds) {
            return false;
        }

        $query = Permission::query()
                           ->whereIn('id', $permissionIds)
                           ->where('method', $method);
        if ($routeName) {
            $query->where('route_name', $routeName);
        } else {
            $query->where('uri', $uri);
        }

        return $query->exists();
    }

    /**
     * 判断当前是否超管账号
     *
     * @return void
     */
    public function amISa()
    {
        return self::isSuperAdmin(Context::get('account')->id);
    }

    public function getRoles($id)
    {
        $account = $this->get($id);
        if (!$account) {
            return StatusCode::DataNotFound;
        }
        // 当前用户ID是否等于超级管理员ID，如果是则自动拥有所有角色
        $isSuperAdmin = ($id == App::SUPER_ADMIN_ID);

        $accountRoles = $this->getRoleIds($id);
        if (!$isSuperAdmin) {
            // 当前角色ID是否等于超级管理员角色ID
            $isSuperAdmin = in_array(App::SUPER_ADMIN_ID, $accountRoles);
        }

        $roles = Role::query()
                     ->select(['id', 'name'])
                     ->where(['status' => Status::Enable])
                     ->get();

        return $roles->map(
            function ($item) use ($isSuperAdmin, $accountRoles) {
                $item = $item->toArray();
                if ($isSuperAdmin || in_array($item['id'], $accountRoles)) {
                    $item['owned'] = true;
                } else {
                    $item['owned'] = false;
                }

                return $item;
            }
        );
    }

    public function allotRoles($id, $roleIds): int
    {
        $account = $this->get($id);
        if (!$account) {
            return StatusCode::DataNotFound;
        }

        $roles = Role::query()
                     ->whereIn('id', $roleIds)
                     ->get()
                     ->pluck('id')
                     ->toArray();
        $diff  = array_diff($roleIds, $roles);

        if ($diff) {
            return StatusCode::RoleIdsIsNotExist;
        }

        $accountRoles = $this->getRoleIds($id);

        $newRoles = array_diff($roleIds, $accountRoles);
        $delRoles = array_diff($accountRoles, $roleIds);

        Db::beginTransaction();
        $result = true;

        foreach ($newRoles as $roleId) {
            $accountRole            = new AccountRole();
            $accountRole->accountId = $id;
            $accountRole->roleId    = $roleId;
            $result                 = $accountRole->save();
            if (!$result) {
                break;
            }
        }

        // 需要删除的角色
        if ($result && $delRoles) {
            $result = AccountRole::query()
                                 ->where(['account_id' => $id])
                                 ->whereIn('role_id', $delRoles)
                                 ->delete();
            if ($result === 0) {
                $result = true;
            }
        }

        if ($result) {
            Db::commit();
        } else {
            Db::rollback();
        }

        return StatusCode::Success;
    }

    public static function isSuperAdmin($id): bool
    {
        return ($id == App::SUPER_ADMIN_ID);
    }

}