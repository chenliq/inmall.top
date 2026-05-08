<?php

namespace app\service;

class StatusCode
{
    public const int Success = 0;
    public const int Failure = 1;
    public const int Error   = 2;

    public const int Unknown = 99;

    /**
     * 客户端请求错误，服务端代码逻辑问题
     */
    public const int BadRequest         = 400;
    public const int Unauthorized       = 401;
    public const int Forbidden          = 403;
    public const int NotFound           = 404; // 页面资源不存在
    public const int MethodNotAllowed   = 405;
    public const int Gone               = 410; // 页面关联的某个资源不存在
    public const int PreconditionFailed = 412;
    public const int Locked             = 423;
    public const int RequestTooMany     = 429;
    public const int ServerError        = 500;
    public const int ResponseBadData    = 551;

    /**
     * 基础模块相关
     */
    public const int HandleFailed      = 1001;
    public const int SaveFailed        = 1002;
    public const int DeleteFailed      = 1003;
    public const int SignVerifyFailed  = 1011;
    public const int DuplicatedRequest = 1012;
    public const int BadArgument       = 1021;

    public const int DataNotFound     = 1101;
    public const int DataAlreadyExist = 1102;

    /**
     * 登录、Token 相关
     */
    public const int LoginFailed     = 1151;
    public const int NeedOtpVerified = 1152;
    public const int TokenInvalid    = 1161;
    public const int TokenExpired    = 1162;

    /**
     * 账号相关
     */
    public const int AccountNameAlreadyExist    = 1201;
    public const int RoleNameAlreadyExist       = 1202;
    public const int PermissionNameAlreadyExist = 1203;
    public const int AccountIsNotExist          = 1204;
    public const int PasswordIsEmpty            = 1211;
    public const int ConfirmPasswordNotMatch    = 1212;
    public const int AccountNameIsEmpty         = 1213;
    public const int AccountIsDisabled          = 1214;
    public const int CannotDeleteSuperAdmin     = 1215;
    public const int DeleteAccountsIsNotExist   = 1216;
    public const int PasswordVerifyFailed       = 1217;
    public const int RoleIdsIsNotExist          = 1221;
    public const int PermissionIdsIsNotExist    = 1222;

    // 项目
    public const int ProjectNameAlreadyExist  = 1301;
    public const int ProjectCodeAlreadyExist  = 1302;
    public const int DeleteProjectsIsNotExist = 1316;

    // 产品
    public const int ProductNameAlreadyExist  = 1401;
    public const int ProductCodeAlreadyExist  = 1402;
    public const int ProductIsNotExist        = 1403;
    public const int DeleteProductsIsNotExist = 1416;

    // 迭代
    public const int IterationNameAlreadyExist  = 1501;
    public const int DeleteIterationsIsNotExist = 1516;

    // 需求
    public const int StoryNameAlreadyExist  = 1601;
    public const int DeleteStoriesIsNotExist = 1616;

    // 任务
    public const int TaskNameAlreadyExist  = 3001;
    public const int DeleteTasksIsNotExist = 3006;

    public const int UploadToOssFailed = 2001;

    /**
     * @uses
     * php8 cli httpResponse dump
     */
    // generate start
    public const array CONSTANTS = [
        0    => 'Success',
        1    => 'Failure',
        2    => 'Error',
        99   => 'Unknown',
        400  => 'BadRequest',
        401  => 'Unauthorized',
        403  => 'Forbidden',
        404  => 'NotFound',
        405  => 'MethodNotAllowed',
        410  => 'Gone',
        412  => 'PreconditionFailed',
        423  => 'Locked',
        429  => 'RequestTooMany',
        500  => 'ServerError',
        551  => 'ResponseBadData',
        1001 => 'HandleFailed',
        1002 => 'SaveFailed',
        1003 => 'DeleteFailed',
        1011 => 'SignVerifyFailed',
        1012 => 'DuplicatedRequest',
        1021 => 'BadArgument',
        1101 => 'DataNotFound',
        1102 => 'DataAlreadyExist',
        1151 => 'LoginFailed',
        1152 => 'NeedOtpVerified',
        1161 => 'TokenInvalid',
        1162 => 'TokenExpired',
        1201 => 'AccountNameAlreadyExist',
        1202 => 'RoleNameAlreadyExist',
        1203 => 'PermissionNameAlreadyExist',
        1204 => 'AccountIsNotExist',
        1211 => 'PasswordIsEmpty',
        1212 => 'ConfirmPasswordNotMatch',
        1213 => 'AccountNameIsEmpty',
        1214 => 'AccountIsDisabled',
        1215 => 'CannotDeleteSuperAdmin',
        1216 => 'DeleteAccountsIsNotExist',
        1217 => 'PasswordVerifyFailed',
        1221 => 'RoleIdsIsNotExist',
        1222 => 'PermissionIdsIsNotExist',
        1301 => 'ProjectNameAlreadyExist',
        1302 => 'ProjectCodeAlreadyExist',
        1316 => 'DeleteProjectsIsNotExist',
        1401 => 'ProductNameAlreadyExist',
        1402 => 'ProductCodeAlreadyExist',
        1416 => 'DeleteProductsIsNotExist',
        1501 => 'IterationNameAlreadyExist',
        1516 => 'DeleteIterationsIsNotExist',
        1601 => 'StoryNameAlreadyExist',
        1616 => 'DeleteStoriesIsNotExist',
        2001 => 'UploadToOssFailed',
    ];
    // generate end

    public static function dumpFlipConstants(): ?string
    {
        $reflection = new \ReflectionClass(static::class);
        $constants  = $reflection->getConstants();
        unset($constants['CONSTANTS']);
        $constants = array_flip($constants);

        $codes = ['['];

        $maxLen = 0;
        foreach ($constants as $code => $name) {
            $maxLen = max($maxLen, strlen($code));
        }
        foreach ($constants as $code => $name) {
            $codes[] = '        ' . sprintf('%-' . $maxLen . 's => \'%s\',', $code, $name);
        }
        $codes[] = '    ]';

        return join("\n", $codes);
    }

    public static function getMsg($code): string
    {
        $code = self::CONSTANTS[$code] ?? (isDigit($code) ? 'Unknown' : $code);

        return trans($code);
    }
}
