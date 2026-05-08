<?php

namespace app\controller;

use app\admin\ExceptionHandler;
use app\dto\DTO;
use app\logic\BaseInterface;
use app\service\StatusCode;
use app\validator\Validator;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use support\exception\BusinessException;
use support\Log;
use support\Request;
use support\Response;

class Controller
{

    protected string $name;

    protected ?BaseInterface $logic;

    public function __construct()
    {
        $this->name = str_replace('Controller', '', getClassBaseName(static::class));
        $logicName  = '\app\logic\\' . $this->name . 'Logic';
        if (class_exists($logicName)) {
            $this->logic = new $logicName();
        }
    }

    public function index(Request $request): Response
    {
        $name = $request->get('name', '');

        $data = $this->logic->getList($name);

        return $this->success($data);
    }

    public function get($id): Response
    {
        $data = $this->logic->get($id);

        return $this->response($data);
    }

    /**
     * 新建后台账号
     *
     * @param  Request  $request
     *
     * @return Response
     * @throws BusinessException
     */
    public function create(Request $request): Response
    {
        $result = $this->logic->save($this->inputDto($request, $this->name . '.create'), isCreate: true);

        return $this->response($result);
    }

    /**
     * 修改后台账号
     *
     * @param  Request       $request
     * @param                $id
     *
     * @return Response
     * @throws BusinessException
     */
    public function update(Request $request, $id): Response
    {
        $data   = $this->inputDto($request, $this->name . '.update');
        $result = $this->logic->save($data, $id);

        return $this->response($result);
    }

    /**
     * 删除账号（含批量删除）
     *
     * @param  Request  $request
     * @param  string   $id
     *
     * @return Response
     * @throws BusinessException
     */
    public function delete(Request $request, string $id = ''): Response
    {
        if ($id) {
            $ids = $id;
        } else {
            $data = $this->inputDto($request, $this->name . '.batchDelete');
            $ids  = $data['ids'];
        }
        $result = $this->logic->delete($ids);

        return $this->response($result);
    }

    public function response(mixed $data = null, ?string $msg = null): Response
    {
        if ($data === StatusCode::Success) {
            return $this->success();
        } elseif (is_int($data)) {
            return $this->error($data, $msg);
        } elseif ($data === false) {
            return $this->error(StatusCode::Error, $msg);
        } else {
            return $this->success($data, $msg);
        }
    }

    /**
     * @param  mixed        $data
     * @param  string|null  $msg
     *
     * @return Response
     */
    public function success(mixed $data = null, ?string $msg = null): Response
    {
        if ($data instanceof Collection || $data instanceof Model) {
            $data = $data->toArray();
        }

        if (is_array($data)) {
            try {
                $data = $this->outputDto(\request(), $data);
            } catch (BusinessException $e) {
                Log::error('outputDto error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            }
        }

        return json([
                        'success' => true,
                        'code'    => StatusCode::Success,
                        'msg'     => $msg,
                        'data'    => $data,
                    ]);
    }

    public function failure(int|string $code = StatusCode::Failure, $msg = null, $data = null): Response
    {
        $code ??= StatusCode::Failure;
        if (isDigit($code)) {
            $msg ??= StatusCode::getMsg($code);
        } else {
            $msg ??= trans($code);
        }

        return json([
                        'success' => false,
                        'code'    => $code,
                        'msg'     => $msg,
                        'data'    => $data,
                    ]);
    }

    public function error($code = StatusCode::Error, $msg = null, $data = null): Response
    {
        return $this->failure($code, $msg, $data);
    }

    /**
     * @throws Exception
     */
    protected function validate($request, $data, $validator): array
    {
        if (str_contains($validator, '.')) {
            [$validator, $scene] = explode('.', $validator);
        } else {
            $scene = null;
        }
        $className = '\app\validator\\' . $request->app . '\\' . ucfirst($validator);

        if (!class_exists($className)) {
            return [true, []];
        }
        /**
         * @var Validator $validator
         */
        $validator = new $className();

        return [$validator->validate($data, $scene), $validator->getErrors()];
    }

    /**
     * 处理数据传输对象
     *
     * @param  Request  $request
     * @param  string   $type
     * @param  null     $data
     *
     * @return array
     * @throws BusinessException
     */
    protected function dto(Request $request, string $type = 'input', $data = null): array
    {
        $appName        = $request->app;
        $controllerName = substr($request->controller, strrpos($request->controller, '\\') + 1);
        $actionName     = $request->action;
        $dtoName        = str_replace('Controller', '', $controllerName);
        $className      = '\app\dto\\' . $appName . '\\' . $dtoName;

        if (class_exists($className)) {
            /**
             * @var DTO $dto
             */
            $dto  = new $className();
            $rule = $actionName . ucfirst($type);
            $data = $dto->parse($data, $rule, $type);
        }

        return $data;
    }

    /**
     * get input data
     *
     * @param  Request  $request
     * @param  string   $validator
     *
     * @return array
     */
    protected function inputDto(Request $request, string $validator = ''): array
    {
        $method = strtolower($request->method());
        if (in_array($method, ['get', 'post', 'put', 'delete'])) {
            if ($method === 'get') {
                $data = $request->get();
            } else {
                $data = $request->post();
            }
            $data = array_merge($data, $request->route->param());
            if ($validator) {
                [$validateResult, $errors] = $this->validate($request, $data, $validator);
                if (!$validateResult) {
                    throw new BusinessException(
                        join("\n", $errors),
                        StatusCode::BadRequest
                    );
                }
            }
            if ($data) {
                $data = $this->dto($request, data: $data);
                if (method_exists($this, 'afterInputDto')) {
                    $data = $this->afterInputDto($data);
                }
            }
        } else {
            $data = [];
        }

        return $data;
    }

    /**
     * get output data
     *
     * @param  Request  $request
     * @param  array    $data
     *
     * @return array
     * @throws BusinessException
     */
    protected function outputDto(Request $request, array $data): array
    {
        $data = $this->dto($request, 'output', $data);
        if (method_exists($this, 'afterOutputDto')) {
            $data = $this->afterOutputDto($data);
        }

        return $data;
    }
}
