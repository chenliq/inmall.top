<?php

namespace app\admin\controller;

use app\admin\logic\IndexLogic;
use app\command\StatusCode;
use app\controller\Controller;
use app\logic\AccountLogic;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use GatewayWorker\Lib\Gateway;
use support\Context;
use support\Db;
use support\exception\BusinessException;
use support\Request;
use support\Response;
use Webman\RateLimiter\Annotation\RateLimiter;

class IndexController extends Controller
{
    /**
     * @param  Request  $request
     *
     * @return Response
     */
    // 默认为IP限流，默认单位时间为1秒
    #[RateLimiter(limit: 100)]
    public function index(Request $request): Response
    {
        return json(['code' => StatusCode::SUCCESS, 'msg' => 'ok', 'data' => ['app' => 'admin']]);
    }

    /**
     * 首页仪表盘
     *
     * @param  IndexLogic  $login
     *
     * @return Response
     */
    public function home(IndexLogic $login): Response
    {
        $data = $login->getHome();

        return $this->response($data);
    }

    public function qrcode(Request $request): Response
    {
        $str = $request->get('str');
        if (!$str) {
            return $this->error();
        }
        $str      = urldecode($str);
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new ImagickImageBackEnd()
        );
        $writer   = new Writer($renderer);
        $body     = $writer->writeString($str, 'utf-8');
        $response = response();
        $response->withHeaders([
                                   'Content-Type' => 'image/png',
                               ])->withBody($body);

        return $response;
    }

    /**
     * @throws BusinessException
     */
    public function login(Request $request, AccountLogic $logic): Response
    {
        $data   = $this->inputDto($request, 'index.login');
        $result = $logic->login($data, $request);

        return $this->response($result);
    }

    public function logout(Request $request, AccountLogic $logic): Response
    {
        $result = $logic->logout($request);

        return $this->response($result);
    }

    public function mine(Request $request, AccountLogic $logic): Response
    {
        $data = $logic->get(Context::get('account')->id);
        Gateway::sendToUid(1, 'mine test');

        return $this->response($data);
    }

}
