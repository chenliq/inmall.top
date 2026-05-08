<?php

namespace app\dto;

use app\service\Json;
use app\service\StatusCode;
use support\exception\BusinessException;
use support\Log;

/**
 * 数据传输对象
 * data transfer object
 */
class DTO
{
    protected string $page   = 'int';
    protected string $offset = 'int';
    protected string $limit  = 'int';

    /**
     * 需要自动去除首尾空白字符的字段
     *
     * @var array|string[]|bool
     */
    protected array|bool $auto_trim = true;

    /**
     * @throws BusinessException
     */
    public function parse($data, $rule = '', $dtoType = 'input'): array
    {
        $result = [];
        if (property_exists($this, $rule) && $this->$rule) {
            $allowFields = $this->$rule;
        } else {
            // 未定义规则，直接返回原始数据
            return $data;
        }
        // 限定参数是一种数组类型
        if (is_string($allowFields) && str_starts_with($allowFields, '[]')) {
            foreach ($data as $k => $v) {
                $type     = substr($allowFields[0], 2);
                $data[$k] = $this->transformValue($v, $type, null);
            }

            return $data;
        }

        // 只保留有定义的字段
        foreach ($allowFields as $k => $v) {
            if (str_starts_with($k, '?')) {
                $allowNull = true;
                $fieldName = substr($k, 1);
                $type      = $v;
            } elseif (str_starts_with($v, '?')) {
                $allowNull = true;
                $fieldName = substr($v, 1);
                $type      = $this->$fieldName ?? null;
            } elseif (isDigit($k)) {
                $fieldName = $v;
                $type      = $this->$fieldName ?? null;
                $allowNull = false;
            } else {
                $fieldName = $k;
                $type      = $v;
                $allowNull = false;
            }
            if (!$allowNull && !isset($data[$fieldName])) {
                Log::error('error dto: [field:' . $fieldName . '] data: ' . Json::encode($data));
                $code = ($dtoType === 'input') ? StatusCode::BadRequest : StatusCode::ResponseBadData;
                throw new BusinessException(StatusCode::getMsg($code), $code);
            } elseif (isset($data[$fieldName])) {
                // 定义了字段，未定义类型，直接返回 null
                $result[$fieldName] = is_null($type)
                    ? null
                    : $this->transformValue($data[$fieldName], $type, $fieldName);
            }
        }

        return $result;
    }

    public function transformValue($value, $type, $field): mixed
    {
        // ? 开头的类型表示支持Null值
        if (str_starts_with($type, '?')) {
            if (is_null($value)) {
                return null;
            } else { // 不支持null，类型前缀的?要去掉
                $type = substr($type, 1);
            }
        }

        return match (strtolower($type)) {
            'array'  => (array)$value,
            'object' => (object)$value,
            'int'    => (int)$value,
            '[]int'  => (function ($value) {
                foreach ($value as $k => $v) {
                    $value[$k] = (int)$v;
                }

                return $value;
            })($value),
            'float'  => (float)$value,
            'bool'   => (bool)$value,
            'string' => (function ($value) use ($field) {
                if (is_scalar($value) || is_null($value)) {
                    $str = (string)$value;
                    if ($this->auto_trim === true || (is_array($this->auto_trim) && in_array($field,
                                                                                             $this->auto_trim))) {
                        $str = trim($str);
                    }

                    return $str;
                } else {
                    throw new BusinessException(
                        StatusCode::getMsg('param type error：' . gettype($value)),
                        StatusCode::BadRequest
                    );
                }
            })($value),
            default  => $value,
        };
    }
}