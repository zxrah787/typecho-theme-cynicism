<?php
/**
 * CYNICISM — 分类 / 音频专页 / 标签 / 搜索归档模板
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
$musicSlug     = cyn_opt('musicSlug', 'music');
$contactEmail  = cyn_opt('contactEmail', 'hello@example.com');
$contactWechat = cyn_opt('contactWechat', '');
$enableTools   = cyn_opt('enableTools', '1') === '1';
$icpNumber     = cyn_opt('icpNumber', '');
$footerLinks   = cyn_parse_footer_links(cyn_opt('footerLinks', "GitHub|https://github.com/\nRSS|/feed/"));

// 判断是否为音乐伴奏分类
$isMusicCat = ($musicSlug !== '' && $this->is('category') && !empty($this->categories[0]['slug']) && $this->categories[0]['slug'] === $musicSlug);

// 导航分类
$navCategories = [];
$this->widget('Widget_Metas_Category_List')->to($catWidget);
while ($catWidget->next()) {
    $navCategories[] = [
        'name' => $catWidget->name,
        'slug' => $catWidget->slug,
        'permalink' => $catWidget->permalink,
    ];
}

// 音乐伴奏专页：拉取该分类下全部伴奏 + 置顶授权声明（不受 5 篇分页限制）
$musicSticky = null;
$musicTracks = [];
if ($isMusicCat) {
    $musicAll = $this->widget('Widget_Archive@music_all', 'pageSize=60&type=category', 'slug=' . $musicSlug);
    while ($musicAll->next()) {
        $audioUrl = isset($musicAll->fields->audio) ? trim((string) $musicAll->fields->audio) : '';
        $isSticky = isset($musicAll->fields->sticky) && (string) $musicAll->fields->sticky === '1';
        ob_start();
        $musicAll->excerpt(140, '...');
        $excerpt = trim(strip_tags(ob_get_clean()));
        $row = [
            'title' => $musicAll->title,
            'permalink' => $musicAll->permalink,
            'date' => date('Y.m.d', $musicAll->created),
            'excerpt' => $excerpt,
            'audio' => $audioUrl,
            'tags' => $musicAll->tags ?: [],
        ];
        if ($isSticky && !$audioUrl && $musicSticky === null) {
            $musicSticky = $row;
        } else {
            $musicTracks[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $isEn ? 'en' : 'zh-CN'; ?>" data-lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php $this->archiveTitle([
    'category' => _t('%s'),
    'search'   => _t('搜索 %s'),
    'tag'      => _t('标签 %s'),
    'author'   => _t('%s')
], '', ' - '); ?><?php $this->options->title(); ?></title>
<link rel="icon" type="image/svg+xml" href="<?php $this->options->themeUrl('assets/favicon.svg'); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&family=Instrument+Serif:ital@0;1&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&family=Instrument+Serif:ital@0;1&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet"></noscript>
<style>
:root {
  --e-out: cubic-bezier(.22, 1, .36, 1);
  --e-io:  cubic-bezier(.65, 0, .35, 1);
  --t1: .18s; --t2: .42s; --t3: .8s; --leave: .6s;
  --bg: #0C0C0B; --fg: #EDEBE6; --muted: #9A968E;
  --line: rgba(237, 235, 230, .11);
  --accent: #FF4F1F; --ink: #0C0C0B;
  --card: #141412; --card2: #1C1C19;
  --f-sans: 'Geist', 'Noto Sans SC', system-ui, sans-serif;
  --f-cn: 'Noto Sans SC', 'Geist', sans-serif;
  --f-mono: 'Geist Mono', ui-monospace, Menlo, monospace;
  --f-serif: 'Instrument Serif', 'Times New Roman', serif;
  --pad: clamp(20px, 4vw, 56px);
  --gap: clamp(12px, 1.4vw, 20px);
}
@view-transition { navigation: auto; }
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: var(--bg); color: var(--fg); font-family: var(--f-sans); font-size: 16px; line-height: 1.6; -webkit-font-smoothing: antialiased; min-height: 100vh; overflow-x: hidden; }
a { color: inherit; text-decoration: none; }
button, input { font: inherit; color: inherit; background: none; border: 0; }
button { cursor: pointer; }
::selection { background: var(--accent); color: var(--ink); }
:focus-visible { outline: 1.5px solid var(--accent); outline-offset: 4px; }
.mono { font-family: var(--f-mono); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; }
.muted { color: var(--muted); }
.serif { font-family: var(--f-serif); font-style: italic; font-weight: 400; }
.wrap { padding: 0 var(--pad); }

.grain {
  position: fixed; inset: 0; z-index: 90; pointer-events: none; opacity: .045;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

.pill {
  display: inline-flex; align-items: center; gap: 8px; height: 34px; padding: 0 15px;
  border-radius: 99px; background: var(--fg); color: var(--bg); font-size: 13px; white-space: nowrap;
  transition: background-color var(--leave) var(--e-out), color var(--leave) var(--e-out);
}
.pill:hover { background: var(--accent); color: var(--ink); transition-duration: var(--t1); }
.pill.ghost { background: transparent; color: var(--fg); box-shadow: inset 0 0 0 1px var(--line); }
.pill.ghost:hover { background: var(--fg); color: var(--bg); }

/* Nav */
.nav {
  position: sticky; top: 0; z-index: 50;
  display: flex; align-items: center; justify-content: space-between; gap: 20px;
  padding: 18px var(--pad); background: rgba(12, 12, 11, .9); border-bottom: 1px solid var(--line);
}
.brand { display: flex; align-items: center; gap: 10px; font-weight: 600; letter-spacing: .04em; font-size: 14px; }
.brand i { width: 8px; height: 8px; background: var(--accent); display: block; }
.nav-mid { display: flex; align-items: center; gap: 26px; }
.nav-links { display: flex; gap: 24px; font-size: 14px; }
.nav-links a { position: relative; color: var(--muted); transition: color var(--leave) var(--e-out); }
.nav-links a:hover, .nav-links a.on { color: var(--fg); transition-duration: var(--t1); }
.nav-links a.on::after { transform: scaleX(1); background: var(--accent); }
.nav-links a::after {
  content: ""; position: absolute; left: 0; right: 0; bottom: -4px; height: 1px; background: currentColor;
  transform: scaleX(0); transform-origin: right; transition: transform var(--leave) var(--e-out);
}
.nav-links a:hover::after { transform: scaleX(1); transform-origin: left; transition-duration: var(--t2); }
.nav-r { display: flex; align-items: center; gap: 12px; }
.lang-switch { display: inline-flex; align-items: center; height: 24px; padding: 0 9px; border-radius: 99px; border: 1px solid var(--line); color: var(--muted); transition: all var(--t2) var(--e-out); }
.lang-switch:hover { border-color: var(--accent); color: var(--fg); }
.nav-logo img { height: 28px; width: auto; display: block; filter: invert(1) brightness(1.05); opacity: .88; }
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
.mob-nav { display: flex; flex-direction: column; }
.mob-nav a { font-family: var(--f-cn); font-size: 24px; font-weight: 500; padding: 10px 0; border-bottom: 1px solid var(--line); }
body.has-player { padding-bottom: 88px; }

/* Page Header */
.arc-head { padding: clamp(48px, 8vh, 96px) 0 40px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 24px; }
.arc-head h1 { font-family: var(--f-cn); font-weight: 700; font-size: clamp(36px, 6vw, 84px); line-height: 1.04; letter-spacing: -.04em; margin-top: 12px; }
.arc-sub { margin-top: 14px; color: var(--muted); font-size: 15px; max-width: 44em; }

/* Beat Store 专页 */
.license-card {
  margin: 32px 0; padding: 24px 28px; background: var(--card); border: 1px solid var(--line);
  border-left: 2px solid var(--accent);
  display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;
}
.license-card h2 { font-family: var(--f-cn); font-weight: 500; font-size: 18px; margin: 6px 0 8px; }
.license-card p { font-size: 13.5px; color: var(--muted); max-width: 48em; line-height: 1.7; }
.license-btns { display: flex; gap: 10px; flex-wrap: wrap; }

.tracklist { border-bottom: 1px solid var(--line); margin-bottom: 80px; }
.track-row {
  position: relative; display: grid; grid-template-columns: 44px 44px 1.2fr 1.5fr 92px 76px 64px; align-items: center; gap: 16px;
  padding: 22px 0; border-top: 1px solid var(--line); cursor: pointer;
  transition: background-color var(--leave) var(--e-out);
}
.track-row:hover { background: rgba(237, 235, 230, .035); transition-duration: var(--t1); }
.track-row.is-playing { background: rgba(255, 79, 31, .07); }
.play-btn {
  width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--line);
  display: grid; place-items: center; color: var(--fg); flex: none;
  transition: background-color var(--t2) var(--e-out), border-color var(--t2) var(--e-out), color var(--t2) var(--e-out);
}
.track-row:hover .play-btn, .track-row.is-playing .play-btn { background: var(--accent); border-color: var(--accent); color: var(--ink); }
.t-title { font-family: var(--f-cn); font-weight: 500; font-size: clamp(16px, 1.5vw, 20px); letter-spacing: -.015em; display: flex; align-items: center; gap: 10px; }
.eq { display: inline-flex; align-items: flex-end; gap: 2px; height: 12px; opacity: 0; transition: opacity .25s; }
.track-row.is-playing .eq { opacity: 1; }
.eq i { display: block; width: 2px; background: var(--accent); height: 4px; animation: eq .8s ease-in-out infinite alternate; }
.eq i:nth-child(2) { animation-delay: -.28s; }
.eq i:nth-child(3) { animation-delay: -.55s; }
@keyframes eq { 0% { height: 3px; } 100% { height: 12px; } }
.t-desc { font-size: 13px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.t-time { text-align: right; font-variant-numeric: tabular-nums; }
.t-link { justify-self: end; color: var(--muted); transition: color var(--t1); }
.t-link:hover { color: var(--accent); }
.t-seek { position: absolute; left: 0; right: 0; bottom: 0; height: 6px; cursor: pointer; }
.t-seek span { position: absolute; left: 0; bottom: 0; height: 2px; width: 0%; background: var(--accent); transition: width .1s linear; }

/* 通用 3 列卡片归档网格（与其他分类/标签/搜索 100% 统一） */
.blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); grid-auto-rows: 1fr; gap: var(--gap); padding: 40px 0 60px; }
.post-card {
  position: relative; display: flex; flex-direction: column; justify-content: space-between;
  min-height: 268px; gap: 20px; padding: clamp(20px, 1.9vw, 28px);
  background: var(--card); border: 1px solid transparent; isolation: isolate; overflow: hidden;
  transition: color var(--leave) var(--e-out);
}
.post-card::before {
  content: ""; position: absolute; inset: 0; z-index: -1; background: var(--accent);
  transform: scaleY(0); transform-origin: bottom; transition: transform var(--leave) var(--e-out);
}
.post-card .p-top { display: flex; flex-direction: column; gap: 14px; }
.post-card .p-date { color: var(--muted); transition: color var(--leave) var(--e-out); }
.post-card h3 { font-family: var(--f-cn); font-weight: 500; font-size: clamp(17px, 1.45vw, 22px); line-height: 1.38; transition: color var(--leave) var(--e-out), transform var(--leave) var(--e-out); }
.post-card .p-desc { font-size: 13.5px; line-height: 1.65; color: rgba(237, 235, 230, .74); display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; transition: color var(--leave) var(--e-out); }
.post-card .p-foot { display: flex; justify-content: space-between; align-items: center; padding-top: 16px; border-top: 1px solid var(--line); font-size: 13px; color: var(--muted); transition: color var(--leave) var(--e-out), border-color var(--leave) var(--e-out); }
.post-card .p-go { color: var(--ink); opacity: 0; transform: translateX(-8px); transition: opacity var(--leave) var(--e-out), transform var(--leave) var(--e-out); }
@media (hover: hover) and (pointer: fine) {
  .blog-grid .post-card:hover { color: var(--ink); transition-duration: var(--t2); }
  .blog-grid .post-card:hover::before { transform: scaleY(1); transform-origin: top; transition-duration: .48s; }
  .blog-grid .post-card:hover h3 { color: var(--ink); transform: translateY(-2px); transition-duration: .42s; }
  .blog-grid .post-card:hover .p-date, .blog-grid .post-card:hover .p-desc, .blog-grid .post-card:hover .p-foot { color: rgba(12, 12, 11, .78); opacity: 1; transition-duration: var(--t2); }
  .blog-grid .post-card:hover .p-foot { border-color: rgba(12, 12, 11, .22); }
  .blog-grid .post-card:hover .p-go { opacity: 1; transform: none; transition-duration: var(--t2); }
}

.pager { padding: 12px 0 80px; display: flex; justify-content: center; }
.pager .page-navigator { list-style: none; display: flex; gap: 20px; align-items: center; font-family: var(--f-mono); font-size: 12px; letter-spacing: .12em; color: var(--muted); }
.pager .page-navigator a { padding: 6px 10px; transition: color var(--t1); }
.pager .page-navigator a:hover { color: var(--accent); }
.pager .page-navigator .current a { color: var(--fg); border-bottom: 1.5px solid var(--accent); }

/* 吸底迷你播放条 */
.mini-player {
  position: fixed; left: 20px; right: 20px; bottom: 20px; z-index: 80;
  max-width: 780px; margin: 0 auto;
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
.toast {
  position: fixed; right: 24px; bottom: 84px; z-index: 99;
  background: var(--accent); color: var(--ink); padding: 9px 15px; border-radius: 99px;
  font-size: 12.5px; font-weight: 500; opacity: 0; transform: translateY(8px); pointer-events: none;
  transition: opacity .25s var(--e-out), transform .25s var(--e-out);
}
.toast.show { opacity: 1; transform: none; }

.foot { padding: 24px 0 36px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
.foot-links { display: flex; gap: 22px; flex-wrap: wrap; }
.foot-links a:hover { color: var(--accent); }

@media (max-width: 1024px) { .blog-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 860px) {
  .nav-mid { display: none; }
  .nav-burger { display: inline-flex; }
  .track-row { grid-template-columns: 38px 1fr 62px 54px; gap: 10px; }
  .t-idx, .t-desc, .t-date { display: none; }
}
@media (max-width: 560px) {
  .blog-grid { grid-template-columns: 1fr; }
  .post-card { aspect-ratio: auto; min-height: 200px; }
}
</style>
<?php $this->header(); ?>
</head>
<body>

<div class="grain" aria-hidden="true"></div>

<header class="nav">
  <a class="brand" href="<?php $this->options->siteUrl(); ?>"><i></i><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></a>
  <div class="nav-mid">
    <nav class="nav-links">
      <a href="<?php $this->options->siteUrl(); ?>"><?php echo $isEn ? 'Home' : '首页'; ?></a>
      <?php foreach ($navCategories as $cat):
        $active = ($this->is('category') && !empty($this->categories[0]['slug']) && $this->categories[0]['slug'] === $cat['slug']);
      ?>
        <a href="<?php echo htmlspecialchars($cat['permalink'], ENT_QUOTES, 'UTF-8'); ?>"<?php if ($active) echo ' class="on"'; ?>><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></a>
      <?php endforeach; ?>
      <?php if ($enableTools): ?><a href="<?php $this->options->themeUrl('tools.html'); ?>#serial"><?php echo $isEn ? 'Lab' : '工具箱'; ?></a><?php endif; ?>
    </nav>
  </div>
  <div class="nav-r">
    <a class="lang-switch mono" href="?lang=<?php echo $toggleLang; ?>"><?php echo $toggleLabel; ?></a>
    <?php if ($logoUrl !== ''): ?>
      <a class="nav-logo" href="<?php $this->options->siteUrl(); ?>" aria-label="<?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>">
        <img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?>">
      </a>
    <?php endif; ?>
    <button class="nav-burger" id="mobOpen" type="button" aria-label="Menu">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
</header>

<div class="mob-drawer" id="mobDrawer" aria-hidden="true" inert>
  <div class="mob-drawer-head">
    <span class="brand"><i></i><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></span>
    <button class="nav-burger" id="mobClose" type="button" aria-label="Close" style="display:inline-flex;">✕</button>
  </div>
  <nav class="mob-nav">
    <a href="<?php $this->options->siteUrl(); ?>"><?php echo $isEn ? 'Home' : '首页'; ?></a>
    <?php foreach ($navCategories as $cat): ?>
      <a href="<?php echo htmlspecialchars($cat['permalink'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></a>
    <?php endforeach; ?>
    <?php if ($enableTools): ?><a href="<?php $this->options->themeUrl('tools.html'); ?>#serial"><?php echo $isEn ? 'Lab' : '工具箱'; ?></a><?php endif; ?>
  </nav>
</div>

<main class="wrap">
  <?php if ($isMusicCat): ?>
    <!-- ================= 音乐伴奏专页（Beat Store） ================= -->
    <header class="arc-head">
      <div>
        <span class="mono muted"><?php $tc = count($musicTracks); echo $isEn ? 'BEATS & INSTRUMENTALS · ' . $tc . ' ' . ($tc === 1 ? 'TRACK' : 'TRACKS') : '音乐伴奏 · 共 ' . $tc . ' 首'; ?></span>
        <h1><?php echo $isEn ? 'Beats &amp; <span class="serif">Sound</span>' : '音乐伴奏'; ?></h1>
        <p class="arc-sub"><?php echo $isEn ? 'Original beats & instrumentals produced by ' . htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8') . '. Free for non-commercial use with credit; reach out for commercial WAV / stems / exclusive rights.' : '原创音乐伴奏，全部可在线试听。非商业用途署名免费使用，商业版权与分轨买断请联系授权。'; ?></p>
      </div>
      <a class="pill ghost" href="<?php $this->options->siteUrl(); ?>"><?php echo $isEn ? '← Back Home' : '← 返回首页'; ?></a>
    </header>

    <?php if ($musicSticky): ?>
      <div class="license-card">
        <div>
          <span class="mono" style="color:var(--accent);">PINNED · LICENSING</span>
          <h2><?php echo htmlspecialchars($musicSticky['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
          <p><?php echo htmlspecialchars($musicSticky['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="license-btns">
          <a class="pill ghost" href="<?php echo htmlspecialchars($musicSticky['permalink'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $isEn ? 'Full Terms →' : '完整授权声明 →'; ?></a>
          <?php if ($contactWechat !== ''): ?>
            <button class="pill ghost" id="copyWxBtn" type="button" data-wx="<?php echo htmlspecialchars($contactWechat, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $isEn ? 'WeChat: ' . htmlspecialchars($contactWechat, ENT_QUOTES, 'UTF-8') : '复制微信 ' . htmlspecialchars($contactWechat, ENT_QUOTES, 'UTF-8'); ?></button>
          <?php endif; ?>
          <?php if ($contactEmail !== ''): ?>
            <a class="pill" href="mailto:<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?></a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <section class="tracklist" id="trackList">
      <?php foreach ($musicTracks as $i => $t): ?>
        <div class="track-row" data-idx="<?php echo $i; ?>" data-src="<?php echo htmlspecialchars($t['audio'], ENT_QUOTES, 'UTF-8'); ?>" data-title="<?php echo htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8'); ?>">
          <?php if ($t['audio'] !== ''): ?>
            <button class="play-btn" type="button" aria-label="Play">
              <svg class="ic-play" width="12" height="12" viewBox="0 0 20 20" fill="currentColor"><path d="M6.3 2.84A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.27l9.34-5.89a1.5 1.5 0 000-2.54L6.3 2.84z"/></svg>
              <svg class="ic-pause" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" style="display:none"><path d="M5 4h3.5v12H5V4zm6.5 0H15v12h-3.5V4z"/></svg>
            </button>
          <?php else: ?>
            <span class="mono muted" style="text-align:center;">—</span>
          <?php endif; ?>
          <span class="t-idx mono muted"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
          <div class="t-title">
            <span><?php echo htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="eq" aria-hidden="true"><i></i><i></i><i></i></span>
          </div>
          <div class="t-desc"><?php echo htmlspecialchars($t['excerpt'], ENT_QUOTES, 'UTF-8'); ?></div>
          <span class="t-date mono muted"><?php echo htmlspecialchars($t['date'], ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="t-time mono muted">--:--</span>
          <a class="t-link mono" href="<?php echo htmlspecialchars($t['permalink'], ENT_QUOTES, 'UTF-8'); ?>" onclick="event.stopPropagation()"><?php echo $isEn ? 'INFO →' : '详情 →'; ?></a>
          <div class="t-seek"><span></span></div>
        </div>
      <?php endforeach; ?>
    </section>

    <div class="mini-player" id="miniPlayer" aria-hidden="true" inert>
      <button class="play-btn" id="mpToggle" type="button" style="background:var(--accent);border-color:var(--accent);color:var(--ink);">
        <svg id="mpIcPlay" width="12" height="12" viewBox="0 0 20 20" fill="currentColor"><path d="M6.3 2.84A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.27l9.34-5.89a1.5 1.5 0 000-2.54L6.3 2.84z"/></svg>
        <svg id="mpIcPause" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" style="display:none"><path d="M5 4h3.5v12H5V4zm6.5 0H15v12h-3.5V4z"/></svg>
      </button>
      <div style="min-width:0;max-width:210px;">
        <div id="mpTitle" style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">—</div>
        <div id="mpTime" class="mono muted">00:00 / 00:00</div>
      </div>
      <div class="mini-bar" id="mpBar"><div class="mini-track"><div class="mini-fill" id="mpFill"></div></div></div>
      <button class="mono muted" id="mpClose" type="button" style="padding:4px 6px;">✕</button>
    </div>
    <div class="toast" id="toast"></div>

  <?php else: ?>
    <!-- ================= 通用分类 / 标签 / 搜索归档 ================= -->
    <header class="arc-head">
      <div>
        <span class="mono muted">ARCHIVE</span>
        <h1><?php $this->archiveTitle([
          'category' => _t('%s'),
          'search'   => _t('搜索：%s'),
          'tag'      => _t('# %s'),
          'author'   => _t('%s')
        ], '', ''); ?></h1>
      </div>
      <a class="pill ghost" href="<?php $this->options->siteUrl(); ?>"><?php echo $isEn ? '← Back Home' : '← 返回首页'; ?></a>
    </header>

    <?php if ($this->have()): ?>
      <div class="blog-grid">
        <?php while ($this->next()):
          $cName = !empty($this->categories[0]['name']) ? $this->categories[0]['name'] : '笔记';
        ?>
          <a class="post-card" href="<?php $this->permalink(); ?>">
            <div class="p-top">
              <span class="p-date mono"><?php $this->date('Y.m.d'); ?></span>
              <h3><?php $this->title(); ?></h3>
              <p class="p-desc"><?php $this->excerpt(110, '...'); ?></p>
            </div>
            <div class="p-foot">
              <span class="mono"><?php echo htmlspecialchars($cName, ENT_QUOTES, 'UTF-8'); ?></span>
              <span class="p-go mono">READ →</span>
            </div>
          </a>
        <?php endwhile; ?>
      </div>
      <div class="pager">
        <?php $this->pageNav('← Prev', 'Next →', 2, '...', ['wrapTag' => 'ol', 'wrapClass' => 'page-navigator', 'itemTag' => 'li', 'currentClass' => 'current']); ?>
      </div>
    <?php else: ?>
      <div style="padding:100px 0;text-align:center;" class="mono muted">404 / NO SIGNALS FOUND</div>
    <?php endif; ?>
  <?php endif; ?>

  <footer class="foot mono muted">
    <span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?></span>
    <div class="foot-links">
      <a href="<?php $this->options->siteUrl(); ?>"><?php echo $isEn ? 'Home' : '首页'; ?></a>
      <?php if ($enableTools): ?><a href="<?php $this->options->themeUrl('tools.html'); ?>#serial"><?php echo $isEn ? 'Lab' : '工具箱'; ?></a><?php endif; ?>
      <?php foreach ($footerLinks as $fl): ?>
        <a href="<?php echo htmlspecialchars($fl['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($fl['label'], ENT_QUOTES, 'UTF-8'); ?></a>
      <?php endforeach; ?>
      <?php if ($icpNumber !== ''): ?><a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener"><?php echo htmlspecialchars($icpNumber, ENT_QUOTES, 'UTF-8'); ?></a><?php endif; ?>
    </div>
  </footer>
</main>

<?php if ($isMusicCat): ?>
<script>
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
  const fmtT = (s) => { if (!isFinite(s) || s < 0) return '00:00'; const m = Math.floor(s / 60), sec = Math.floor(s % 60); return `${String(m).padStart(2,'0')}:${String(sec).padStart(2,'0')}`; };

  const rows = $$('#trackList .track-row');
  const mp = $('#miniPlayer'), mpToggle = $('#mpToggle'), mpTitle = $('#mpTitle'), mpTime = $('#mpTime'), mpFill = $('#mpFill'), mpBar = $('#mpBar');
  const audio = new Audio(); audio.preload = 'none';
  let cur = -1;
  const setMpOpen = (open) => {
    if (!mp) return;
    mp.classList.toggle('show', open);
    mp.setAttribute('aria-hidden', String(!open));
    mp.inert = !open;
    document.body.classList.toggle('has-player', open);
  };

  const sync = () => {
    const playing = !audio.paused && cur >= 0;
    rows.forEach((r, i) => {
      const active = (i === cur && playing);
      r.classList.toggle('is-playing', active);
      const p1 = r.querySelector('.ic-play'), p2 = r.querySelector('.ic-pause');
      if (p1) p1.style.display = active ? 'none' : '';
      if (p2) p2.style.display = active ? '' : 'none';
    });
    $('#mpIcPlay').style.display = playing ? 'none' : '';
    $('#mpIcPause').style.display = playing ? '' : 'none';
  };
  const playIdx = (i) => {
    const r = rows[i]; if (!r || !r.dataset.src) return;
    if (cur === i) { audio.paused ? audio.play().catch(()=>{}) : audio.pause(); sync(); return; }
    cur = i; audio.src = r.dataset.src; audio.play().catch(()=>{});
    mpTitle.textContent = r.dataset.title; setMpOpen(true); sync();
  };
  rows.forEach((r, i) => r.addEventListener('click', (e) => {
    const seek = e.target.closest('.t-seek');
    if (seek && cur === i && audio.duration) { const rc = seek.getBoundingClientRect(); audio.currentTime = clamp((e.clientX - rc.left) / rc.width) * audio.duration; return; }
    playIdx(i);
  }));
  mpToggle.addEventListener('click', () => { if (cur >= 0) { audio.paused ? audio.play().catch(()=>{}) : audio.pause(); sync(); } });
  mpBar.addEventListener('click', (e) => { if (!audio.duration) return; const rc = mpBar.getBoundingClientRect(); audio.currentTime = clamp((e.clientX - rc.left) / rc.width) * audio.duration; });
  $('#mpClose').addEventListener('click', () => { audio.pause(); cur = -1; setMpOpen(false); sync(); });
  audio.addEventListener('loadedmetadata', () => {
    if (cur < 0 || !isFinite(audio.duration)) return;
    rows[cur].querySelector('.t-time').textContent = fmtT(audio.duration);
    mpTime.textContent = `${fmtT(audio.currentTime)} / ${fmtT(audio.duration)}`;
  });
  audio.addEventListener('timeupdate', () => {
    if (cur < 0 || !audio.duration) return;
    const pct = (audio.currentTime / audio.duration) * 100;
    rows[cur].querySelector('.t-seek span').style.width = pct + '%';
    rows[cur].querySelector('.t-time').textContent = fmtT(audio.currentTime);
    mpFill.style.width = pct + '%';
    mpTime.textContent = `${fmtT(audio.currentTime)} / ${fmtT(audio.duration)}`;
  });
  audio.addEventListener('ended', () => { if (cur + 1 < rows.length) playIdx(cur + 1); else sync(); });

  const wxBtn = $('#copyWxBtn'), toastEl = $('#toast');
  if (wxBtn && toastEl) {
    let tt = null;
    wxBtn.addEventListener('click', () => {
      const wx = wxBtn.dataset.wx || '';
      if (wx) navigator.clipboard?.writeText(wx);
      toastEl.textContent = (document.documentElement.dataset.lang === 'en' ? 'WeChat copied: ' : '已复制微信号：') + wx;
      toastEl.classList.add('show');
      clearTimeout(tt); tt = setTimeout(() => toastEl.classList.remove('show'), 2000);
    });
  }
})();
</script>
<?php endif; ?>
<script>
(() => {
  const d = document.getElementById('mobDrawer'), oBtn = document.getElementById('mobOpen'), cBtn = document.getElementById('mobClose');
  const set = (o) => {
    if (!d) return;
    d.classList.toggle('open', o);
    d.setAttribute('aria-hidden', String(!o));
    d.inert = !o;
    document.body.style.overflow = o ? 'hidden' : '';
    if (o) cBtn?.focus();
    else oBtn?.focus();
  };
  oBtn?.addEventListener('click', () => set(true));
  cBtn?.addEventListener('click', () => set(false));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && d?.classList.contains('open')) set(false); });
})();
</script>
<?php $this->footer(); ?>
</body>
</html>
