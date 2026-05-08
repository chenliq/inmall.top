<?php

namespace app\admin\controller;

use app\controller\Controller;

class TestController extends Controller
{
    public function test()
    {
        return $this->success(null, trans('AdminTitle'));
        //return $this->failure(\Response::Forbidden);
    }

    public function diff()
    {
        $old = <<<str
1.功能栏、右侧公告、游戏入口图标等内容加载时，需要支持同时加载，建议可使用占位符方案

2. 全民代成员界面和奖励界面，当数据为空时会先闪下再出现切页按钮（PC和手机），默认数据需要为空



3. 全民代Refer界面数字每次切换都会闪下。需要支持当数据没有变化时不需要重新加载数据


4. 全民代邀请界面，需要有默认样式加载提供（美术提供）


5. 洗码界面问题调整
    — GamePlayStatistics界面也存在数据为空时切换按钮闪—下问题
    — Details界面的Date字段先加载出来，后面字段后加载出来，改为统——起加载出来

6.外部游戏返回大厅时，Slot游戏列表会闪下

7. 首充签到奖励界面重新设计，先提供一版效果图
"2222

8. 左侧 功能栏底图重复性高，需要优化


9.已完成任务的打勾图标需要弱化些（比如累充活动、新版任务活动)


10. 按钮设计几种，不要太单色调
11. 客服、apk下载按钮和现在风格不统一，需要优化


12. 大厅的活动弹出、公告弹出都加上动画效果（比如回归任务弹窗、首充签到任务)
str;
        $new = <<<str
1.功能栏、右侧公告、游戏入口图标等内容加载时，需要支持同时加载，建议可使用占位符方案

2. 全民代成员界面和奖励界面，当数据为空时会先闪下再出现切页按钮（PC和手机），默认数据需要为空



3. 全民代Refer界面数字每次切换都会闪下。需要支持当数据没有变化时不需要重新加载数据


4. 全民代邀请界面，需要有默认样式加载提供（美术提供）



5. 洗码界面问题调整
    — GamePlayStatistics界面也存在数据为空时切换按钮闪—下问题
    — Details界面的Date字段先加载出来，后面字段后加载出来，改为统——起加载出来

6.外部游戏返回大厅时，Slot游戏列表会闪下

7. 首充签到奖励界面重新设计，先提供一版效果图


8. 左侧 功能栏底图重复性高，需要优化


9.已完成任务的打勾图标需要弱化些（比如累充活动、新版任务活动)


10. 按钮设计几种，不要太单色调
11. 客服、apk下载按钮和现在风格不统一，需要优化3333
44444


12. 大厅的活动弹出、公告弹出都加上动画效果（比如回归任务弹窗、首充签到任务)

5555
str;

        //$style = DiffHelper::getStyleSheet();
        $body = <<<str
<style>
body {
	background: #fff;
	font-family: Arial;
	font-size: 12px;
}
.Differences {
	width: 100%;
	border-collapse: collapse;
	border-spacing: 0;
	empty-cells: show;
}

.Differences thead th {
	text-align: left;
	border-bottom: 1px solid #000;
	background: #aaa;
	color: #000;
	padding: 4px;
}
.Differences tbody th {
	text-align: right;
	background: #ccc;
	width: 4em;
	padding: 1px 2px;
	border-right: 1px solid #000;
	vertical-align: top;
	font-size: 13px;
}

.Differences td {
	padding: 1px 2px;
	font-family: Consolas, monospace;
	font-size: 13px;
}

.DifferencesSideBySide .ChangeInsert td.Left {
	background: #dfd;
}

.DifferencesSideBySide .ChangeInsert td.Right {
	background: #cfc;
}

.DifferencesSideBySide .ChangeDelete td.Left {
	background: #f88;
}

.DifferencesSideBySide .ChangeDelete td.Right {
	background: #faa;
}

.DifferencesSideBySide .ChangeReplace .Left {
	background: #fe9;
}

.DifferencesSideBySide .ChangeReplace .Right {
	background: #fd8;
}

.Differences ins, .Differences del {
	text-decoration: none;
}

.DifferencesSideBySide .ChangeReplace ins, .DifferencesSideBySide .ChangeReplace del {
	background: #fc0;
}

.Differences .Skipped {
	background: #f7f7f7;
}

.DifferencesInline .ChangeReplace .Left,
.DifferencesInline .ChangeDelete .Left {
	background: #fdd;
	text-decoration: line-through #f00;
}

.DifferencesInline .ChangeReplace .Right,
.DifferencesInline .ChangeInsert .Right {
	background: #dfd;
}

.DifferencesInline .ChangeReplace ins {
	background: #9e9;
}

.DifferencesInline .ChangeReplace del {
	background: #e99;
}

pre {
	width: 100%;
	overflow: auto;
}
</style>
<pre>
str;

        // mistralys/text-diff
        //$diff = Diff::compareStrings($old, $new);
        //$data = $diff->toArray();
        //foreach ($data as $k => $datum) {
        //    if ($datum[1] == 0) {
        //        continue;
        //    } elseif ($datum[1] == 1) {
        //        $body .= sprintf("%-5s", $k + 1) . "<del>{$datum[0]}</del>\n";
        //    } else {
        //        $body .= sprintf("%-5s", $k + 1) . "<ins>{$datum[0]}</ins>\n";
        //    }
        //}

        $old = explode("\n", $old);
        $new = explode("\n", $new);

        $body .= '</pre>';

        return response($body);

    }
}