<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * 主题后台配置项（外观 -> 设置外观）
 */
function themeConfig($form) {
    $brandName = new Typecho_Widget_Helper_Form_Element_Text(
        'brandName', null, 'CYNICISM',
        _t('品牌标识（左上角）'),
        _t('显示在导航栏左上角和页脚的品牌英文名，例如 CYNICISM / SIGNAL。')
    );
    $form->addInput($brandName);

    $authorNameZh = new Typecho_Widget_Helper_Form_Element_Text(
        'authorNameZh', null, '站长',
        _t('作者名（中文）'),
        _t('用于中文模式下的页脚版权与简介。')
    );
    $form->addInput($authorNameZh);

    $authorNameEn = new Typecho_Widget_Helper_Form_Element_Text(
        'authorNameEn', null, 'Author',
        _t('作者名（英文）'),
        _t('用于英文模式下的页脚版权与简介。')
    );
    $form->addInput($authorNameEn);

    $logoUrl = new Typecho_Widget_Helper_Form_Element_Text(
        'logoUrl', null, '',
        _t('导航栏 Logo 图片 URL（可选）'),
        _t('留空则不显示图片 Logo；建议使用透明背景 PNG 或 SVG，CSS 会自动反色适配深色背景。')
    );
    $form->addInput($logoUrl);

    $defaultLang = new Typecho_Widget_Helper_Form_Element_Radio(
        'defaultLang',
        ['auto' => _t('自动根据访客语言判断'), 'zh' => _t('默认中文'), 'en' => _t('默认英文')],
        'auto',
        _t('默认语言策略'),
        _t('访客仍可通过右上角 EN/中文 按钮或 ?lang=zh|en 手动切换。')
    );
    $form->addInput($defaultLang);

    $heroTitleZh1 = new Typecho_Widget_Helper_Form_Element_Text(
        'heroTitleZh1', null, '从一颗芯片，',
        _t('首屏大标题 · 中文第一行'),
        _t('首页 Hero 区域第一行主标题。')
    );
    $form->addInput($heroTitleZh1);

    $heroTitleZh2 = new Typecho_Widget_Helper_Form_Element_Text(
        'heroTitleZh2', null, '到一块屏幕',
        _t('首屏大标题 · 中文第二行'),
        _t('首页 Hero 区域第二行主标题（末尾自带信号橙呼吸灯）。')
    );
    $form->addInput($heroTitleZh2);

    $heroTitleEn1 = new Typecho_Widget_Helper_Form_Element_Text(
        'heroTitleEn1', null, 'From a single chip,',
        _t('首屏大标题 · 英文第一行'),
        _t('英文模式下的 Hero 第一行主标题。')
    );
    $form->addInput($heroTitleEn1);

    $heroTitleEn2 = new Typecho_Widget_Helper_Form_Element_Text(
        'heroTitleEn2', null, 'to a single screen',
        _t('首屏大标题 · 英文第二行'),
        _t('英文模式下的 Hero 第二行主标题。')
    );
    $form->addInput($heroTitleEn2);

    $heroSubZh = new Typecho_Widget_Helper_Form_Element_Text(
        'heroSubZh', null, '— 写代码、折腾硬件，偶尔也做点音乐。这里是个人工程笔记与在线工具站。',
        _t('首屏副标题（中文）'),
        _t('显示在首屏大标题下方的简短介绍。')
    );
    $form->addInput($heroSubZh);

    $heroSubEn = new Typecho_Widget_Helper_Form_Element_Text(
        'heroSubEn', null, '— Engineering notes, hardware experiments, original audio, and browser tools.',
        _t('首屏副标题（英文）'),
        _t('英文模式下的首屏副标题。')
    );
    $form->addInput($heroSubEn);

    $uartText = new Typecho_Widget_Helper_Form_Element_Text(
        'uartText', null, 'SIGNAL ORANGE · TYPECHO · IOT · ',
        _t('首屏 UART 串口波形内容'),
        _t('按 115200 8N1 真实 UART 帧编码绘制的波形字符串（建议使用大写英文、数字与标点）。')
    );
    $form->addInput($uartText);

    $aboutStmtZh = new Typecho_Widget_Helper_Form_Element_Textarea(
        'aboutStmtZh', null, '平时写全栈与物联网开发，从嵌入式固件、通信协议到云端和前端都折腾；业余时间也写点笔记和工具。',
        _t('关于区块宣言（中文）'),
        _t('滚动时逐字点亮的大号排版声明。')
    );
    $form->addInput($aboutStmtZh);

    $aboutHlZh = new Typecho_Widget_Helper_Form_Element_Text(
        'aboutHlZh', null, '全栈与物联网开发',
        _t('关于区块高亮词（中文）'),
        _t('上述中文宣言中需要用信号橙高亮的片段。')
    );
    $form->addInput($aboutHlZh);

    $aboutStmtEn = new Typecho_Widget_Helper_Form_Element_Textarea(
        'aboutStmtEn', null, 'I build full-stack & IoT systems — from embedded firmware and protocols to cloud backends and web interfaces.',
        _t('关于区块宣言（英文）'),
        _t('英文模式下的大号排版声明。')
    );
    $form->addInput($aboutStmtEn);

    $aboutHlEn = new Typecho_Widget_Helper_Form_Element_Text(
        'aboutHlEn', null, 'full-stack & IoT systems',
        _t('关于区块高亮词（英文）'),
        _t('上述英文宣言中需要用信号橙高亮的片段。')
    );
    $form->addInput($aboutHlEn);

    $enableStack = new Typecho_Widget_Helper_Form_Element_Radio(
        'enableStack',
        ['1' => _t('显示'), '0' => _t('隐藏')],
        '1',
        _t('首页技术栈与跑马灯区块'),
        _t('控制是否在首页展示 Marquee 跑马灯与 5 层 Stack 链路。')
    );
    $form->addInput($enableStack);

    $enableTools = new Typecho_Widget_Helper_Form_Element_Radio(
        'enableTools',
        ['1' => _t('启用'), '0' => _t('隐藏')],
        '1',
        _t('内置浏览器硬件工具箱（tools.html）'),
        _t('包含 WebSerial/WebSocket 串口助手、本地图片/数据转换、Modbus CRC 与二维码工坊。')
    );
    $form->addInput($enableTools);

    $musicSlug = new Typecho_Widget_Helper_Form_Element_Text(
        'musicSlug', null, 'music',
        _t('音频/伴奏分类缩略名（slug）'),
        _t('该分类下带 audio 自定义字段的文章会自动归入首页音频试听区与 Beat Store 专页；留空则关闭音频专区。')
    );
    $form->addInput($musicSlug);

    $contactEmail = new Typecho_Widget_Helper_Form_Element_Text(
        'contactEmail', null, 'hello@example.com',
        _t('联系邮箱'),
        _t('显示在首页 Contact 区块和伴奏授权栏，留空则隐藏邮箱按钮。')
    );
    $form->addInput($contactEmail);

    $contactWechat = new Typecho_Widget_Helper_Form_Element_Text(
        'contactWechat', null, '',
        _t('微信号 / 即时联系（可选）'),
        _t('填写后将在伴奏授权栏显示一键复制按钮，留空则隐藏。')
    );
    $form->addInput($contactWechat);

    $icpNumber = new Typecho_Widget_Helper_Form_Element_Text(
        'icpNumber', null, '',
        _t('ICP 备案号（可选）'),
        _t('例如：京ICP备XXXXXXXX号，留空则不显示。')
    );
    $form->addInput($icpNumber);

    $footerLinks = new Typecho_Widget_Helper_Form_Element_Textarea(
        'footerLinks', null, "GitHub|https://github.com/\nRSS|/feed/",
        _t('页脚自定义链接'),
        _t('每行一条，格式为：名称|链接地址（例如 GitHub|https://github.com/yourname）。')
    );
    $form->addInput($footerLinks);
}

/**
 * 文章自定义字段面板（撰写文章页底部）
 */
function themeFields($layout) {
    $audio = new Typecho_Widget_Helper_Form_Element_Text(
        'audio', null, null,
        _t('音频试听地址 (audio)'),
        _t('填入音频直链（推荐 192k MP3 / M4A / Opus），文章页和伴奏专页将自动渲染播放器。')
    );
    $layout->addItem($audio);

    $sticky = new Typecho_Widget_Helper_Form_Element_Radio(
        'sticky',
        ['0' => _t('否'), '1' => _t('是（置顶声明）')],
        '0',
        _t('伴奏分类置顶说明 (sticky)'),
        _t('在音频分类中，设为“是”且不填 audio 字段的文章将作为顶部授权声明卡片展示。')
    );
    $layout->addItem($sticky);

    $model3d = new Typecho_Widget_Helper_Form_Element_Text(
        'model3d', null, null,
        _t('3D 模型地址 (model3d)'),
        _t('可选，填入 .glb / .gltf 模型 URL，文章页将自动启用交互式 3D 预览。')
    );
    $layout->addItem($model3d);
}

/**
 * 读取主题配置项并提供默认值
 */
function cyn_opt($key, $default = '') {
    try {
        $options = Typecho_Widget::widget('Widget_Options');
        $val = isset($options->$key) ? trim((string) $options->$key) : '';
        return $val !== '' ? $val : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * 中英文检测（?lang= -> Cookie -> 主题默认配置 -> CDN 国家头 / Accept-Language）
 */
function cyn_detect_lang() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh', 'en'], true)) {
        $lang = $_GET['lang'];
        @setcookie('cyn_lang', $lang, time() + 86400 * 30, '/', '', !empty($_SERVER['HTTPS']), false);
        return $lang;
    }
    if (!empty($_COOKIE['cyn_lang']) && in_array($_COOKIE['cyn_lang'], ['zh', 'en'], true)) {
        return $_COOKIE['cyn_lang'];
    }

    $mode = cyn_opt('defaultLang', 'auto');
    if ($mode === 'zh' || $mode === 'en') {
        return $mode;
    }

    if (!empty($_COOKIE['cyn_lang_auto']) && in_array($_COOKIE['cyn_lang_auto'], ['zh', 'en'], true)) {
        return $_COOKIE['cyn_lang_auto'];
    }

    foreach (['HTTP_CF_IPCOUNTRY', 'HTTP_X_COUNTRY_CODE', 'HTTP_GEOIP_COUNTRY_CODE', 'HTTP_ALI_CDN_REAL_IP_COUNTRY'] as $hdr) {
        if (!empty($_SERVER[$hdr]) && strlen($_SERVER[$hdr]) === 2) {
            $cc = strtoupper($_SERVER[$hdr]);
            if ($cc !== 'XX' && $cc !== 'T1') {
                $lang = ($cc === 'CN') ? 'zh' : 'en';
                @setcookie('cyn_lang_auto', $lang, time() + 86400 * 7, '/', '', !empty($_SERVER['HTTPS']), false);
                return $lang;
            }
        }
    }

    $al = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    $lang = (strpos($al, 'zh') === 0) ? 'zh' : 'en';
    @setcookie('cyn_lang_auto', $lang, time() + 86400 * 7, '/', '', !empty($_SERVER['HTTPS']), false);
    return $lang;
}

/**
 * 解析页脚自定义链接（每行：名称|URL）
 */
function cyn_parse_footer_links($raw) {
    $out = [];
    foreach (preg_split('/\r?\n/', (string) $raw) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) continue;
        list($label, $url) = array_map('trim', explode('|', $line, 2));
        if ($label !== '' && $url !== '') {
            $out[] = ['label' => $label, 'url' => $url];
        }
    }
    return $out;
}
