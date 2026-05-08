<?php

namespace app\service;

use app\admin\logic\AccountLogic;
use support\Redis;

class Token
{
    protected array $config = [];

    protected mixed $data = [];

    protected string $tokenHeaderKey = '';

    protected int $id = 0;
    protected string $token = '';

    public int $errorStatus = StatusCode::TokenInvalid;

    public function __construct($config = null)
    {
        if (!$config) {
            $config = config('token');
        }
        $config['secret']     ??= config('security.secret');
        $this->config         = $config;
        $this->tokenHeaderKey = $config['tokenHeaderKey'];
    }

    public function setData($data = null, $resetToken = true, $resetExp = true): array
    {
        if (!$data) {
            $data = $this->data;
        }
        $secret = $this->config['secret'];

        // 签发时间
        $data['iat'] ??= time();
        // 过期时间
        if ($resetExp || is_null($data['exp'])) {
            $data['exp'] = time() + $this->config['ttl'];
        }

        if ($resetToken || empty($data['token'])) {
            $token = $this->encrypt($data, $secret);
        } else {
            $token = $data['token'];
        }

        $data['token'] = $token;
        $this->updateTokens($data);

        $this->data = $data;

        return $data;
    }

    public function remove($id, $token): int
    {
        $key = $this->getAccountTokenKey($id);
        dump($key, $token);
        Redis::hDel($key, $token);

        return StatusCode::Success;
    }

    public function getData($id = 0, $token = ''): array|false
    {
        if (!$this->data) {
            if (!$id || !$token) {
                [$token, $id, $tag] = $this->getHeaderToken();
                if (is_int($token) || !$id || !$tag) {
                    return false;
                }
                $aes = new AES(tag: hex2bin($tag));
                $aes->setKey($token . $aes->getKey());
                $id = $aes->decrypt($id);
                $id = (int)$id;
            }

            $exp = Redis::hGet($this->getAccountTokenKey($id), $token);
            if ($exp < time()) {
                return false;
            }

            $this->data = (new AccountLogic())->get($id)->toArray();

            if ($this->data) {
                $this->data['token'] = $token;
                $this->token         = $token;
            } else {
                $this->errorStatus = StatusCode::TokenInvalid;
            }
        } else {
            $this->token = $this->data['token'];
        }

        return $this->data;
    }

    public function getTokenHeaderKey(): string
    {
        return $this->tokenHeaderKey;
    }

    public function getHeaderToken(): array
    {
        $token = request()->header($this->getTokenHeaderKey());
        if (!$token) {
            return [StatusCode::Failure, 0, 0];
        }
        $result = explode('.', $token);
        if (($count = count($result)) < 3) {
            $count = 3 - $count;
            for ($i = 0; $i < $count; $i++) {
                array_push($result, '', '');
            }
        }
        return $result;
    }

    public function getTokenKey($token): string
    {
        return 'token:' . $token;
    }

    public function getAccountTokenKey($id): string
    {
        return 'atks:' . $id;
    }

    protected function encrypt($data, $secret): string
    {
        $tmp = [
            'id'     => $data['id'] ?? 0,
            'iat'    => $data['iat'] ?? 0,
            'exp'    => $data['exp'] ?? 0,
            'secret' => $secret,
        ];

        return md5(Json::encode($tmp));
    }

    public function updateTokens($data): bool
    {
        $id    = $data['id'] ?? 0;
        $token = $data['token'] ?? '';
        if (!$id || !$token) {
            return false;
        }

        $exp = $data['exp'] ?? null;

        $atk = $this->getAccountTokenKey($id);
        if ($exp) {
            Redis::hSet($atk, $token, $exp);
            Redis::expireAt($atk, $exp);
        } else { // 无过期时间删除
            Redis::hDel($atk, $token);
        }

        return true;
    }
}
