<?php
/**
 * CYNICISM — Signal Orange 工业机能风 Typecho 博客与作品主题（开源版）
 *
 * @package cynicism
 * @author CYNICISM Contributors
 * @version 3.1 (Signal Orange · Open Source Edition)
 * @link https://cynicism.me
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;

$lang = cyn_detect_lang();
$isEn = ($lang === 'en');
$toggleLang = $isEn ? 'zh' : 'en';
$toggleLabel = $isEn ? '中文' : 'EN';
if (!headers_sent()) {
    header('Vary: Cookie', false);
}

$brandName     = cyn_opt('brandName', 'CYNICISM');
$authorName    = $isEn ? cyn_opt('authorNameEn', 'Author') : cyn_opt('authorNameZh', '站长');
$logoUrl       = cyn_opt('logoUrl', '');
$uartText      = cyn_opt('uartText', 'SIGNAL ORANGE · TYPECHO · IOT · ');
$contactEmail  = cyn_opt('contactEmail', 'hello@example.com');
$contactWechat = cyn_opt('contactWechat', '');
$musicSlug     = cyn_opt('musicSlug', 'music');
$enableTools   = cyn_opt('enableTools', '1') === '1';
$enableStack   = cyn_opt('enableStack', '1') === '1';
$icpNumber     = cyn_opt('icpNumber', '');
$footerLinks   = cyn_parse_footer_links(cyn_opt('footerLinks', "GitHub|https://github.com/\nRSS|/feed/"));

$isPaged = ($this->_currentPage > 1);
$siteDesc = trim((string) $this->options->description);

// 收集全部分类，并拆出「工程笔记」与「音乐伴奏」两条真实数据流
$navCategories = [];
$musicCatUrl = '';
$this->widget('Widget_Metas_Category_List')->to($catWidget);
while ($catWidget->next()) {
    $navCategories[] = [
        'name' => $catWidget->name,
        'slug' => $catWidget->slug,
        'permalink' => $catWidget->permalink,
        'count' => $catWidget->count,
    ];
    if ($musicSlug !== '' && $catWidget->slug === $musicSlug) {
        $musicCatUrl = $catWidget->permalink;
    }
}

$noteItems = [];
$beatItems = [];
$licensePost = null;
$db = Typecho_Db::get();
$allPosts = $this->widget('Widget_Contents_Post_Recent@home_split', 'pageSize=60');
while ($allPosts->next()) {
    $catSlug = !empty($allPosts->categories[0]['slug']) ? $allPosts->categories[0]['slug'] : '';
    $catName = !empty($allPosts->categories[0]['name']) ? $allPosts->categories[0]['name'] : ($isEn ? 'Note' : '笔记');
    $audioUrl = isset($allPosts->fields->audio) ? trim((string) $allPosts->fields->audio) : '';
    $isSticky = isset($allPosts->fields->sticky) && (string) $allPosts->fields->sticky === '1';

    $rawText = (string) ($allPosts->text ?? '');
    if ($rawText === '') {
        $rowText = $db->fetchRow($db->select('text')->from('table.contents')->where('cid = ?', $allPosts->cid));
        $rawText = (string) ($rowText['text'] ?? '');
    }
    $plain = preg_replace('/<!--markdown-->/i', '', $rawText);
    $plain = preg_replace('/```[\s\S]*?```/', ' ', $plain);
    $plain = preg_replace('/!\[[^\]]*\]\([^)]*\)/', ' ', $plain);
    $plain = preg_replace('/\[([^\]]+)\]\([^)]*\)/', '$1', $plain);
    $plain = preg_replace('/[#>*`_~\-]+/', ' ', strip_tags($plain));
    $plain = trim(preg_replace('/\s+/', ' ', $plain));
    $excerpt = function_exists('mb_substr') ? (mb_strlen($plain, 'UTF-8') > 90 ? mb_substr($plain, 0, 90, 'UTF-8') . '...' : $plain) : substr($plain, 0, 140);

    $item = [
        'title' => $allPosts->title,
        'permalink' => $allPosts->permalink,
        'date' => date('Y.m.d', $allPosts->created),
        'cat' => $catName,
        'slug' => $catSlug,
        'excerpt' => $excerpt,
        'audio' => $audioUrl,
        'sticky' => $isSticky,
    ];

    if ($musicSlug !== '' && $catSlug === $musicSlug) {
        if ($isSticky && !$audioUrl && $licensePost === null) {
            $licensePost = $item;
        } elseif ($audioUrl !== '') {
            $beatItems[] = $item;
        } else {
            $noteItems[] = $item;
        }
    } else {
        $noteItems[] = $item;
    }
}
$totalPosts = count($noteItems);
$totalBeats = count($beatItems);

$L = $isEn ? [
    'html_lang' => 'en',
    'nav_journal' => 'Journal',
    'nav_beats' => 'Beats',
    'nav_about' => 'About',
    'nav_stack' => 'Stack',
    'nav_work' => 'Lab',
    'search_ph' => 'Search...',
    'hero_kicker' => '(00) ' . $authorName . ' · Engineering & Notes',
    'hero_h1_1' => cyn_opt('heroTitleEn1', 'From a single chip,'),
    'hero_h1_2' => cyn_opt('heroTitleEn2', 'to a single screen'),
    'hero_sub' => cyn_opt('heroSubEn', '— Engineering notes, hardware experiments, original audio, and browser tools.'),
    'hero_btn_1' => 'Notes ↓',
    'hero_btn_2' => 'Beats ♪',
    'hero_btn_3' => 'Tools',
    'stat_1' => $totalPosts === 1 ? 'Note' : 'Notes',
    'stat_2' => $totalBeats === 1 ? 'Beat' : 'Beats',
    'stat_3' => 'Online Tools',
    'stat_4' => 'Latency',
    'sec_journal' => '(01) Journal',
    'page_label' => 'Page ' . $this->_currentPage,
    'total_label' => $totalPosts === 1 ? '%d Post' : '%d Posts',
    'journal_h1' => 'Notes &',
    'journal_h2' => 'Writing.',
    'view_grid' => 'Grid',
    'view_list' => 'List',
    'load_more' => 'Load more ↓',
    'sec_beats' => '(02) Beats',
    'beats_h1' => 'Original',
    'beats_h2' => 'Beats.',
    'beats_all' => 'All Beats →',
    'beats_license' => 'Licensing',
    'beats_note' => 'Free for non-commercial use (Credit: ' . $authorName . '). Commercial licensing:',
    'beats_copy_wx' => 'WeChat: ' . $contactWechat,
    'beats_copied' => 'WeChat copied: ' . $contactWechat,
    'sec_about' => '(03) About',
    'about_stmt' => cyn_opt('aboutStmtEn', 'I build full-stack & IoT systems — from embedded firmware and protocols to cloud backends and web interfaces.'),
    'about_hl' => cyn_opt('aboutHlEn', 'full-stack & IoT systems'),
    'm1_t' => 'Hardware & Firmware',
    'm2_t' => 'Protocols & Cloud',
    'm3_t' => 'Creative & Audio',
    'm3_v' => 'Emo · Lo-Fi · Type Beats · Licensing',
    'sec_stack' => '(04) Stack',
    'stack_h1' => 'Full-stack',
    'stack_h2' => 'pipeline.',
    'layers' => [
        ['Hardware', 'Silicon', 'Part selection, schematic review, and power budgets.'],
        ['Firmware', 'Firmware', 'RTOS firmware, low-power state machines, OTA, and diagnostics.'],
        ['Connectivity', 'Connectivity', 'Protocol selection, reconnect logic, and reliable messaging.'],
        ['Cloud', 'Cloud', 'Device ingestion, rule engines, and time-series storage.'],
        ['Interface', 'Interface', 'Real-time consoles, mobile apps, and web dashboards.'],
    ],
    'sec_work' => '(05) Tools',
    'work_h1' => 'Online',
    'work_h2' => 'Tools.',
    'tools' => [
        ['Browser Hardware Console (Serial)', 'WebSerial · WebSocket'],
        ['Local File Converter & Compressor', 'WebP · PNG · JSON · CSV · Base64'],
        ['IoT Packet & CRC Debugger', 'HEX · CRC16 · IEEE-754 · 16-bit'],
        ['QR Code & Wi-Fi Provisioning', 'QR Code · Wi-Fi · SVG / PNG'],
    ],
    'sec_contact' => '(06) Contact',
    'contact_h1' => 'Get in',
    'contact_h2' => 'touch.',
    'contact_sub' => 'For projects, collaborations, or inquiries, feel free to reach out.',
    'foot_serial' => 'Serial Console',
    'dock_label' => 'Filter:',
    'dock_all' => 'All',
] : [
    'html_lang' => 'zh-CN',
    'nav_journal' => '笔记',
    'nav_beats' => '伴奏',
    'nav_about' => '关于',
    'nav_stack' => '技术栈',
    'nav_work' => '工具',
    'search_ph' => '搜索...',
    'hero_kicker' => '(00) ' . $authorName . ' · 工程笔记与作品',
    'hero_h1_1' => cyn_opt('heroTitleZh1', '从一颗芯片，'),
    'hero_h1_2' => cyn_opt('heroTitleZh2', '到一块屏幕'),
    'hero_sub' => cyn_opt('heroSubZh', '— 写代码、折腾硬件，偶尔也做点音乐。这里是个人工程笔记与在线工具站。'),
    'hero_btn_1' => '看笔记 ↓',
    'hero_btn_2' => '听伴奏 ♪',
    'hero_btn_3' => '用工具',
    'stat_1' => '文章',
    'stat_2' => '伴奏',
    'stat_3' => '在线工具',
    'stat_4' => '延迟',
    'sec_journal' => '(01) 笔记 · Journal',
    'page_label' => '第 ' . $this->_currentPage . ' 页',
    'total_label' => '共 %d 篇',
    'journal_h1' => '记录与',
    'journal_h2' => '笔记。',
    'view_grid' => '卡片',
    'view_list' => '列表',
    'load_more' => '展开更多 ↓',
    'sec_beats' => '(02) 音乐伴奏 · Beats',
    'beats_h1' => '原创',
    'beats_h2' => '伴奏。',
    'beats_all' => '全部伴奏 →',
    'beats_license' => '授权声明',
    'beats_note' => '非商业免费使用（署名：' . $authorName . '），商业授权联系：',
    'beats_copy_wx' => '复制微信 ' . $contactWechat,
    'beats_copied' => '已复制微信号：' . $contactWechat,
    'sec_about' => '(03) 关于 · About',
    'about_stmt' => cyn_opt('aboutStmtZh', '平时写全栈与物联网开发，从嵌入式固件、通信协议到云端和前端都折腾；业余时间也写点笔记和工具。'),
    'about_hl' => cyn_opt('aboutHlZh', '全栈与物联网开发'),
    'm1_t' => '硬件与固件',
    'm2_t' => '协议与云端',
    'm3_t' => '音频与创作',
    'm3_v' => 'Emo · Lo-Fi · Type Beats · 商业授权',
    'sec_stack' => '(04) 技术栈 · Stack',
    'stack_h1' => '硬件到云端，',
    'stack_h2' => '完整链路。',
    'layers' => [
        ['硬件', 'Silicon', '芯片选型、原理图评审与功耗预算。'],
        ['固件', 'Firmware', 'RTOS 固件、低功耗状态机、OTA 升级与现场诊断。'],
        ['连接', 'Connectivity', '按场景选型协议，处理弱网重连与可靠传输。'],
        ['云端', 'Cloud', '设备接入、规则引擎与时序数据存储。'],
        ['界面', 'Interface', '实时控制台、移动端与数据可视化界面。'],
    ],
    'sec_work' => '(05) 在线工具',
    'work_h1' => '在线',
    'work_h2' => '工具。',
    'tools' => [
        ['浏览器硬件通信终端（串口助手）', 'WebSerial · WebSocket'],
        ['本地文件转换与压缩助手', 'WebP · PNG · JSON · CSV · Base64'],
        ['物联网报文与 CRC 校验台', 'HEX · CRC16 · IEEE-754 · 16-bit'],
        ['二维码与 Wi-Fi 配网工坊', 'QR Code · Wi-Fi · SVG / PNG'],
    ],
    'sec_contact' => '(06) 联系',
    'contact_h1' => '联系',
    'contact_h2' => '我。',
    'contact_sub' => '项目合作、技术交流或授权咨询，欢迎直接发邮件。',
    'foot_serial' => '串口助手',
    'dock_label' => '分类：',
    'dock_all' => '全部',
];
$ogTitle = $this->options->title;
$ogDesc = $siteDesc !== '' ? $siteDesc : ($isEn ? 'Engineering notes, original audio, and browser tools.' : '个人工程笔记、原创音频与在线工具站。');
?>
<!DOCTYPE html>
<html lang="<?php echo $L['html_lang']; ?>" data-lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php $this->options->title(); ?><?php if ($isPaged) echo ' - 第 ' . $this->_currentPage . ' 页'; ?></title>
<link rel="icon" type="image/svg+xml" href="<?php $this->options->themeUrl('assets/favicon.svg'); ?>">
<link rel="canonical" href="<?php $this->options->siteUrl(); ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($ogDesc, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php $this->options->siteUrl(); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&family=Instrument+Serif:ital@0;1&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&family=Instrument+Serif:ital@0;1&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet"></noscript>
<style>
/* =========================================================
   1. Signal Orange Tokens — 2 条曲线 · 3 档时长 · 悬停"进快出慢"
   ========================================================= */
:root {
  --e-out: cubic-bezier(.22, 1, .36, 1);
  --e-io:  cubic-bezier(.65, 0, .35, 1);
  --t1: .18s; --t2: .42s; --t3: .8s;
  --leave: .6s;

  --bg: #0C0C0B;
  --fg: #EDEBE6;
  --muted: #9A968E;
  --line: rgba(237, 235, 230, .11);
  --accent: #FF4F1F;
  --ink: #0C0C0B;
  --card: #141412;
  --card2: #1C1C19;

  --f-sans: 'Geist', 'Noto Sans SC', system-ui, sans-serif;
  --f-cn: 'Noto Sans SC', 'Geist', sans-serif;
  --f-mono: 'Geist Mono', ui-monospace, Menlo, monospace;
  --f-serif: 'Instrument Serif', 'Times New Roman', serif;
  --pad: clamp(20px, 4vw, 56px);
  --gap: clamp(12px, 1.4vw, 20px);
}

/* =========================================================
   2. Base
   ========================================================= */
@view-transition { navigation: auto; }
::view-transition-old(root), ::view-transition-new(root) { animation-duration: .45s; animation-timing-function: var(--e-out); }

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html.lenis, html.lenis body { height: auto; }
.lenis.lenis-smooth { scroll-behavior: auto !important; }
html { background: var(--bg); }
body {
  background: var(--bg); color: var(--fg);
  font-family: var(--f-sans); font-size: 16px; line-height: 1.6;
  -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility;
  overflow-x: hidden;
}
a { color: inherit; text-decoration: none; }
button, input { font: inherit; color: inherit; background: none; border: 0; }
button { cursor: pointer; }
::selection { background: var(--accent); color: var(--ink); }
:focus-visible { outline: 1.5px solid var(--accent); outline-offset: 4px; }

.mono { font-family: var(--f-mono); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; }
.muted { color: var(--muted); }
.serif { font-family: var(--f-serif); font-style: italic; font-weight: 400; letter-spacing: 0; }
.wrap { padding: 0 var(--pad); }

/* 极淡静态噪点 */
.grain {
  position: fixed; inset: 0; z-index: 90; pointer-events: none; opacity: .045;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* 顶部阅读进度条 */
#scroll-progress {
  position: fixed; top: 0; left: 0; height: 2px; width: 0%; z-index: 95;
  background: var(--accent); pointer-events: none;
}

.pill {
  display: inline-flex; align-items: center; gap: 8px; height: 34px; padding: 0 15px;
  border-radius: 99px; background: var(--fg); color: var(--bg); font-size: 13px; white-space: nowrap;
  transition: background-color var(--leave) var(--e-out), color var(--leave) var(--e-out);
}
.pill:hover { background: var(--accent); color: var(--ink); transition-duration: var(--t1); }
.pill.ghost { background: transparent; color: var(--fg); box-shadow: inset 0 0 0 1px var(--line); }
.pill.ghost:hover { background: var(--fg); color: var(--bg); }

/* =========================================================
   3. Loader — 保留描边字标，总时长 ≈ 1.1s，仅首访
   ========================================================= */
#loader {
  position: fixed; inset: 0; z-index: 200; background: var(--bg);
  display: grid; place-items: center;
  clip-path: inset(0 0 0 0);
  transition: clip-path .7s var(--e-io);
}
#loader.out { clip-path: inset(0 0 100% 0); }
#loader.gone { display: none; }
#loader svg { width: min(260px, 64vw); overflow: visible; }
#loader .l {
  fill: none; stroke: var(--fg); stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
  stroke-dasharray: 160; stroke-dashoffset: 160;
  transition: stroke-dashoffset .5s var(--e-out);
  transition-delay: calc(var(--i) * 32ms);
}
#loader .s {
  stroke: var(--accent); stroke-width: 2.2; stroke-linecap: round; opacity: 0;
  transition: opacity .3s, transform .45s var(--e-out); transition-delay: .3s;
}
#loader .s1 { transform: translate(-10px, 16px); }
#loader .s2 { transform: translate(10px, -16px); }
#loader.run .l { stroke-dashoffset: 0; }
#loader.run .s { opacity: 1; transform: none; }

/* =========================================================
   4. Nav（左上 CYNICISM · 中间导航与搜索 · 右上「犬儒」Logo）
   ========================================================= */
.nav {
  position: fixed; top: 0; left: 0; right: 0; z-index: 50;
  display: flex; align-items: center; justify-content: space-between; gap: 20px;
  padding: 18px var(--pad);
  transition: transform var(--leave) var(--e-io);
}
.nav.hide { transform: translate3d(0, -110%, 0); }
.nav::before {
  content: ""; position: absolute; inset: 0 0 -28px; z-index: -1; pointer-events: none;
  background: linear-gradient(var(--bg) 38%, transparent);
}
.brand { display: flex; align-items: center; gap: 10px; font-weight: 600; letter-spacing: .04em; font-size: 14px; }
.brand i { width: 8px; height: 8px; background: var(--accent); display: block; }

.nav-mid { display: flex; align-items: center; gap: 22px; }
.nav-links { display: flex; gap: 24px; font-size: 14px; white-space: nowrap; }
.nav-links a { position: relative; color: var(--muted); white-space: nowrap; flex-shrink: 0; transition: color var(--leave) var(--e-out); }
.nav-links a:hover { color: var(--fg); transition-duration: var(--t1); }
.nav-links a::after {
  content: ""; position: absolute; left: 0; right: 0; bottom: -4px; height: 1px; background: currentColor;
  transform: scaleX(0); transform-origin: right; transition: transform var(--leave) var(--e-out);
}
.nav-links a:hover::after { transform: scaleX(1); transform-origin: left; transition-duration: var(--t2); }

.nav-burger {
  display: none; width: 34px; height: 34px; border: 1px solid var(--line); border-radius: 99px;
  align-items: center; justify-content: center; color: var(--fg); flex-shrink: 0;
}
.mob-drawer {
  position: fixed; inset: 0; z-index: 150; background: rgba(12, 12, 11, .97);
  padding: 24px var(--pad) 40px; display: flex; flex-direction: column; gap: 24px;
  opacity: 0; visibility: hidden; pointer-events: none; transform: translateY(-10px);
  transition: opacity var(--t2) var(--e-out), transform var(--t2) var(--e-out), visibility var(--t2);
}
.mob-drawer.open { opacity: 1; visibility: visible; pointer-events: auto; transform: none; }
.mob-drawer-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid var(--line); }
.mob-nav { display: flex; flex-direction: column; gap: 6px; }
.mob-nav a { font-family: var(--f-cn); font-size: 26px; font-weight: 500; padding: 8px 0; border-bottom: 1px solid var(--line); }
.mob-search { display: flex; border: 1px solid var(--line); padding: 10px 14px; gap: 10px; }
.mob-search input { flex: 1; font-size: 14px; outline: none; }
.mob-cats { display: flex; flex-wrap: wrap; gap: 8px; }
.mob-cats a { padding: 6px 12px; border: 1px solid var(--line); border-radius: 99px; font-size: 12px; color: var(--muted); }

.nav-search {
  position: relative; display: flex; align-items: center;
  width: 32px; height: 32px; border-radius: 99px; border: 1px solid transparent; overflow: hidden;
  transition: width var(--t2) var(--e-out), border-color var(--t2) var(--e-out), background-color var(--t2) var(--e-out);
}
.nav-search:hover, .nav-search:focus-within { width: 176px; border-color: var(--line); background: var(--card); }
.nav-search input {
  width: 100%; height: 100%; padding: 0 34px 0 13px; font-size: 12.5px; opacity: 0; outline: none;
  transition: opacity var(--t2) var(--e-out);
}
.nav-search:hover input, .nav-search:focus-within input { opacity: 1; }
.nav-search input::placeholder { color: var(--muted); }
.nav-search button {
  position: absolute; right: 0; width: 32px; height: 32px; display: grid; place-items: center;
  color: var(--muted); transition: color var(--t1);
}
.nav-search:hover button, .nav-search:focus-within button { color: var(--fg); }

.nav-logo { display: flex; align-items: center; gap: 14px; }
.nav-logo img {
  height: 30px; width: auto; display: block;
  filter: invert(1) brightness(1.05); opacity: .88;
  transition: opacity var(--leave) var(--e-out), transform var(--t2) var(--e-out);
}
.nav-logo:hover img { opacity: 1; transform: translateY(-1px); transition-duration: var(--t1); }
.coffee-steam { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); transition: color var(--leave) var(--e-out); }
.nav-logo:hover .coffee-steam { color: var(--accent); transition-duration: var(--t1); }
.coffee-steam .st { transform-origin: center bottom; animation: steam 3.2s var(--e-io) infinite; }
.coffee-steam .st2 { animation-delay: -1.6s; }
@keyframes steam { 0%, 100% { opacity: .25; transform: translateY(1px); } 50% { opacity: .9; transform: translateY(-1.5px); } }
.bean-dot { display: inline-block; width: 11px; height: 11px; vertical-align: -1.5px; margin-right: 5px; color: var(--accent); opacity: .8; }
.lang-switch {
  display: inline-flex; align-items: center; height: 24px; padding: 0 9px; border-radius: 99px;
  border: 1px solid var(--line); color: var(--muted); transition: all var(--t2) var(--e-out);
}
.lang-switch:hover { border-color: var(--accent); color: var(--fg); }
@keyframes led { 0%, 100% { opacity: 1; } 50% { opacity: .25; } }

/* =========================================================
   5. Reveal 原语
   ========================================================= */
.line { display: block; overflow: hidden; padding-bottom: .06em; margin-bottom: -.06em; }
.line > span { display: inline-block; transform: translate3d(0, 108%, 0); transition: transform 1.1s var(--e-out); transition-delay: var(--d, 0s); }
.in .line > span, .line.in > span { transform: none; }

.up { opacity: 0; transform: translate3d(0, 22px, 0); transition: opacity var(--t3) var(--e-out), transform var(--t3) var(--e-out); transition-delay: var(--d, 0s); }
.up.in { opacity: 1; transform: none; }

/* =========================================================
   6. Hero（首屏 + UART 115200 波形）
   ========================================================= */
.hero { position: relative; min-height: 100svh; display: flex; flex-direction: column; justify-content: flex-end; padding-top: 110px; }
.hero-inner { will-change: transform, opacity; }
.hero-kicker { display: flex; flex-wrap: wrap; gap: 28px; margin-bottom: clamp(22px, 3.6vh, 44px); }
.hero h1 {
  font-family: var(--f-cn); font-weight: 700;
  font-size: clamp(50px, 10.2vw, 170px); line-height: 1.0; letter-spacing: -.045em;
}
.hero h1 .led-big { display: inline-block; width: .13em; height: .13em; background: var(--accent); margin-left: .06em; vertical-align: .06em; animation: led 2.4s var(--e-io) infinite; }
.hero-bottom {
  display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 24px;
  margin-top: clamp(18px, 3vh, 32px);
}
.hero-sub { font-size: clamp(20px, 2.3vw, 34px); line-height: 1.25; max-width: 24em; }
.hero-sub .muted { font-family: var(--f-sans); font-style: normal; }
.hero-cta { display: flex; gap: 10px; }

.signal { position: relative; margin-top: clamp(28px, 5.5vh, 64px); border-top: 1px solid var(--line); }
.signal-head { display: flex; justify-content: space-between; padding: 12px 0 4px; }
#wave {
  display: block; width: 100%; height: 88px;
  -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
          mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
}
.stats { display: grid; grid-template-columns: repeat(4, 1fr); border-top: 1px solid var(--line); }
.stat { padding: 16px 0 26px; }
.stat b { display: block; font-weight: 500; font-size: clamp(22px, 2.3vw, 32px); letter-spacing: -.03em; line-height: 1.2; font-variant-numeric: tabular-nums; }

/* =========================================================
   7. Section 通用
   ========================================================= */
section { position: relative; }
.sec-head { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-top: 1px solid var(--line); }
.big { font-family: var(--f-cn); font-weight: 700; font-size: clamp(34px, 5.4vw, 82px); line-height: 1.06; letter-spacing: -.04em; }

/* =========================================================
   8. Blog 核心（3 列直角卡片 · 悬停/聚焦强调色擦入 + 列表切换）
   ========================================================= */
.journal { padding: clamp(72px, 11vh, 130px) 0 clamp(90px, 14vh, 150px); }
.journal-top {
  display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 24px;
  margin: 24px 0 40px;
}
.view-toggle { display: inline-flex; border: 1px solid var(--line); border-radius: 99px; padding: 3px; gap: 2px; }
.view-toggle button {
  height: 28px; padding: 0 13px; border-radius: 99px; font-size: 12px; color: var(--muted);
  transition: background-color var(--t2) var(--e-out), color var(--t2) var(--e-out);
}
.view-toggle button.on { background: var(--fg); color: var(--bg); }

.blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); grid-auto-rows: 1fr; gap: var(--gap); }
.post-card {
  position: relative; display: flex; flex-direction: column; justify-content: space-between;
  min-height: 268px; gap: 20px; padding: clamp(20px, 1.9vw, 28px);
  background: var(--card); border: 1px solid transparent; isolation: isolate; overflow: hidden;
  transition: color var(--leave) var(--e-out), border-color var(--leave) var(--e-out);
}
.post-card::before {
  content: ""; position: absolute; inset: 0; z-index: -1; background: var(--accent);
  transform: scaleY(0); transform-origin: bottom;
  transition: transform var(--leave) var(--e-out);
}
.post-card[hidden] { display: none; }
.post-card .p-top { display: flex; flex-direction: column; gap: 14px; }
.post-card .p-date { color: var(--muted); transition: color var(--leave) var(--e-out); }
.post-card h3 {
  font-family: var(--f-cn); font-weight: 500;
  font-size: clamp(17px, 1.45vw, 22px); line-height: 1.38; letter-spacing: -.015em;
  transition: color var(--leave) var(--e-out), transform var(--leave) var(--e-out);
}
.post-card .p-desc {
  font-size: 13.5px; line-height: 1.65; color: rgba(237, 235, 230, .74);
  display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
  transition: color var(--leave) var(--e-out);
}
.post-card .p-foot {
  display: flex; justify-content: space-between; align-items: center;
  padding-top: 16px; border-top: 1px solid var(--line); font-size: 13px; color: var(--muted);
  transition: color var(--leave) var(--e-out), border-color var(--leave) var(--e-out);
}
.post-card .p-go { display: inline-flex; align-items: center; gap: 6px; color: var(--ink); opacity: 0; transform: translateX(-8px); transition: opacity var(--leave) var(--e-out), transform var(--leave) var(--e-out); }

.post-card.is-selected,
.post-card:focus-visible { color: var(--ink); transition-duration: var(--t2); }
.post-card.is-selected::before,
.post-card:focus-visible::before { transform: scaleY(1); transform-origin: top; transition-duration: .48s; }
.post-card.is-selected .p-date,
.post-card.is-selected .p-desc,
.post-card.is-selected .p-foot,
.post-card:focus-visible .p-date,
.post-card:focus-visible .p-desc,
.post-card:focus-visible .p-foot { color: rgba(12, 12, 11, .78); opacity: 1; transition-duration: var(--t2); }
.post-card.is-selected .p-foot,
.post-card:focus-visible .p-foot { border-color: rgba(12, 12, 11, .22); }
.post-card.is-selected h3,
.post-card:focus-visible h3 { color: var(--ink); transform: translateY(-2px); transition-duration: .42s; }
.post-card.is-selected .p-go,
.post-card:focus-visible .p-go { opacity: 1; transform: none; transition-duration: var(--t2); }

@media (hover: hover) and (pointer: fine) {
  .blog-grid:hover .post-card:not(:hover):not(.is-selected) h3 { color: var(--muted); }
  .blog-grid .post-card:hover { color: var(--ink); transition-duration: var(--t2); }
  .blog-grid .post-card:hover::before { transform: scaleY(1); transform-origin: top; transition-duration: .48s; }
  .blog-grid .post-card:hover h3 { color: var(--ink); transform: translateY(-2px); transition-duration: .42s; }
  .blog-grid .post-card:hover .p-date,
  .blog-grid .post-card:hover .p-desc,
  .blog-grid .post-card:hover .p-foot { color: rgba(12, 12, 11, .78); opacity: 1; transition-duration: var(--t2); }
  .blog-grid .post-card:hover .p-foot { border-color: rgba(12, 12, 11, .22); }
  .blog-grid .post-card:hover .p-go { opacity: 1; transform: none; transition-duration: var(--t2); }
}

/* 列表模式 */
.blog-grid.is-list { grid-template-columns: 1fr; grid-auto-rows: auto; gap: 0; border-bottom: 1px solid var(--line); }
.blog-grid.is-list .post-card {
  min-height: 0; aspect-ratio: auto; background: transparent; border: 0; border-top: 1px solid var(--line); overflow: visible;
  padding: 24px 0; display: grid; grid-template-columns: 120px 1fr 110px 80px; align-items: baseline; gap: 20px;
}
.blog-grid.is-list .post-card::before { inset: 0 calc(var(--pad) * -1); }
.blog-grid.is-list .p-top { display: contents; }
.blog-grid.is-list .p-desc { display: none; }
.blog-grid.is-list .p-foot { display: contents; border: 0; padding: 0; }
.blog-grid.is-list .post-card h3 { font-size: clamp(18px, 1.8vw, 25px); }
.blog-grid.is-list .post-card:hover h3,
.blog-grid.is-list .post-card.is-selected h3 { color: var(--ink); transform: translateX(10px); }
.blog-grid.is-list .p-go { justify-self: end; opacity: .45; transform: none; color: var(--fg); }
.blog-grid.is-list .post-card:hover .p-go,
.blog-grid.is-list .post-card.is-selected .p-go { opacity: 1; color: var(--ink); transform: translateX(4px); }

/* Typecho 分页 */
.pager { margin-top: 48px; display: flex; justify-content: center; }
.pager .page-navigator { list-style: none; display: flex; gap: 20px; align-items: center; font-family: var(--f-mono); font-size: 12px; letter-spacing: .12em; color: var(--muted); }
.pager .page-navigator a { padding: 6px 10px; transition: color var(--t1); }
.pager .page-navigator a:hover { color: var(--accent); }
.pager .page-navigator .current a { color: var(--fg); border-bottom: 1.5px solid var(--accent); }

/* =========================================================
   8.5 Beats — 厂牌级伴奏试听行 + 吸底迷你播放器
   ========================================================= */
.beats { padding: clamp(70px, 11vh, 130px) 0; }
.beats-top { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px; margin: 24px 0 36px; }
.beats-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.beat-list { border-bottom: 1px solid var(--line); }
.beat-row {
  position: relative; display: grid; grid-template-columns: 44px 44px 1.2fr 1.4fr 76px 64px; align-items: center; gap: 16px;
  padding: 20px 0; border-top: 1px solid var(--line); cursor: pointer;
  transition: background-color var(--leave) var(--e-out);
}
.beat-row:hover { background: rgba(237, 235, 230, .03); transition-duration: var(--t1); }
.beat-row.is-playing { background: rgba(255, 79, 31, .06); }
.beat-play {
  width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--line);
  display: grid; place-items: center; color: var(--fg); flex: none;
  transition: background-color var(--t2) var(--e-out), border-color var(--t2) var(--e-out), color var(--t2) var(--e-out);
}
.beat-row:hover .beat-play, .beat-row.is-playing .beat-play { background: var(--accent); border-color: var(--accent); color: var(--ink); }
.beat-title { font-family: var(--f-cn); font-weight: 500; font-size: clamp(16px, 1.5vw, 20px); letter-spacing: -.015em; display: flex; align-items: center; gap: 10px; }
.beat-eq { display: inline-flex; align-items: flex-end; gap: 2px; height: 12px; opacity: 0; transition: opacity .25s; }
.beat-row.is-playing .beat-eq { opacity: 1; }
.beat-eq i { display: block; width: 2px; background: var(--accent); height: 4px; animation: eq .8s ease-in-out infinite alternate; }
.beat-eq i:nth-child(2) { animation-delay: -.28s; }
.beat-eq i:nth-child(3) { animation-delay: -.55s; }
@keyframes eq { 0% { height: 3px; } 100% { height: 12px; } }
.beat-desc { font-size: 13px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.beat-time { text-align: right; font-variant-numeric: tabular-nums; }
.beat-link { justify-self: end; color: var(--muted); transition: color var(--t1); }
.beat-link:hover { color: var(--accent); }
.beat-seek {
  position: absolute; left: 0; right: 0; bottom: 0; height: 6px; cursor: pointer;
}
.beat-seek span {
  position: absolute; left: 0; bottom: 0; height: 2px; width: 0%; background: var(--accent);
  transition: width .1s linear;
}
.license-bar {
  margin-top: 24px; padding: 18px 22px; background: var(--card); border: 1px solid var(--line);
  display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; font-size: 13.5px;
}

/* 吸底迷你播放条 */
.mini-player {
  position: fixed; left: 20px; right: 20px; bottom: 20px; z-index: 80;
  max-width: 760px; margin: 0 auto;
  background: rgba(20, 20, 18, .92); border: 1px solid var(--line);
  backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
  padding: 12px 18px; display: flex; align-items: center; gap: 16px;
  transform: translate3d(0, 140%, 0); opacity: 0; visibility: hidden; pointer-events: none;
  transition: transform var(--t2) var(--e-out), opacity var(--t2) var(--e-out), visibility var(--t2);
}
.mini-player.show { transform: none; opacity: 1; visibility: visible; pointer-events: auto; }
.mini-bar { flex: 1; height: 18px; display: flex; align-items: center; cursor: pointer; }
.mini-track { width: 100%; height: 2px; background: var(--line); position: relative; }
.mini-fill { position: absolute; left: 0; top: 0; bottom: 0; width: 0%; background: var(--accent); }
.mini-toast {
  position: fixed; right: 24px; bottom: 84px; z-index: 99;
  background: var(--accent); color: var(--ink); padding: 9px 15px; border-radius: 99px;
  font-size: 12.5px; font-weight: 500; opacity: 0; transform: translateY(8px); pointer-events: none;
  transition: opacity .25s var(--e-out), transform .25s var(--e-out);
}
.mini-toast.show { opacity: 1; transform: none; }
@media (max-width: 860px) {
  .beat-row { grid-template-columns: 38px 1fr 62px 54px; gap: 10px; }
  .beat-idx, .beat-desc { display: none; }
}

/* =========================================================
   9. About（纯排版声明 + 3 列摘要）
   ========================================================= */
.about { padding: clamp(90px, 15vh, 180px) 0; }
.about-copy { margin-top: 40px; }
.about-copy p {
  font-family: var(--f-cn); font-weight: 500; max-width: 24em;
  font-size: clamp(24px, 3.3vw, 48px); line-height: 1.42; letter-spacing: -.02em;
}
.about-copy .c { opacity: .34; transition: opacity .45s var(--e-out); }
.about-copy .c.on { opacity: 1; }
.about-copy .c.hl.on { color: var(--accent); }
.about-meta {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
  margin-top: 48px; padding-top: 24px; border-top: 1px solid var(--line);
}
.about-meta b { display: block; font-weight: 500; font-size: 15px; margin-bottom: 4px; }

/* Marquee */
.marquee { overflow: hidden; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); padding: 24px 0; }
.marquee-track { display: flex; align-items: baseline; width: max-content; will-change: transform; }
.marquee span { font-family: var(--f-sans); font-weight: 500; font-size: clamp(28px, 4.2vw, 60px); letter-spacing: -.03em; padding-right: .7em; white-space: nowrap; }
.marquee span.serif { font-size: calc(clamp(28px, 4.2vw, 60px) * 1.08); }
.marquee span:nth-child(even) { color: var(--muted); }
.marquee span em { font-style: normal; color: var(--accent); padding-right: .7em; }

/* =========================================================
   10. Stack — 数据包沿链路下行
   ========================================================= */
.stack { padding: clamp(90px, 15vh, 170px) 0; }
.stack-grid { display: grid; grid-template-columns: 5fr 7fr; gap: clamp(32px, 6vw, 100px); }
.stack-side { position: sticky; top: 20vh; align-self: start; }
.stack-side .big { margin: 18px 0 40px; }
.counter { display: flex; align-items: baseline; gap: 14px; }
.roll { height: 1em; overflow: hidden; font-size: clamp(60px, 7.6vw, 120px); line-height: 1; font-weight: 500; letter-spacing: -.05em; font-variant-numeric: tabular-nums; }
.roll-col { display: flex; flex-direction: column; transition: transform var(--t3) var(--e-out); }
.roll-col span { height: 1em; }
.stack-list { position: relative; padding-left: 44px; }
.rail { position: absolute; left: 4px; top: 0; bottom: 0; width: 1px; background: var(--line); }
.rail-fill { position: absolute; left: 0; top: 0; width: 1px; height: 100%; background: var(--fg); transform-origin: top; transform: scaleY(0); }
.packet { position: absolute; left: -4px; top: 0; width: 9px; height: 9px; background: var(--accent); will-change: transform; }
.layer { padding: 32px 0 44px; border-bottom: 1px solid var(--line); opacity: .48; transition: opacity var(--leave) var(--e-out); }
.layer.active { opacity: 1; transition-duration: var(--t2); }
.layer h3 { display: flex; align-items: baseline; gap: 16px; font-family: var(--f-cn); font-weight: 500; font-size: clamp(24px, 2.6vw, 38px); letter-spacing: -.03em; }
.layer h3 .serif { font-size: .82em; color: var(--muted); }
.layer p { margin: 12px 0 18px; max-width: 34em; color: var(--muted); line-height: 1.8; }
.tags { display: flex; flex-wrap: wrap; gap: 8px; }
.tag { font-family: var(--f-mono); font-size: 11.5px; padding: 5px 11px; border: 1px solid var(--line); border-radius: 99px; transition: border-color var(--leave) var(--e-out); }
.layer.active .tag { border-color: rgba(237, 235, 230, .28); }

/* =========================================================
   11. Work & Tools — 行反色擦入 + 跟随光标遥测卡
   ========================================================= */
.work { padding: clamp(70px, 11vh, 130px) 0; }
.work .big { margin: 26px 0 52px; }
.rows { border-bottom: 1px solid var(--line); }
.row {
  position: relative; display: grid; grid-template-columns: 64px 1fr auto 70px 40px; align-items: center; gap: 20px;
  padding: 28px 0; border-top: 1px solid var(--line); isolation: isolate;
  transition: color var(--leave) var(--e-out);
}
.row::before {
  content: ""; position: absolute; inset: 0 calc(var(--pad) * -1); z-index: -1; background: var(--accent);
  transform: scaleY(0); transform-origin: bottom; transition: transform var(--leave) var(--e-out);
}
.row h4 { font-family: var(--f-cn); font-weight: 500; font-size: clamp(20px, 2.4vw, 34px); letter-spacing: -.03em; line-height: 1.2; transition: transform var(--leave) var(--e-out); }
.row .arr { justify-self: end; transform: rotate(-45deg); transition: transform var(--leave) var(--e-out); }
.row .muted { transition: color var(--leave) var(--e-out); }
@media (hover: hover) and (pointer: fine) {
  .row:hover { color: var(--ink); transition-duration: var(--t2); }
  .row:hover .muted { color: var(--ink); transition-duration: var(--t2); }
  .row:hover::before { transform: scaleY(1); transform-origin: top; transition-duration: .5s; }
  .row:hover h4 { transform: translateX(14px); transition-duration: .5s; }
  .row:hover .arr { transform: none; transition-duration: .5s; }
}
.preview {
  position: fixed; left: 0; top: 0; z-index: 40; width: 290px; height: 196px; pointer-events: none;
  background: var(--card); color: var(--fg); border: 1px solid var(--line); overflow: hidden;
  opacity: 0; scale: .88; transition: opacity var(--t2) var(--e-out), scale var(--t2) var(--e-out);
  will-change: transform;
}
.preview.show { opacity: 1; scale: 1; }
.preview-inner {
  position: absolute; inset: 0; padding: 18px; display: flex; flex-direction: column; justify-content: space-between;
  background:
    repeating-linear-gradient(90deg, transparent 0 23px, rgba(237,235,230,.05) 23px 24px),
    repeating-linear-gradient(0deg, transparent 0 23px, rgba(237,235,230,.05) 23px 24px);
}
.preview-inner b { font-weight: 500; font-size: 56px; letter-spacing: -.05em; line-height: 1; }
.preview-inner b em { font-style: normal; color: var(--accent); }
.preview-tel { display: flex; justify-content: space-between; border-top: 1px solid var(--line); padding-top: 10px; }

/* =========================================================
   12. Contact & Footer
   ========================================================= */
.contact { padding: clamp(100px, 16vh, 190px) 0 36px; }
.contact .huge { font-family: var(--f-cn); font-weight: 700; font-size: clamp(48px, 9.2vw, 152px); line-height: 1.02; letter-spacing: -.05em; margin: 28px 0 48px; }
.mail { display: inline-flex; font-size: clamp(22px, 2.8vw, 42px); font-weight: 500; letter-spacing: -.02em; border-bottom: 1px solid var(--line); padding-bottom: 6px; }
.flip { display: inline-block; height: 1.2em; line-height: 1.2; overflow: hidden; }
.flip > span { display: flex; flex-direction: column; transition: transform var(--leave) var(--e-out); }
.flip > span > span:last-child { color: var(--accent); }
.mail:hover .flip > span { transform: translateY(-50%); transition-duration: .5s; }
.foot { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-top: clamp(90px, 14vh, 160px); padding-top: 22px; border-top: 1px solid var(--line); }
.foot-links { display: flex; flex-wrap: wrap; gap: 22px; }
.foot-links a { transition: color var(--leave) var(--e-out); }
.foot-links a:hover { color: var(--accent); transition-duration: var(--t1); }

/* =========================================================
   13. Dock（底部悬浮毛玻璃分类过滤栏）
   ========================================================= */
.dock {
  position: fixed; left: 50%; bottom: 20px; z-index: 70;
  display: flex; align-items: center; gap: 6px; padding: 5px 5px 5px 15px;
  border-radius: 99px; font-size: 13px;
  background: rgba(20, 20, 18, .78); border: 1px solid var(--line);
  backdrop-filter: blur(18px) saturate(140%); -webkit-backdrop-filter: blur(18px) saturate(140%);
  transform: translate3d(-50%, 0, 0);
  transition: transform var(--t3) var(--e-io), opacity var(--t2);
}
.dock.away { transform: translate3d(-50%, 160%, 0); opacity: 0; }
.dock-opts { display: flex; }
.dock-opts button {
  height: 28px; border-radius: 99px; padding: 0; max-width: 0; opacity: 0; overflow: hidden; white-space: nowrap;
  transition: max-width var(--t2) var(--e-out), padding var(--t2) var(--e-out), opacity var(--t2) var(--e-out), background-color var(--t2), color var(--t2);
}
.dock-opts button.on { max-width: 96px; padding: 0 12px; opacity: 1; background: var(--fg); color: var(--bg); }
.dock.open .dock-opts button { max-width: 96px; padding: 0 12px; opacity: 1; }
.dock.open .dock-opts button:not(.on):hover { background: rgba(237, 235, 230, .12); }

/* =========================================================
   14. Responsive / Reduced motion
   ========================================================= */
@media (max-width: 1024px) {
  .blog-grid { grid-template-columns: repeat(2, 1fr); }
}
body.has-player { padding-bottom: 88px; }
@media (max-width: 860px) {
  .nav-mid { display: none; }
  .nav-burger { display: inline-flex; }
  .coffee-steam { display: none; }
  .stats { grid-template-columns: repeat(2, 1fr); }
  .stack-grid { grid-template-columns: 1fr; }
  .stack-side { position: relative; top: 0; }
  .counter { display: none; }
  .row { grid-template-columns: 44px 1fr 32px; }
  .row .tech, .row .yr { display: none; }
  .preview { display: none; }
  .blog-grid.is-list .post-card { grid-template-columns: 1fr auto; }
  .blog-grid.is-list .p-date, .blog-grid.is-list .p-cat { display: none; }
  .about-meta { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
  .blog-grid { grid-template-columns: 1fr; }
  .post-card { aspect-ratio: auto; min-height: 200px; }
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { transition-duration: 0s !important; animation: none !important; }
  .line > span, .up { transform: none !important; opacity: 1 !important; }
  .about-copy .c { opacity: 1; }
}
</style>
<?php $this->header(); ?>
</head>
<body>

<div class="grain" aria-hidden="true"></div>
<div id="scroll-progress" aria-hidden="true"></div>

<!-- Loader -->
<div id="loader" aria-hidden="true">
  <svg viewBox="0 0 320 56">
    <path class="l" style="--i:0" d="M 32 14 A 14 14 0 1 0 32 42" />
    <path class="l" style="--i:1" d="M 46 14 L 58 29 L 70 14 M 58 29 L 58 43" />
    <path class="l" style="--i:2" d="M 84 43 L 84 14 L 106 43 L 106 14" />
    <path class="l" style="--i:3" d="M 124 14 L 124 43" />
    <path class="l" style="--i:4" d="M 162 14 A 14 14 0 1 0 162 42" />
    <path class="l" style="--i:5" d="M 178 14 L 178 43" />
    <path class="l" style="--i:6" d="M 216 17 C 212 12 196 12 195 21 C 194 30 218 27 217 37 C 216 45 198 45 194 39" />
    <path class="l" style="--i:7" d="M 234 43 L 234 14 L 248 32 L 262 14 L 262 43" />
    <line class="s s1" x1="282" y1="36" x2="298" y2="12" />
    <line class="s s2" x1="292" y1="44" x2="308" y2="20" />
  </svg>
</div>

<!-- Nav -->
<header class="nav" id="nav">
  <a class="brand" href="<?php $this->options->siteUrl(); ?>" aria-label="<?php $this->options->title(); ?>"><i></i><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></a>

  <div class="nav-mid">
    <nav class="nav-links">
      <a href="#journal"><?php echo $L['nav_journal']; ?></a>
      <?php if ($totalBeats > 0): ?><a href="#beats"><?php echo $L['nav_beats']; ?></a><?php endif; ?>
      <a href="#about"><?php echo $L['nav_about']; ?></a>
      <?php if ($enableStack): ?><a href="#stack"><?php echo $L['nav_stack']; ?></a><?php endif; ?>
      <?php if ($enableTools): ?><a href="#work"><?php echo $L['nav_work']; ?></a><?php endif; ?>
    </nav>
    <form class="nav-search" method="get" action="<?php $this->options->siteUrl(); ?>" onsubmit="if(!this.s.value.trim()) return false;">
      <input type="text" name="s" placeholder="<?php echo $L['search_ph']; ?>" autocomplete="off">
      <button type="submit" aria-label="Search">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      </button>
    </form>
  </div>

  <div class="nav-logo">
    <a class="lang-switch mono" href="?lang=<?php echo $toggleLang; ?>" title="Switch Language"><?php echo $toggleLabel; ?></a>
    <a class="nav-logo" href="<?php $this->options->siteUrl(); ?>" aria-label="<?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>">
      <span class="coffee-steam mono">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path class="st" d="M8 6c0-1.5 1-2 1-3.5"/>
          <path class="st st2" d="M13 6c0-1.5 1-2 1-3.5"/>
          <path d="M4 9h12v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9z"/>
          <path d="M16 11h2a2.5 2.5 0 0 1 0 5h-2"/>
        </svg>
        <span id="clock">--:--</span> GMT+8
      </span>
      <?php if ($logoUrl !== ''): ?>
        <img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>">
      <?php endif; ?>
    </a>
    <button class="nav-burger" id="mobOpen" type="button" aria-label="Menu">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
</header>

<!-- Mobile Drawer -->
<div class="mob-drawer" id="mobDrawer" aria-hidden="true" inert>
  <div class="mob-drawer-head">
    <span class="brand"><i></i><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></span>
    <button class="nav-burger" id="mobClose" type="button" aria-label="Close" style="display:inline-flex;">✕</button>
  </div>
  <form class="mob-search" method="get" action="<?php $this->options->siteUrl(); ?>" onsubmit="if(!this.s.value.trim()) return false;">
    <input type="text" name="s" placeholder="<?php echo $L['search_ph']; ?>" autocomplete="off">
    <button type="submit" class="mono" style="color:var(--accent);">GO</button>
  </form>
  <nav class="mob-nav">
    <a href="#journal"><?php echo $L['nav_journal']; ?></a>
    <?php if ($totalBeats > 0): ?><a href="#beats"><?php echo $L['nav_beats']; ?></a><?php endif; ?>
    <a href="#about"><?php echo $L['nav_about']; ?></a>
    <?php if ($enableStack): ?><a href="#stack"><?php echo $L['nav_stack']; ?></a><?php endif; ?>
    <?php if ($enableTools): ?><a href="#work"><?php echo $L['nav_work']; ?></a>
    <a href="<?php $this->options->themeUrl('tools.html'); ?>#serial"><?php echo $L['foot_serial']; ?></a><?php endif; ?>
  </nav>
  <div class="mob-cats">
    <?php foreach ($navCategories as $cat): ?>
      <a href="<?php echo htmlspecialchars($cat['permalink'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></a>
    <?php endforeach; ?>
    <a href="?lang=<?php echo $toggleLang; ?>" style="border-color:var(--accent);color:var(--fg);"><?php echo $toggleLabel; ?></a>
  </div>
</div>

<main id="top">

  <?php if (!$isPaged): ?>
  <!-- Hero -->
  <section class="hero wrap" id="hero">
    <div class="hero-inner" id="heroInner">
      <div class="hero-kicker mono muted up" style="--d:.1s">
        <span><?php echo $L['hero_kicker']; ?></span>
        <span>Firmware → Cloud → Coffee</span>
      </div>
      <h1>
        <span class="line"><span style="--d:.05s"><?php echo $L['hero_h1_1']; ?></span></span>
        <span class="line"><span style="--d:.13s"><?php echo $L['hero_h1_2']; ?><i class="led-big"></i></span></span>
      </h1>
      <div class="hero-bottom up" style="--d:.42s">
        <p class="hero-sub">
          <span class="serif">I make things talk to the internet</span>
          <span class="muted"><?php echo $L['hero_sub']; ?></span>
        </p>
        <div class="hero-cta">
          <a class="pill" href="#journal"><?php echo $L['hero_btn_1']; ?></a>
          <?php if ($totalBeats > 0): ?><a class="pill ghost" href="#beats"><?php echo $L['hero_btn_2']; ?></a><?php endif; ?>
          <?php if ($enableTools): ?><a class="pill ghost" href="#work"><?php echo $L['hero_btn_3']; ?></a><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="signal up" style="--d:.56s">
      <div class="signal-head mono muted"><span>UART · 115200 8N1 · TX</span><span id="decoded">—</span></div>
      <canvas id="wave" data-msg="<?php echo htmlspecialchars($uartText, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></canvas>
      <div class="stats">
        <div class="stat"><b><?php echo max(1, $totalPosts); ?></b><span class="mono muted"><?php echo $L['stat_1']; ?></span></div>
        <div class="stat"><b><?php echo $totalBeats > 0 ? $totalBeats : 5; ?></b><span class="mono muted"><?php echo $totalBeats > 0 ? $L['stat_2'] : 'IoT Stack'; ?></span></div>
        <div class="stat"><b>4</b><span class="mono muted"><?php echo $L['stat_3']; ?></span></div>
        <div class="stat"><b id="ping" data-probe="<?php $this->options->themeUrl('assets/favicon.svg'); ?>">—</b><span class="mono muted"><?php echo $L['stat_4']; ?></span></div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Journal（工程笔记：自动排除伴奏，保持纯粹） -->
  <section class="journal wrap" id="journal"<?php if ($isPaged) echo ' style="padding-top:128px"'; ?>>
    <div class="sec-head mono muted">
      <span><?php echo $L['sec_journal']; ?></span>
      <span><?php echo $isPaged ? $L['page_label'] : sprintf($L['total_label'], $totalPosts); ?></span>
    </div>
    <div class="journal-top">
      <h2 class="big"><span class="line"><span><?php echo $L['journal_h1']; ?></span></span><span class="line"><span style="--d:.08s"><?php echo $L['journal_h2']; ?></span></span></h2>
      <div class="view-toggle" role="group" aria-label="View">
        <button class="on" data-view="grid" type="button"><?php echo $L['view_grid']; ?></button>
        <button data-view="list" type="button"><?php echo $L['view_list']; ?></button>
      </div>
    </div>

    <?php
      $initialLimit = 12;
      $hasMorePosts = ($totalPosts > $initialLimit);
    ?>
    <?php if (!empty($noteItems)): ?>
      <div class="blog-grid" id="blogGrid" data-limit="<?php echo $initialLimit; ?>">
        <?php foreach ($noteItems as $idx => $post):
          $delay = ($idx % 4) * 55;
          $hiddenByLimit = ($idx >= $initialLimit);
        ?>
          <a class="post-card up<?php if ($hiddenByLimit) echo ' is-more'; ?>"<?php if ($hiddenByLimit) echo ' hidden'; ?> href="<?php echo htmlspecialchars($post['permalink'], ENT_QUOTES, 'UTF-8'); ?>" data-cat="<?php echo htmlspecialchars($post['cat'], ENT_QUOTES, 'UTF-8'); ?>" style="--d:<?php echo $delay; ?>ms">
            <div class="p-top">
              <span class="p-date mono"><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
              <h3><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="p-desc"><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="p-foot">
              <span class="p-cat mono"><?php echo htmlspecialchars($post['cat'], ENT_QUOTES, 'UTF-8'); ?></span>
              <span class="p-go mono">READ →</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if ($hasMorePosts): ?>
      <div class="pager up">
        <button class="pill ghost" id="loadMorePosts" type="button"><?php echo $L['load_more']; ?></button>
      </div>
      <?php endif; ?>
    <?php else: ?>
      <div style="padding:80px 0;text-align:center;" class="mono muted">404 / NO SIGNALS FOUND</div>
    <?php endif; ?>
  </section>

  <?php if (!$isPaged && !empty($beatItems)): ?>
  <!-- Beats（音乐伴奏试听区：自动读取 Typecho music 分类音频） -->
  <section class="beats wrap" id="beats">
    <div class="sec-head mono muted">
      <span><?php echo $L['sec_beats']; ?></span>
      <span><?php echo $totalBeats . ' ' . ($totalBeats === 1 ? 'TRACK' : 'TRACKS'); ?> · EMO / LO-FI</span>
    </div>
    <div class="beats-top">
      <h2 class="big"><span class="line"><span><?php echo $L['beats_h1']; ?></span></span><span class="line"><span style="--d:.08s"><?php echo $L['beats_h2']; ?></span></span></h2>
      <div class="beats-actions">
        <?php if ($licensePost): ?>
          <a class="pill ghost" href="<?php echo htmlspecialchars($licensePost['permalink'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $L['beats_license']; ?></a>
        <?php endif; ?>
        <?php if ($musicCatUrl): ?>
          <a class="pill" href="<?php echo htmlspecialchars($musicCatUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $L['beats_all']; ?></a>
        <?php endif; ?>
      </div>
    </div>

    <div class="beat-list" id="beatList">
      <?php foreach ($beatItems as $bi => $beat): ?>
        <div class="beat-row up" data-beat-idx="<?php echo $bi; ?>" data-src="<?php echo htmlspecialchars($beat['audio'], ENT_QUOTES, 'UTF-8'); ?>" data-title="<?php echo htmlspecialchars($beat['title'], ENT_QUOTES, 'UTF-8'); ?>" style="--d:<?php echo ($bi % 6) * 45; ?>ms">
          <button class="beat-play" type="button" aria-label="Play">
            <svg class="ic-play" width="12" height="12" viewBox="0 0 20 20" fill="currentColor"><path d="M6.3 2.84A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.27l9.34-5.89a1.5 1.5 0 000-2.54L6.3 2.84z"/></svg>
            <svg class="ic-pause" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" style="display:none"><path d="M5 4h3.5v12H5V4zm6.5 0H15v12h-3.5V4z"/></svg>
          </button>
          <span class="beat-idx mono muted"><?php echo str_pad((string)($bi + 1), 2, '0', STR_PAD_LEFT); ?></span>
          <div class="beat-title">
            <span><?php echo htmlspecialchars($beat['title'], ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="beat-eq" aria-hidden="true"><i></i><i></i><i></i></span>
          </div>
          <div class="beat-desc"><?php echo htmlspecialchars($beat['excerpt'], ENT_QUOTES, 'UTF-8'); ?></div>
          <span class="beat-time mono muted">--:--</span>
          <a class="beat-link mono" href="<?php echo htmlspecialchars($beat['permalink'], ENT_QUOTES, 'UTF-8'); ?>" onclick="event.stopPropagation()"><?php echo $isEn ? 'INFO →' : '详情 →'; ?></a>
          <div class="beat-seek"><span></span></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="license-bar up">
      <span class="muted"><?php echo htmlspecialchars($L['beats_note'], ENT_QUOTES, 'UTF-8'); ?></span>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <?php if ($contactWechat !== ''): ?>
          <button class="pill ghost" id="copyWxBtn" type="button" data-wx="<?php echo htmlspecialchars($contactWechat, ENT_QUOTES, 'UTF-8'); ?>" data-copied="<?php echo htmlspecialchars($L['beats_copied'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($L['beats_copy_wx'], ENT_QUOTES, 'UTF-8'); ?></button>
        <?php endif; ?>
        <?php if ($contactEmail !== ''): ?>
          <a class="pill" href="mailto:<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if (!$isPaged): ?>
  <!-- About -->
  <section class="about wrap" id="about">
    <div class="sec-head mono muted"><span><?php echo $L['sec_about']; ?></span><span><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></span></div>
    <div class="about-copy">
      <p id="statement" data-hl="<?php echo htmlspecialchars($L['about_hl'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $L['about_stmt']; ?></p>
      <?php if (!$isEn && $siteDesc !== ''): ?>
        <p class="muted" style="font-size:15px;margin-top:20px;font-weight:400;max-width:46em;"><?php echo htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
      <div class="about-meta up">
        <div><b><?php echo $L['m1_t']; ?></b><span class="muted">ESP32 / STM32 / nRF52 / FreeRTOS / Rust</span></div>
        <div><b><?php echo $L['m2_t']; ?></b><span class="muted">MQTT / BLE / LoRaWAN / Go / EMQX</span></div>
        <div><b><?php echo $L['m3_t']; ?></b><span class="muted"><?php echo $L['m3_v']; ?></span></div>
      </div>
    </div>
  </section>

  <?php if ($enableStack): ?>
  <!-- Marquee -->
  <div class="marquee" aria-hidden="true">
    <div class="marquee-track" id="marquee">
      <span>MQTT</span><span>BLE 5.3</span><span><em>/</em>LoRaWAN</span><span class="serif">Lo-Fi Beats</span><span>Modbus</span><span class="serif">Pour-Over</span><span><em>/</em>Matter</span><span>CoAP</span><span>Zigbee</span><span><em>/</em>OTA</span><span>WebSocket</span><span>Thread</span>
    </div>
  </div>

  <!-- Stack -->
  <section class="stack wrap" id="stack">
    <div class="stack-grid">
      <div class="stack-side">
        <div class="mono muted"><?php echo $L['sec_stack']; ?></div>
        <h2 class="big up">
          <span class="line"><span><?php echo $L['stack_h1']; ?></span></span>
          <span class="line"><span style="--d:.08s"><?php echo $L['stack_h2']; ?></span></span>
        </h2>
        <div class="counter">
          <div class="roll"><div class="roll-col" id="roll"><span>01</span><span>02</span><span>03</span><span>04</span><span>05</span></div></div>
          <span class="mono muted">/ 05 — <span id="layerName"><?php echo $L['layers'][0][0]; ?></span></span>
        </div>
      </div>

      <div class="stack-list" id="stackList">
        <div class="rail"><div class="rail-fill" id="railFill"></div></div>
        <div class="packet" id="packet"></div>

        <div class="layer" data-name="<?php echo $L['layers'][0][0]; ?>">
          <h3><?php echo $L['layers'][0][0]; ?> <span class="serif"><?php echo $L['layers'][0][1]; ?></span></h3>
          <p><?php echo $L['layers'][0][2]; ?></p>
          <div class="tags"><span class="tag">ESP32</span><span class="tag">STM32</span><span class="tag">nRF52</span><span class="tag">RP2040</span><span class="tag">PCB Review</span></div>
        </div>
        <div class="layer" data-name="<?php echo $L['layers'][1][0]; ?>">
          <h3><?php echo $L['layers'][1][0]; ?> <span class="serif"><?php echo $L['layers'][1][1]; ?></span></h3>
          <p><?php echo $L['layers'][1][2]; ?></p>
          <div class="tags"><span class="tag">C / C++</span><span class="tag">Rust</span><span class="tag">FreeRTOS</span><span class="tag">Zephyr</span><span class="tag">OTA</span></div>
        </div>
        <div class="layer" data-name="<?php echo $L['layers'][2][0]; ?>">
          <h3><?php echo $L['layers'][2][0]; ?> <span class="serif"><?php echo $L['layers'][2][1]; ?></span></h3>
          <p><?php echo $L['layers'][2][2]; ?></p>
          <div class="tags"><span class="tag">MQTT</span><span class="tag">BLE</span><span class="tag">LoRaWAN</span><span class="tag">Modbus</span><span class="tag">Matter</span></div>
        </div>
        <div class="layer" data-name="<?php echo $L['layers'][3][0]; ?>">
          <h3><?php echo $L['layers'][3][0]; ?> <span class="serif"><?php echo $L['layers'][3][1]; ?></span></h3>
          <p><?php echo $L['layers'][3][2]; ?></p>
          <div class="tags"><span class="tag">Go</span><span class="tag">Node.js</span><span class="tag">EMQX</span><span class="tag">TimescaleDB</span><span class="tag">Docker</span></div>
        </div>
        <div class="layer" data-name="<?php echo $L['layers'][4][0]; ?>">
          <h3><?php echo $L['layers'][4][0]; ?> <span class="serif"><?php echo $L['layers'][4][1]; ?></span></h3>
          <p><?php echo $L['layers'][4][2]; ?></p>
          <div class="tags"><span class="tag">React</span><span class="tag">Vue</span><span class="tag">Flutter</span><span class="tag">WebSerial</span><span class="tag">Data Viz</span></div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($enableTools): ?>
  <!-- Work & Tools -->
  <section class="work wrap" id="work">
    <div class="sec-head mono muted"><span><?php echo $L['sec_work']; ?></span><span>Lab · 04 Tools</span></div>
    <h2 class="big"><span class="line"><span><?php echo $L['work_h1']; ?></span></span><span class="line"><span style="--d:.08s"><?php echo $L['work_h2']; ?></span></span></h2>
    <div class="rows" id="rows">
      <a class="row up" href="<?php $this->options->themeUrl('tools.html'); ?>#serial" data-code="01" data-kind="Web Tool" data-stat="115200 8N1" data-yr="ONLINE">
        <span class="mono muted">01</span><h4><?php echo $L['tools'][0][0]; ?></h4><span class="tech mono muted"><?php echo $L['tools'][0][1]; ?></span><span class="yr mono muted">ONLINE</span><span class="arr">→</span>
      </a>
      <a class="row up" href="<?php $this->options->themeUrl('tools.html'); ?>#convert" data-code="02" data-kind="Local Converter" data-stat="ZERO UPLOAD" data-yr="ONLINE">
        <span class="mono muted">02</span><h4><?php echo $L['tools'][1][0]; ?></h4><span class="tech mono muted"><?php echo $L['tools'][1][1]; ?></span><span class="yr mono muted">ONLINE</span><span class="arr">→</span>
      </a>
      <a class="row up" href="<?php $this->options->themeUrl('tools.html'); ?>#protocol" data-code="03" data-kind="IoT Debugger" data-stat="MODBUS · CRC" data-yr="ONLINE">
        <span class="mono muted">03</span><h4><?php echo $L['tools'][2][0]; ?></h4><span class="tech mono muted"><?php echo $L['tools'][2][1]; ?></span><span class="yr mono muted">ONLINE</span><span class="arr">→</span>
      </a>
      <a class="row up" href="<?php $this->options->themeUrl('tools.html'); ?>#qrcode" data-code="04" data-kind="Provisioning" data-stat="SVG · WIFI" data-yr="ONLINE">
        <span class="mono muted">04</span><h4><?php echo $L['tools'][3][0]; ?></h4><span class="tech mono muted"><?php echo $L['tools'][3][1]; ?></span><span class="yr mono muted">ONLINE</span><span class="arr">→</span>
      </a>
    </div>
  </section>
  <?php endif; ?>
  <?php endif; ?>

  <!-- Contact -->
  <section class="contact wrap" id="contact">
    <div class="sec-head mono muted"><span><?php echo $L['sec_contact']; ?></span><span>Contact</span></div>
    <h2 class="huge"><span class="line"><span><?php echo $L['contact_h1']; ?></span></span><span class="line"><span style="--d:.08s"><?php echo $L['contact_h2']; ?></span></span></h2>
    <p class="muted up" style="margin:-24px 0 36px;font-size:16px;"><?php echo htmlspecialchars($L['contact_sub'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php if ($contactEmail !== ''): ?>
      <a class="mail" href="mailto:<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>"><span class="flip"><span><span><?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?></span><span><?php echo $isEn ? 'SEND EMAIL →' : '发送邮件 →'; ?></span></span></span></a>
    <?php endif; ?>
    <footer class="foot mono muted">
      <span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?></span>
      <div class="foot-links">
        <?php if ($enableTools): ?><a href="<?php $this->options->themeUrl('tools.html'); ?>#serial"><?php echo $L['foot_serial']; ?></a><?php endif; ?>
        <?php foreach ($footerLinks as $fl): ?>
          <a href="<?php echo htmlspecialchars($fl['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($fl['label'], ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
        <?php if ($icpNumber !== ''): ?><a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener"><?php echo htmlspecialchars($icpNumber, ENT_QUOTES, 'UTF-8'); ?></a><?php endif; ?>
      </div>
      <span>
        <svg class="bean-dot" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <ellipse cx="12" cy="12" rx="7" ry="9.5" transform="rotate(-24 12 12)"/>
          <path d="M8.5 5.5c2.5 3.5 4.5 9.5 7 13"/>
        </svg>Powered by Typecho · CYNICISM
      </span>
    </footer>
  </section>
</main>

<!-- 底部悬浮毛玻璃分类过滤 Dock -->
<?php if (!empty($navCategories)): ?>
<div class="dock" id="dock">
  <span class="muted"><?php echo $L['dock_label']; ?></span>
  <div class="dock-opts">
    <button data-f="all" class="on" type="button"><?php echo $L['dock_all']; ?></button>
    <?php foreach ($navCategories as $cat): ?>
      <button data-f="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>" data-url="<?php echo htmlspecialchars($cat['permalink'], ENT_QUOTES, 'UTF-8'); ?>" type="button"><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></button>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- 跟随光标的项目遥测预览 -->
<div class="preview" id="preview" aria-hidden="true">
  <div class="preview-inner">
    <span class="mono muted" id="pvKind">—</span>
    <b>P<em>/</em><span id="pvCode">01</span></b>
    <div class="preview-tel mono muted"><span id="pvStatA">—</span><span id="pvStatB">—</span></div>
  </div>
</div>

<!-- 吸底迷你伴奏播放器 -->
<div class="mini-player" id="miniPlayer" aria-label="Audio Player" aria-hidden="true" inert>
  <button class="beat-play" id="mpToggle" type="button" aria-label="Play/Pause" style="background:var(--accent);border-color:var(--accent);color:var(--ink);">
    <svg id="mpIcPlay" width="12" height="12" viewBox="0 0 20 20" fill="currentColor"><path d="M6.3 2.84A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.27l9.34-5.89a1.5 1.5 0 000-2.54L6.3 2.84z"/></svg>
    <svg id="mpIcPause" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" style="display:none"><path d="M5 4h3.5v12H5V4zm6.5 0H15v12h-3.5V4z"/></svg>
  </button>
  <div style="min-width:0;max-width:190px;">
    <div id="mpTitle" style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">—</div>
    <div id="mpTime" class="mono muted">00:00 / 00:00</div>
  </div>
  <div class="mini-bar" id="mpBar"><div class="mini-track"><div class="mini-fill" id="mpFill"></div></div></div>
  <button class="mono muted" id="mpClose" type="button" aria-label="Close" style="padding:4px 6px;">✕</button>
</div>
<div class="mini-toast" id="miniToast"></div>

<script src="<?php $this->options->themeUrl('assets/vendor/lenis.min.js'); ?>"></script>
<script>
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const FINE = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
  let vh = innerHeight;

  /* ---------- Reveal ---------- */
  const io = new IntersectionObserver((es) => es.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
  }), { threshold: .12, rootMargin: '0px 0px -5% 0px' });
  const startReveals = () => {
    $$('.hero .up, .hero h1').forEach(el => el.classList.add('in'));
    $$('.up, .big, .huge').forEach(el => { if (!el.closest('.hero')) io.observe(el); });
  };

  /* ---------- Loader（≈1.1s，仅首访） ---------- */
  const loader = $('#loader');
  const seen = (() => { try { return sessionStorage.getItem('cynicism_intro_seen') === '1'; } catch (_) { return false; } })();
  if (RM || seen) {
    loader.classList.add('gone'); startReveals();
  } else {
    try { sessionStorage.setItem('cynicism_intro_seen', '1'); } catch (_) {}
    requestAnimationFrame(() => requestAnimationFrame(() => loader.classList.add('run')));
    setTimeout(() => { loader.classList.add('out'); setTimeout(startReveals, 180); }, 820);
    setTimeout(() => loader.classList.add('gone'), 1600);
  }

  /* ---------- Smooth scroll ---------- */
  let lenis = null;
  if (!RM && window.Lenis) lenis = new Lenis({ lerp: .088, smoothWheel: true });
  const scrollToEl = (el) => lenis ? lenis.scrollTo(el, { duration: 1.35, easing: (x) => 1 - Math.pow(1 - x, 4) }) : el.scrollIntoView({ behavior: 'smooth' });
  $$('a[href^="#"]').forEach(a => a.addEventListener('click', (e) => {
    const id = a.getAttribute('href'); if (id.length < 2) return;
    const t = $(id); if (!t) return;
    e.preventDefault(); scrollToEl(t);
  }));

  /* ---------- 视图切换 & 展开更多 ---------- */
  const blogGrid = $('#blogGrid');
  if (blogGrid) {
    $$('.view-toggle button').forEach(b => b.addEventListener('click', () => {
      $$('.view-toggle button').forEach(x => x.classList.toggle('on', x === b));
      const apply = () => blogGrid.classList.toggle('is-list', b.dataset.view === 'list');
      document.startViewTransition && !RM ? document.startViewTransition(apply) : apply();
    }));
    const loadMoreBtn = $('#loadMorePosts');
    if (loadMoreBtn) {
      loadMoreBtn.addEventListener('click', () => {
        const hiddenCards = $$('.post-card.is-more[hidden]', blogGrid);
        hiddenCards.slice(0, 8).forEach(c => { c.hidden = false; c.classList.add('in'); });
        if ($$('.post-card.is-more[hidden]', blogGrid).length === 0) loadMoreBtn.parentElement.remove();
      });
    }
  }

  /* ---------- Dock 分类过滤（当前页 FLIP 筛选，若本页无匹配则跳转分类归档） ---------- */
  const dock = $('#dock');
  if (dock && blogGrid) {
    if (FINE) {
      dock.addEventListener('mouseenter', () => dock.classList.add('open'));
      dock.addEventListener('mouseleave', () => dock.classList.remove('open'));
    }
    const filterBlog = (cat, url) => {
      const items = $$('.post-card', blogGrid);
      const matched = items.filter(i => cat === 'all' || i.dataset.cat === cat);
      if (cat !== 'all' && matched.length === 0 && url) { location.href = url; return; }
      const first = new Map(items.map(i => [i, i.hidden ? null : i.getBoundingClientRect()]));
      items.forEach(i => i.hidden = !(cat === 'all' || i.dataset.cat === cat));
      items.forEach(i => {
        if (i.hidden || RM) return;
        const a = first.get(i), b = i.getBoundingClientRect();
        if (!a) i.animate([{ opacity: 0, transform: 'scale(.95)' }, { opacity: 1, transform: 'none' }], { duration: 520, easing: 'cubic-bezier(.22,1,.36,1)' });
        else if (a.left !== b.left || a.top !== b.top) i.animate([{ transform: `translate(${a.left - b.left}px, ${a.top - b.top}px)` }, { transform: 'none' }], { duration: 640, easing: 'cubic-bezier(.22,1,.36,1)' });
      });
    };
    $$('.dock-opts button', dock).forEach(b => b.addEventListener('click', () => {
      if (!dock.classList.contains('open')) { dock.classList.add('open'); return; }
      $$('.dock-opts button', dock).forEach(x => x.classList.toggle('on', x === b));
      dock.classList.remove('open');
      const sec = $('#journal');
      if (sec.getBoundingClientRect().top > vh * .35 || sec.getBoundingClientRect().bottom < 0) scrollToEl(sec);
      filterBlog(b.dataset.f, b.dataset.url);
    }));
  }

  /* ---------- Mobile Drawer ---------- */
  const mobDrawer = $('#mobDrawer'), mobOpen = $('#mobOpen'), mobClose = $('#mobClose');
  const setMob = (open) => {
    if (!mobDrawer) return;
    mobDrawer.classList.toggle('open', open);
    mobDrawer.setAttribute('aria-hidden', String(!open));
    mobDrawer.inert = !open;
    document.body.style.overflow = open ? 'hidden' : '';
    if (lenis) open ? lenis.stop() : lenis.start();
    if (open) mobClose && mobClose.focus();
    else mobOpen && mobOpen.focus();
  };
  mobOpen && mobOpen.addEventListener('click', () => setMob(true));
  mobClose && mobClose.addEventListener('click', () => setMob(false));
  mobDrawer && $$('a', mobDrawer).forEach(a => a.addEventListener('click', () => setMob(false)));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && mobDrawer && mobDrawer.classList.contains('open')) setMob(false); });

  /* ---------- Beats 全局音频试听控制器 ---------- */
  const beatRows = $$('#beatList .beat-row');
  const mp = $('#miniPlayer'), mpToggle = $('#mpToggle'), mpTitle = $('#mpTitle'), mpTime = $('#mpTime'), mpFill = $('#mpFill'), mpBar = $('#mpBar');
  const audio = new Audio(); audio.preload = 'none';
  let curBeatIdx = -1;
  const fmtT = (s) => { if (!isFinite(s) || s < 0) return '--:--'; const m = Math.floor(s / 60), sec = Math.floor(s % 60); return `${String(m).padStart(2,'0')}:${String(sec).padStart(2,'0')}`; };
  const setMpOpen = (open) => {
    if (!mp) return;
    mp.classList.toggle('show', open);
    mp.setAttribute('aria-hidden', String(!open));
    mp.inert = !open;
    document.body.classList.toggle('has-player', open);
  };
  const syncBeatUI = () => {
    const playing = !audio.paused && curBeatIdx >= 0;
    beatRows.forEach((r, i) => {
      const active = (i === curBeatIdx && playing);
      r.classList.toggle('is-playing', active);
      r.querySelector('.ic-play').style.display = active ? 'none' : '';
      r.querySelector('.ic-pause').style.display = active ? '' : 'none';
    });
    if (mp) {
      $('#mpIcPlay').style.display = playing ? 'none' : '';
      $('#mpIcPause').style.display = playing ? '' : 'none';
    }
  };
  const playBeat = (idx) => {
    const row = beatRows[idx]; if (!row) return;
    if (curBeatIdx === idx) { audio.paused ? audio.play().catch(()=>{}) : audio.pause(); syncBeatUI(); return; }
    curBeatIdx = idx;
    audio.src = row.dataset.src;
    audio.play().catch(()=>{});
    if (mp) { mpTitle.textContent = row.dataset.title; setMpOpen(true); }
    syncBeatUI();
  };
  beatRows.forEach((r, i) => {
    r.addEventListener('click', (e) => {
      const seek = e.target.closest('.beat-seek');
      if (seek && curBeatIdx === i && audio.duration) {
        const rect = seek.getBoundingClientRect();
        audio.currentTime = clamp((e.clientX - rect.left) / rect.width) * audio.duration;
        return;
      }
      playBeat(i);
    });
  });
  if (mpToggle) mpToggle.addEventListener('click', () => { if (curBeatIdx >= 0) { audio.paused ? audio.play().catch(()=>{}) : audio.pause(); syncBeatUI(); } });
  if (mpBar) mpBar.addEventListener('click', (e) => { if (!audio.duration) return; const rect = mpBar.getBoundingClientRect(); audio.currentTime = clamp((e.clientX - rect.left) / rect.width) * audio.duration; });
  if ($('#mpClose')) $('#mpClose').addEventListener('click', () => { audio.pause(); curBeatIdx = -1; setMpOpen(false); syncBeatUI(); });
  audio.addEventListener('loadedmetadata', () => {
    if (curBeatIdx < 0 || !isFinite(audio.duration)) return;
    const row = beatRows[curBeatIdx];
    if (row) row.querySelector('.beat-time').textContent = fmtT(audio.duration);
    if (mpTime) mpTime.textContent = `${fmtT(audio.currentTime)} / ${fmtT(audio.duration)}`;
  });
  audio.addEventListener('timeupdate', () => {
    if (curBeatIdx < 0 || !audio.duration) return;
    const pct = (audio.currentTime / audio.duration) * 100;
    const row = beatRows[curBeatIdx];
    if (row) {
      row.querySelector('.beat-seek span').style.width = pct + '%';
      row.querySelector('.beat-time').textContent = fmtT(audio.currentTime);
    }
    if (mpFill) mpFill.style.width = pct + '%';
    if (mpTime) mpTime.textContent = `${fmtT(audio.currentTime)} / ${fmtT(audio.duration)}`;
  });
  audio.addEventListener('ended', () => { if (curBeatIdx + 1 < beatRows.length) playBeat(curBeatIdx + 1); else syncBeatUI(); });

  const wxBtn = $('#copyWxBtn'), mToast = $('#miniToast');
  if (wxBtn && mToast) {
    let tt = null;
    wxBtn.addEventListener('click', () => {
      const wx = wxBtn.dataset.wx || '';
      if (wx) navigator.clipboard?.writeText(wx);
      mToast.textContent = wxBtn.dataset.copied || wx;
      mToast.classList.add('show');
      clearTimeout(tt); tt = setTimeout(() => mToast.classList.remove('show'), 2000);
    });
  }

  /* ---------- Statement 逐字 ---------- */
  const st = $('#statement');
  let chars = [], litN = -1;
  if (st) {
    const hl = st.dataset.hl || '', text = st.textContent, hlStart = hl ? text.indexOf(hl) : -1;
    st.innerHTML = [...text].map((ch, i) => `<span class="c${hlStart >= 0 && i >= hlStart && i < hlStart + hl.length ? ' hl' : ''}">${ch}</span>`).join('');
    chars = $$('.c', st);
  }

  /* ---------- Stack ---------- */
  const stackList = $('#stackList'), packet = $('#packet'), railFill = $('#railFill'), roll = $('#roll'), layerName = $('#layerName');
  const layers = stackList ? $$('.layer', stackList) : [];
  let activeIdx = -1;

  /* ---------- Work 跟随预览 ---------- */
  const preview = $('#preview'), rowsEl = $('#rows');
  const pv = { x: 0, y: 0, tx: 0, ty: 0 };
  if (FINE && rowsEl && preview) {
    $$('.row', rowsEl).forEach(r => r.addEventListener('mouseenter', () => {
      $('#pvCode').textContent = r.dataset.code || '01';
      $('#pvKind').textContent = r.dataset.kind || 'Project';
      $('#pvStatA').textContent = r.dataset.stat || '';
      $('#pvStatB').textContent = r.dataset.yr || '';
      preview.classList.add('show');
    }));
    rowsEl.addEventListener('mouseleave', () => preview.classList.remove('show'));
    addEventListener('mousemove', (e) => { pv.tx = e.clientX + 28; pv.ty = e.clientY - 100; }, { passive: true });
  }

  /* ---------- UART 波形 ---------- */
  const cv = $('#wave'), ctx = cv ? cv.getContext('2d') : null, decoded = $('#decoded');
  const MSG = (cv && cv.dataset.msg) ? cv.dataset.msg : 'SIGNAL ORANGE · TYPECHO · IOT · ';
  const bits = [], labels = [];
  for (const ch of MSG) {
    bits.push(1, 1); labels.push({ i: bits.length + 1, ch }); bits.push(0);
    const c = ch.charCodeAt(0) & 0x7F;
    for (let b = 0; b < 8; b++) bits.push((c >> b) & 1);
    bits.push(1);
  }
  const BW = 11, LEN = bits.length * BW; let off = 0, dpr = 1, cw = 0, ch = 0;
  const sizeCanvas = () => { if (!cv) return; dpr = Math.min(2, devicePixelRatio || 1); cw = cv.clientWidth; ch = cv.clientHeight; cv.width = cw * dpr; cv.height = ch * dpr; };
  const drawWave = () => {
    if (!ctx || !cw) return;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0); ctx.clearRect(0, 0, cw, ch);
    const hi = 10, lo = ch - 28;
    ctx.beginPath(); let first = true;
    for (let base = -off; base < cw; base += LEN) {
      for (let i = 0; i < bits.length; i++) {
        const x = base + i * BW; if (x > cw) break; if (x + BW < 0) continue;
        const y = bits[i] ? hi : lo;
        if (first) { ctx.moveTo(x, y); first = false; } else ctx.lineTo(x, y);
        ctx.lineTo(x + BW, y);
      }
    }
    ctx.strokeStyle = '#FF4F1F'; ctx.lineWidth = 1.5; ctx.lineJoin = 'miter'; ctx.stroke();
    ctx.font = '500 10.5px "Geist Mono", monospace'; ctx.textAlign = 'center'; ctx.fillStyle = '#85827B';
    let centerCh = '';
    for (let base = -off; base < cw; base += LEN) {
      for (const l of labels) {
        const x = base + (l.i + 4) * BW; if (x < -20 || x > cw + 20) continue;
        if (l.ch !== ' ' && l.ch !== '·') ctx.fillText(`${l.ch} 0x${l.ch.charCodeAt(0).toString(16).toUpperCase()}`, x, ch - 7);
        if (Math.abs(x - cw / 2) < BW * 7) centerCh = l.ch;
      }
    }
    if (decoded && centerCh && decoded.dataset.c !== centerCh) { decoded.dataset.c = centerCh; decoded.textContent = `RX ← "${centerCh === ' ' ? '␠' : centerCh}"`; }
  };

  /* ---------- Clock / Real RTT Probe ---------- */
  const clock = $('#clock'), ping = $('#ping');
  const tickClock = () => { if (clock) clock.textContent = new Intl.DateTimeFormat('zh-CN', { hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Shanghai' }).format(new Date()); };
  tickClock(); setInterval(tickClock, 15000);
  if (ping) {
    const probeUrl = ping.dataset.probe || location.origin + '/';
    const measurePing = async () => {
      if (document.hidden) return;
      const t0 = performance.now();
      try {
        await fetch(probeUrl + (probeUrl.includes('?') ? '&' : '?') + '_p=' + Date.now(), { method: 'HEAD', cache: 'no-store' });
        const ms = Math.max(1, Math.round(performance.now() - t0));
        ping.textContent = `${ms}ms`;
      } catch (_) {
        ping.textContent = 'OFFLINE';
      }
    };
    measurePing();
    setInterval(measurePing, 30000);
  }

  /* ---------- Marquee ---------- */
  const mq = $('#marquee'), mqWrap = mq ? mq.parentElement : null;
  let mqX = 0, mqHalf = 0, mqVisible = false;
  if (mq) mq.innerHTML += mq.innerHTML;
  if (mqWrap && 'IntersectionObserver' in window) {
    new IntersectionObserver((es) => { mqVisible = es[0].isIntersecting; }, { rootMargin: '100px 0px' }).observe(mqWrap);
  } else {
    mqVisible = true;
  }

  /* ---------- Layout cache ---------- */
  let forceScrollSync = true;
  const measure = () => { vh = innerHeight; sizeCanvas(); if (mq) mqHalf = mq.scrollWidth / 2; forceScrollSync = true; if (RM) drawWave(); };
  measure(); addEventListener('resize', measure);
  document.fonts && document.fonts.ready.then(measure);

  /* ---------- 单一 rAF 循环（读写分离 · 闲时降载 · 尊重 reduced-motion） ---------- */
  const nav = $('#nav'), heroInner = $('#heroInner'), contact = $('#contact'), prog = $('#scroll-progress');
  let lastY = scrollY, vel = 0, lastT = performance.now(), navAnchor = scrollY, rafId = 0;

  const updateScroll = (y) => {
    // 1. 集中读取 DOM 几何，避免写后读触发强制同步布局
    const maxScroll = Math.max(1, document.documentElement.scrollHeight - vh);
    const contactTop = (dock && contact) ? contact.getBoundingClientRect().top : Infinity;
    const sr = st ? st.getBoundingClientRect() : null;
    const lr = (stackList && packet && railFill && roll && layerName) ? stackList.getBoundingClientRect() : null;
    const layerTops = (lr && lr.top < vh && lr.bottom > 0) ? layers.map(l => l.getBoundingClientRect().top) : null;

    // 2. 集中写入样式与类名
    if (prog) prog.style.width = `${clamp(y / maxScroll) * 100}%`;

    if (y < 80) { nav.classList.remove('hide'); navAnchor = y; }
    else if (y > lastY && y - navAnchor > 60) nav.classList.add('hide');
    else if (y < lastY && navAnchor - y > 30) nav.classList.remove('hide');
    if ((y > lastY && y < navAnchor) || (y < lastY && y > navAnchor)) navAnchor = y;

    if (dock && contact) {
      const mpOpen = mp && mp.classList.contains('show');
      dock.classList.toggle('away', mpOpen || (heroInner ? y < vh * .45 : false) || contactTop < vh * .85);
    }

    if (heroInner && y < vh * 1.1 && !RM) {
      heroInner.style.transform = `translate3d(0, ${y * .22}px, 0)`;
      heroInner.style.opacity = 1 - clamp(y / (vh * .78));
    }

    if (sr && sr.top < vh && sr.bottom > 0) {
      const p = clamp((vh * .82 - sr.top) / (sr.height + vh * .3));
      const n = RM ? chars.length : Math.round(p * chars.length);
      if (n !== litN) {
        const [a, b] = n > litN ? [Math.max(0, litN), n] : [n, litN];
        for (let i = a; i < b; i++) chars[i] && chars[i].classList.toggle('on', i < n);
        litN = n;
      }
    }

    if (layerTops && lr) {
      const p = clamp((vh * .5 - lr.top) / lr.height);
      packet.style.transform = `translate3d(0, ${p * (lr.height - 9)}px, 0)`;
      railFill.style.transform = `scaleY(${p})`;
      let idx = 0;
      layerTops.forEach((top, i) => { if (top < vh * .55) idx = i; });
      if (idx !== activeIdx) {
        layers.forEach((l, i) => l.classList.toggle('active', i === idx));
        roll.style.transform = `translateY(${-idx * 20}%)`;
        layerName.textContent = layers[idx].dataset.name;
        activeIdx = idx;
      }
    }
  };

  if (RM) {
    drawWave();
    updateScroll(scrollY);
    addEventListener('scroll', () => { const y = scrollY; updateScroll(y); lastY = y; }, { passive: true });
  } else {
    const loop = (t) => {
      rafId = 0;
      if (document.hidden) return;
      if (lenis) lenis.raf(t);
      const dt = Math.min(64, t - lastT) / 1000; lastT = t;
      const y = scrollY;
      const dy = y - lastY;
      vel += (dy / Math.max(dt, .001) - vel) * .12;

      if (Math.abs(dy) > 0.1 || forceScrollSync) {
        updateScroll(y);
        forceScrollSync = false;
      }

      if (heroInner && y < vh * 1.1) {
        off = (off + (36 + Math.min(600, Math.abs(vel) * .5)) * dt) % LEN;
        drawWave();
      }

      if (mq && mqHalf && mqVisible) {
        mqX -= (40 + Math.min(900, Math.abs(vel) * .6)) * dt;
        if (-mqX >= mqHalf) mqX += mqHalf;
        mq.style.transform = `translate3d(${mqX}px, 0, 0)`;
      }

      if (FINE && preview && preview.classList.contains('show')) {
        pv.x += (pv.tx - pv.x) * .14; pv.y += (pv.ty - pv.y) * .14;
        const tilt = clamp((pv.tx - pv.x) * .04, -6, 6);
        preview.style.transform = `translate3d(${pv.x}px, ${pv.y}px, 0) rotate(${tilt}deg)`;
      }

      lastY = y;
      rafId = requestAnimationFrame(loop);
    };
    const startLoop = () => { if (!rafId && !document.hidden) { lastT = performance.now(); rafId = requestAnimationFrame(loop); } };
    document.addEventListener('visibilitychange', () => { if (!document.hidden) startLoop(); });
    startLoop();
  }
})();
</script>
<?php $this->footer(); ?>
</body>
</html>
