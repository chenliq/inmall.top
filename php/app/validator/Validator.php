<?php

namespace app\validator;

use app\service\StatusCode;
use Exception;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class Validator
{
    protected array $rules = [];

    protected array $names = [];

    protected array $scenes = [];

    protected array $messages = [];

    protected array $errors = [];

    /**
     * @throws Exception
     */
    public function validate($data, $scene = null): bool
    {
        $sceneFields = $scene ? $this->scenes[$scene] : [];
        $rules       = $this->rules;

        if ($scene) {
            $rules = [];
            foreach ($sceneFields as $k => $v) {
                if (isDigit($k)) {
                    if (isset($this->rules[$v])) {
                        $rules[$v] = $this->rules[$v];
                    }
                } else {
                    $rules[$k] = $v;
                }
            }
        }

        $result = true;
        foreach ($rules as $field => $rule) {
            if (is_string($rule)) {
                $rule           = explode(':', $rule, 2);
                $ruleName       = $rule[0];
                $ruleParam      = $this->getRuleParam($rule[1] ?? null, $ruleName);
                $validateResult = $this->validateRule($data, $field, $ruleName, $ruleParam);
            } elseif (is_array($rule)) {
                try {
                    $validateResult = $this->validateRule($data, $field, $rule);
                } catch (\Throwable $e) {
                    if (config('app.debug')) {
                        dump($e->getMessage(), $e->getTraceAsString(), $data, $field, $rule);
                    }
                    throw new Exception(StatusCode::ServerError);
                }
            } else {
                throw new Exception(StatusCode::ServerError);
            }

            if (!$validateResult) {
                $result = false;
            }
        }

        return $result;
    }

    public function validateRule($data, $field, $rule, array $ruleParam = []): bool
    {
        if ($field == 'id') {
            $name = 'ID';
        } else {
            $name = $this->names[$field] ?? $field;
        }
        $validator = v::create()->setName(trans($name));
        if (is_array($rule)) {
            $input = $data[$field] ?? null;
            // 允许为空，且值为空，则直接返回
            if ((isset($rule['optional']) || in_array('optional', $rule)) && isOptionalValue($input)) {
                return true;
            }
            foreach ($rule as $k => $v) {
                if ($k === 'optional' || $v === 'optional') {
                    continue;
                }
                if (isDigit($k)) {
                    $validator->$v();
                } elseif ($k == 'equalTo') {
                    $validator = $this->equalTo($validator, $field, $v);
                } elseif (is_array($v)) {
                    $validator->$k(...$v);
                } else {
                    $validator->$k($v);
                }
            }
        } elseif (is_string($rule) && $rule == 'equalTo') {
            $validator = $this->equalTo($validator, $field, $ruleParam[0] ?? '')->setName(trans($name));
        } elseif (is_string($rule)) {
            $validator->$rule(...$ruleParam);
        } else {
            return false;
        }

        try {
            if ($rule == 'equalTo') {
                $input = $data;
            } else {
                $input = $data[$field] ?? null;
            }
            $validator->assert($input);

            return true;
        } catch (NestedValidationException $e) {
            //$e->setParam('translator', 'trans');
            dump($e->getMessages());
            $this->errors = array_merge($this->errors, $e->getMessages($this->messages));

            return false;
        }
    }

    /**
     * @param  v  $validator
     * @param     $field
     * @param     $toField
     *
     * @return v
     */
    protected function equalTo(v $validator, $field, $toField): v
    {
        return $validator::keyValue($field, 'equals', $toField);
    }

    protected function getRuleParam($ruleParam, $ruleName)
    {
        if ($ruleParam && $this->needMultipleParams($ruleName)) {
            $ruleParam = explode(',', $ruleParam);
        } elseif ($ruleName == 'in') {
            if (is_string($ruleParam)) {
                $ruleParam = [explode(',', $ruleParam)];
            } else {
                $ruleParam = [$ruleParam];
            }
        } elseif (is_string($ruleParam)) {
            $ruleParam = [$ruleParam];
        } elseif (!$ruleParam) {
            $ruleParam = [];
        }

        if ($ruleName == 'length') {
            $ruleParam = array_map(function ($v) {
                if ($v === '') {
                    return null;
                } else {
                    return intval($v);
                }
            }, $ruleParam);
        }

        return $ruleParam;
    }

    protected function needMultipleParams($ruleName): bool
    {
        return match ($ruleName) {
            'length' => true,
            default  => false,
        };
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}