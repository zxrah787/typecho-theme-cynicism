<?php
/**
 * CYNICISM — Signal Orange 统一文章阅读页（含目录、代码高亮与 Mermaid 自动渲染）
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

$brandName   = cyn_opt('brandName', 'CYNICISM');
$authorName  = $isEn ? cyn_opt('authorNameEn', 'Author') : cyn_opt('authorNameZh', '站长');
$logoUrl     = cyn_opt('logoUrl', '');
$enableTools = cyn_opt('enableTools', '1') === '1';
$icpNumber   = cyn_opt('icpNumber', '');
$footerLinks = cyn_parse_footer_links(cyn_opt('footerLinks', "GitHub|https://github.com/\nRSS|/feed/"));

$navCategories = [];
$this->widget('Widget_Metas_Category_List')->to($catWidget);
while ($catWidget->next()) {
    $navCategories[] = [
        'name' => $catWidget->name,
        'slug' => $catWidget->slug,
        'permalink' => $catWidget->permalink,
    ];
}

$audioUrl = isset($this->fields->audio) ? trim((string) $this->fields->audio) : '';
$model3d = isset($this->fields->model3d) ? trim((string) $this->fields->model3d) : '';
?>
<!DOCTYPE html>
<html lang="<?php echo $isEn ? 'en' : 'zh-CN'; ?>" data-lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php $this->title(); ?> - <?php $this->options->title(); ?></title>
<link rel="icon" type="image/svg+xml" href="<?php $this->options->themeUrl('assets/favicon.svg'); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet"></noscript>
<?php if ($model3d !== ''): ?>
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
<?php endif; ?>
<style>
:root {
  --e-out: cubic-bezier(.22, 1, .36, 1);
  --t1: .18s; --t2: .42s; --leave: .6s;
  --bg: #0C0C0B; --fg: #EDEBE6; --muted: #9A968E;
  --line: rgba(237, 235, 230, .11);
  --accent: #FF4F1F; --ink: #0C0C0B;
  --card: #141412; --card2: #1C1C19;
  --f-sans: 'Geist', 'Noto Sans SC', system-ui, sans-serif;
  --f-cn: 'Noto Sans SC', 'Geist', sans-serif;
  --f-mono: 'Geist Mono', ui-monospace, Menlo, monospace;
  --pad: clamp(20px, 4vw, 56px);
}
@view-transition { navigation: auto; }
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: var(--bg); color: var(--fg); font-family: var(--f-sans); font-size: 16px; line-height: 1.7; -webkit-font-smoothing: antialiased; min-height: 100vh; overflow-x: clip; }
a { color: inherit; text-decoration: none; }
button, input { font: inherit; color: inherit; background: none; border: 0; }
button { cursor: pointer; }
::selection { background: var(--accent); color: var(--ink); }
:focus-visible { outline: 1.5px solid var(--accent); outline-offset: 3px; }
.mono { font-family: var(--f-mono); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; }
.muted { color: var(--muted); }
.wrap { padding: 0 var(--pad); }

#scroll-progress { position: fixed; top: 0; left: 0; height: 2px; width: 0%; z-index: 95; background: var(--accent); pointer-events: none; }
.grain {
  position: fixed; inset: 0; z-index: 90; pointer-events: none; opacity: .045;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* Unified Nav */
.nav {
  position: sticky; top: 0; z-index: 50;
  display: flex; align-items: center; justify-content: space-between; gap: 18px;
  padding: 18px var(--pad); background: rgba(12, 12, 11, .92); border-bottom: 1px solid var(--line);
}
.brand { display: flex; align-items: center; gap: 10px; font-weight: 600; letter-spacing: .04em; font-size: 14px; white-space: nowrap; }
.brand i { width: 8px; height: 8px; background: var(--accent); display: block; }
.nav-mid { display: flex; align-items: center; gap: 24px; }
.nav-links { display: flex; gap: 22px; font-size: 14px; white-space: nowrap; }
.nav-links a { position: relative; color: var(--muted); white-space: nowrap; transition: color var(--leave) var(--e-out); }
.nav-links a:hover { color: var(--fg); transition-duration: var(--t1); }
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

/* Article Layout */
.post-shell {
  max-width: 1240px; margin: 0 auto; padding: clamp(44px, 7vh, 88px) var(--pad) 80px;
  display: grid; grid-template-columns: 200px minmax(0, 760px) minmax(0, 36px); gap: clamp(28px, 3.5vw, 48px); justify-content: center;
}
.post-shell.no-toc { grid-template-columns: minmax(0, 780px); }

/* Sticky Left TOC */
.toc { position: sticky; top: 96px; align-self: start; max-height: calc(100vh - 130px); overflow-y: auto; }
.toc-head { margin-bottom: 14px; color: var(--muted); }
.toc ol { list-style: none; display: flex; flex-direction: column; gap: 8px; border-left: 1px solid var(--line); }
.toc a {
  display: block; padding: 3px 0 3px 14px; font-size: 12.5px; line-height: 1.5; color: var(--muted);
  border-left: 2px solid transparent; margin-left: -1px; transition: color var(--t1), border-color var(--t1);
}
.toc a.lv3 { padding-left: 24px; font-size: 12px; }
.toc a:hover { color: var(--fg); }
.toc a.is-active { color: var(--accent); border-left-color: var(--accent); }

/* Article Header & Audio */
.post-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 22px; color: var(--muted); }
.post-meta .cat a { color: var(--fg); padding: 2px 9px; border: 1px solid var(--line); }
.post-meta .cat a:hover { border-color: var(--accent); color: var(--accent); }
.post-title { font-family: var(--f-cn); font-weight: 700; font-size: clamp(28px, 4.4vw, 54px); line-height: 1.16; letter-spacing: -.03em; margin-bottom: 32px; }
.post-rule { width: 56px; height: 2px; background: var(--accent); margin-bottom: 36px; }

.post-audio {
  display: flex; align-items: center; gap: 16px; padding: 16px 20px; margin-bottom: 36px;
  background: var(--card); border: 1px solid var(--line);
}
.a-play {
  width: 40px; height: 40px; border-radius: 50%; background: var(--accent); color: var(--ink);
  display: grid; place-items: center; flex: none;
}
.a-bar { flex: 1; height: 20px; display: flex; align-items: center; cursor: pointer; }
.a-track { width: 100%; height: 2px; background: var(--line); position: relative; }
.a-fill { position: absolute; left: 0; top: 0; bottom: 0; width: 0%; background: var(--accent); }

.model-box { height: 360px; margin-bottom: 36px; background: var(--card); border: 1px solid var(--line); }

/* Editorial Prose */
.prose { font-size: 16.5px; line-height: 1.9; color: rgba(237, 235, 230, .86); }
.prose > * + * { margin-top: 1.25em; }
.prose h2 { font-family: var(--f-cn); font-weight: 600; font-size: clamp(21px, 2.2vw, 28px); color: var(--fg); letter-spacing: -.02em; margin-top: 2.2em; padding-bottom: 10px; border-bottom: 1px solid var(--line); scroll-margin-top: 90px; }
.prose h3 { font-family: var(--f-cn); font-weight: 500; font-size: 19px; color: var(--fg); margin-top: 1.7em; scroll-margin-top: 90px; }
.prose a { color: #FF7852; border-bottom: 1px solid rgba(255, 79, 31, .4); }
.prose a:hover { color: var(--accent); border-bottom-color: var(--accent); }
.prose ul, .prose ol { padding-left: 1.5em; }
.prose li + li { margin-top: .45em; }
.prose blockquote { border-left: 2px solid var(--accent); background: var(--card); padding: 14px 18px; color: var(--muted); }
.prose code { font-family: var(--f-mono); font-size: .86em; background: var(--card2); border: 1px solid var(--line); padding: 2px 6px; color: #FF8A65; }
.prose pre { background: var(--card); border: 1px solid var(--line); padding: 18px 20px; overflow-x: auto; line-height: 1.65; }
.prose pre code { background: none; border: 0; padding: 0; color: var(--fg); font-size: 13.5px; display: block; }
.code-wrap { margin: 1.5em 0; background: var(--card); border: 1px solid var(--line); }
.code-wrap pre { margin: 0; border: 0; background: transparent; padding: 16px 20px; }
.code-bar {
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding: 7px 14px; border-bottom: 1px solid var(--line); background: rgba(255, 255, 255, .02);
}
.code-lang { font-family: var(--f-mono); font-size: 10.5px; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); }
.code-copy {
  font-family: var(--f-mono); font-size: 10.5px; letter-spacing: .1em; text-transform: uppercase;
  color: var(--muted); padding: 2px 8px; border: 1px solid var(--line); transition: color var(--t1), border-color var(--t1);
}
.code-copy:hover, .code-copy.copied { color: var(--accent); border-color: var(--accent); }
/* Highlight.js — Signal Orange Industrial Dark */
.hljs { color: var(--fg); background: transparent; }
.hljs-comment, .hljs-quote { color: #7D7A72; font-style: italic; }
.hljs-keyword, .hljs-selector-tag, .hljs-doctag, .hljs-template-tag { color: #FF6B3D; }
.hljs-string, .hljs-regexp, .hljs-addition, .hljs-meta .hljs-string { color: #A8C97F; }
.hljs-number, .hljs-literal, .hljs-symbol, .hljs-bullet, .hljs-variable.constant_ { color: #F2B866; }
.hljs-title, .hljs-title.function_, .hljs-title.class_, .hljs-section { color: #E5D4A8; }
.hljs-type, .hljs-built_in, .hljs-attr, .hljs-attribute, .hljs-property, .hljs-params { color: #8AB4D8; }
.hljs-meta, .hljs-meta .hljs-keyword { color: #D48A6A; }
.hljs-variable, .hljs-template-variable, .hljs-name, .hljs-tag { color: #EDEBE6; }
.hljs-deletion { color: #FF5F56; }
.hljs-emphasis { font-style: italic; }
.hljs-strong { font-weight: 600; }
.prose img { max-width: 100%; height: auto; display: block; margin: 1.8em auto; border: 1px solid var(--line); }
.prose table { width: 100%; border-collapse: collapse; font-size: 14px; overflow-x: auto; display: block; }
.prose th, .prose td { border: 1px solid var(--line); padding: 10px 14px; text-align: left; }
.prose th { background: var(--card); color: var(--fg); font-weight: 500; }
.mermaid-wrap {
  position: relative; margin: 1.8em 0; padding: 38px 20px 24px; background: var(--card); border: 1px solid var(--line);
  overflow-x: auto; cursor: zoom-in; transition: border-color var(--t1) var(--e-out);
}
.mermaid-wrap:hover { border-color: rgba(255, 79, 31, .45); }
.mermaid-wrap .mermaid { width: 100%; display: flex; justify-content: center; }
.mermaid-wrap .mermaid svg { width: 100%; max-width: 100%; height: auto; display: block; }
.mermaid-zoom-btn {
  position: absolute; top: 10px; right: 10px; z-index: 2;
  display: inline-flex; align-items: center; gap: 5px;
  padding: 4px 10px; border: 1px solid var(--line); background: rgba(12, 12, 11, .84);
  color: var(--muted); font-family: var(--f-mono); font-size: 11px; letter-spacing: .08em;
  transition: color var(--t1), border-color var(--t1);
}
.mermaid-wrap:hover .mermaid-zoom-btn, .mermaid-zoom-btn:hover { color: var(--fg); border-color: var(--accent); }

/* Mermaid Lightbox */
.m-lb {
  position: fixed; inset: 0; z-index: 200; background: rgba(12, 12, 11, .95); backdrop-filter: blur(6px);
  display: flex; flex-direction: column; opacity: 0; visibility: hidden; pointer-events: none; transition: opacity var(--t1) var(--e-out), visibility var(--t1);
}
.m-lb.open { opacity: 1; visibility: visible; pointer-events: auto; }
.m-lb-bar {
  display: flex; align-items: center; justify-content: space-between; gap: 12px;
  padding: 14px var(--pad); border-bottom: 1px solid var(--line); flex-shrink: 0;
}
.m-lb-tools { display: flex; align-items: center; gap: 8px; }
.m-lb-btn {
  height: 30px; min-width: 30px; padding: 0 10px; border: 1px solid var(--line); background: var(--card);
  color: var(--fg); font-family: var(--f-mono); font-size: 12px; display: inline-flex; align-items: center; justify-content: center;
  transition: border-color var(--t1), color var(--t1);
}
.m-lb-btn:hover { border-color: var(--accent); color: var(--accent); }
.m-lb-stage {
  flex: 1; overflow: hidden; position: relative; display: grid; place-items: center;
  cursor: grab; touch-action: none; padding: 24px;
}
.m-lb-stage.dragging { cursor: grabbing; }
.m-lb-canvas { transform-origin: center center; will-change: transform; display: flex; align-items: center; justify-content: center; }
.m-lb-canvas svg { max-width: none !important; height: auto; display: block; }

/* Tags & Prev/Next */
.post-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 48px; padding-top: 24px; border-top: 1px solid var(--line); }
.post-tags a { padding: 4px 11px; border: 1px solid var(--line); border-radius: 99px; font-family: var(--f-mono); font-size: 11px; color: var(--muted); }
.post-tags a:hover { border-color: var(--accent); color: var(--fg); }

.post-nav {
  margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--line);
  display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap;
}
.post-nav a { color: var(--muted); transition: color var(--t1); }
.post-nav a:hover { color: var(--accent); }

/* Unified Footer */
.foot { max-width: 1180px; margin: 0 auto; padding: 24px var(--pad) 38px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
.foot-links { display: flex; flex-wrap: wrap; gap: 20px; }
.foot-links a:hover { color: var(--accent); }

@media (max-width: 1024px) {
  .post-shell { grid-template-columns: minmax(0, 1fr); }
  .toc { display: none; }
}
@media (max-width: 860px) {
  .nav-mid { display: none; }
  .nav-burger { display: inline-flex; }
}
</style>
<?php $this->header('commentReply=&antiSpam='); ?>
</head>
<body>

<div id="scroll-progress" aria-hidden="true"></div>
<div class="grain" aria-hidden="true"></div>

<header class="nav">
  <a class="brand" href="<?php $this->options->siteUrl(); ?>"><i></i><?php echo htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8'); ?></a>
  <div class="nav-mid">
    <nav class="nav-links">
      <a href="<?php $this->options->siteUrl(); ?>"><?php echo $isEn ? 'Home' : '首页'; ?></a>
      <?php foreach ($navCategories as $cat): ?>
        <a href="<?php echo htmlspecialchars($cat['permalink'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></a>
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

<main class="post-shell no-toc" id="postShell">
  <aside class="toc" id="tocBox" hidden>
    <div class="toc-head mono"><?php echo $isEn ? 'CONTENTS' : '目录'; ?></div>
    <ol id="tocList"></ol>
  </aside>

  <article>
    <div class="post-meta mono">
      <span class="cat"><?php $this->category(', '); ?></span>
      <span><?php $this->date('Y.m.d'); ?></span>
      <span><?php \Typecho\Plugin::factory('Widget_Archive')->wordCount($this); ?></span>
    </div>

    <h1 class="post-title"><?php $this->title(); ?></h1>
    <div class="post-rule"></div>

    <?php if ($audioUrl !== ''): ?>
      <div class="post-audio" id="postAudio" data-src="<?php echo htmlspecialchars($audioUrl, ENT_QUOTES, 'UTF-8'); ?>">
        <button class="a-play" id="aPlay" type="button" aria-label="Play/Pause">
          <svg id="aIcPlay" width="14" height="14" viewBox="0 0 20 20" fill="currentColor"><path d="M6.3 2.84A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.27l9.34-5.89a1.5 1.5 0 000-2.54L6.3 2.84z"/></svg>
          <svg id="aIcPause" width="14" height="14" viewBox="0 0 20 20" fill="currentColor" style="display:none"><path d="M5 4h3.5v12H5V4zm6.5 0H15v12h-3.5V4z"/></svg>
        </button>
        <div class="a-bar" id="aBar"><div class="a-track"><div class="a-fill" id="aFill"></div></div></div>
        <span class="mono muted" id="aTime">--:-- / --:--</span>
      </div>
    <?php endif; ?>

    <?php if ($model3d !== ''): ?>
      <div class="model-box">
        <model-viewer src="<?php echo htmlspecialchars($model3d, ENT_QUOTES, 'UTF-8'); ?>" alt="3D Model" auto-rotate camera-controls style="width:100%;height:100%;"></model-viewer>
      </div>
    <?php endif; ?>

    <div class="prose" id="prose">
      <?php $this->content(); ?>
    </div>

    <?php if ($this->tags): ?>
      <div class="post-tags">
        <?php foreach ($this->tags as $tag): ?>
          <a href="<?php echo htmlspecialchars($tag['permalink'], ENT_QUOTES, 'UTF-8'); ?>"># <?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <nav class="post-nav mono">
      <div>← <?php $this->thePrev('%s', $isEn ? 'None' : '没有了'); ?></div>
      <div><?php $this->theNext('%s', $isEn ? 'None' : '没有了'); ?> →</div>
    </nav>
  </article>
</main>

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

<script>
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // Reading progress
  const prog = $('#scroll-progress');
  addEventListener('scroll', () => {
    const max = Math.max(1, document.documentElement.scrollHeight - innerHeight);
    prog.style.width = `${Math.min(100, Math.max(0, (scrollY / max) * 100))}%`;
  }, { passive: true });

  // Mobile drawer
  const mobDrawer = $('#mobDrawer'), mobOpen = $('#mobOpen'), mobClose = $('#mobClose');
  const setMob = (open) => {
    if (!mobDrawer) return;
    mobDrawer.classList.toggle('open', open);
    mobDrawer.setAttribute('aria-hidden', String(!open));
    mobDrawer.inert = !open;
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) mobClose?.focus();
    else mobOpen?.focus();
  };
  mobOpen?.addEventListener('click', () => setMob(true));
  mobClose?.addEventListener('click', () => setMob(false));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && mobDrawer?.classList.contains('open')) setMob(false); });

  // Lazy-load prose images
  $$('#prose img').forEach(img => { if (!img.hasAttribute('loading')) img.loading = 'lazy'; img.decoding = 'async'; });

  // Auto TOC
  const prose = $('#prose'), tocBox = $('#tocBox'), tocList = $('#tocList'), shell = $('#postShell');
  const heads = prose ? $$('h2, h3', prose) : [];
  if (heads.length >= 2) {
    shell.classList.remove('no-toc');
    tocBox.hidden = false;
    const links = heads.map((h, i) => {
      if (!h.id) h.id = 'sec-' + (i + 1);
      const li = document.createElement('li');
      const a = document.createElement('a');
      a.href = '#' + h.id; a.textContent = h.textContent.trim();
      if (h.tagName === 'H3') a.className = 'lv3';
      li.appendChild(a); tocList.appendChild(li);
      return { h, a };
    });
    const onScroll = () => {
      let cur = links[0];
      for (const item of links) if (item.h.getBoundingClientRect().top <= 120) cur = item;
      links.forEach(item => item.a.classList.toggle('is-active', item === cur));
    };
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }

  // Inline Audio Player (lazy load on play)
  const pa = $('#postAudio');
  if (pa) {
    const au = new Audio(); au.preload = 'none'; let loaded = false;
    const ensureSrc = () => { if (!loaded) { au.src = pa.dataset.src; loaded = true; } };
    const fmt = (s) => { if (!isFinite(s) || s < 0) return '--:--'; return `${String(Math.floor(s/60)).padStart(2,'0')}:${String(Math.floor(s%60)).padStart(2,'0')}`; };
    const sync = () => {
      const p = !au.paused;
      $('#aIcPlay').style.display = p ? 'none' : '';
      $('#aIcPause').style.display = p ? '' : 'none';
    };
    au.addEventListener('loadedmetadata', () => { $('#aTime').textContent = `00:00 / ${fmt(au.duration)}`; });
    au.addEventListener('timeupdate', () => {
      if (!au.duration) return;
      $('#aFill').style.width = `${(au.currentTime / au.duration) * 100}%`;
      $('#aTime').textContent = `${fmt(au.currentTime)} / ${fmt(au.duration)}`;
    });
    au.addEventListener('ended', sync);
    $('#aPlay').addEventListener('click', () => { ensureSrc(); au.paused ? au.play().catch(()=>{}) : au.pause(); sync(); });
    $('#aBar').addEventListener('click', (e) => {
      if (!au.duration) return;
      const rc = e.currentTarget.getBoundingClientRect();
      au.currentTime = Math.min(1, Math.max(0, (e.clientX - rc.left) / rc.width)) * au.duration;
    });
  }

  // Mermaid auto-render for flowchart/graph/sequenceDiagram code blocks
  const mermaidBlocks = prose ? $$('pre > code', prose).filter(c => {
    const cls = c.className || '';
    const txt = c.textContent.trim();
    return /mermaid/i.test(cls) || /^(flowchart|graph|sequenceDiagram|stateDiagram|classDiagram|erDiagram)\b/.test(txt);
  }) : [];
  if (mermaidBlocks.length) {
    const isEn = document.documentElement.dataset.lang === 'en';
    const lb = document.createElement('div');
    lb.className = 'm-lb';
    lb.setAttribute('aria-hidden', 'true');
    lb.inert = true;
    lb.innerHTML = `
      <div class="m-lb-bar">
        <span class="mono muted">${isEn ? 'DIAGRAM · SCROLL TO ZOOM · DRAG TO PAN' : '图表预览 · 滚轮缩放 · 拖拽平移'}</span>
        <div class="m-lb-tools">
          <button class="m-lb-btn" type="button" data-act="out" aria-label="Zoom out">−</button>
          <span class="mono muted" id="mLbPct" style="min-width:46px;text-align:center;">100%</span>
          <button class="m-lb-btn" type="button" data-act="in" aria-label="Zoom in">+</button>
          <button class="m-lb-btn" type="button" data-act="reset">${isEn ? 'RESET' : '重置'}</button>
          <button class="m-lb-btn" type="button" data-act="close" aria-label="Close">✕</button>
        </div>
      </div>
      <div class="m-lb-stage" id="mLbStage"><div class="m-lb-canvas" id="mLbCanvas"></div></div>`;
    document.body.appendChild(lb);

    const stage = $('#mLbStage', lb), canvas = $('#mLbCanvas', lb), pctEl = $('#mLbPct', lb);
    let scale = 1, tx = 0, ty = 0, dragging = false, sx = 0, sy = 0;
    const renderTf = () => {
      canvas.style.transform = `translate(${tx}px, ${ty}px) scale(${scale})`;
      pctEl.textContent = `${Math.round(scale * 100)}%`;
    };
    const setZoom = (next) => { scale = Math.min(4, Math.max(0.4, next)); renderTf(); };
    const closeLb = () => { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); lb.inert = true; document.body.style.overflow = ''; };
    const openLb = (svg) => {
      const clone = svg.cloneNode(true);
      const vb = clone.viewBox && clone.viewBox.baseVal && clone.viewBox.baseVal.width > 0
        ? clone.viewBox.baseVal : { width: svg.getBoundingClientRect().width || 900, height: svg.getBoundingClientRect().height || 600 };
      const maxW = innerWidth * 0.9, maxH = (innerHeight - 100) * 0.88;
      const ratio = Math.min(maxW / vb.width, maxH / vb.height);
      const baseW = Math.max(vb.width * Math.min(ratio, 1.8), Math.min(maxW, 640));
      const fitW = Math.min(baseW, maxH * (vb.width / Math.max(1, vb.height)));
      clone.removeAttribute('height');
      clone.setAttribute('width', String(Math.round(fitW)));
      clone.style.width = `${Math.round(fitW)}px`;
      clone.style.maxWidth = 'none';
      canvas.innerHTML = '';
      canvas.appendChild(clone);
      scale = 1; tx = 0; ty = 0; renderTf();
      lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false'); lb.inert = false; document.body.style.overflow = 'hidden';
    };

    lb.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-act]');
      if (btn) {
        const act = btn.dataset.act;
        if (act === 'in') setZoom(scale * 1.25);
        else if (act === 'out') setZoom(scale / 1.25);
        else if (act === 'reset') { scale = 1; tx = 0; ty = 0; renderTf(); }
        else if (act === 'close') closeLb();
      } else if (e.target === stage) closeLb();
    });
    stage.addEventListener('wheel', (e) => {
      e.preventDefault();
      setZoom(scale * (e.deltaY < 0 ? 1.15 : 1 / 1.15));
    }, { passive: false });
    stage.addEventListener('pointerdown', (e) => {
      if (e.button !== 0) return;
      dragging = true; sx = e.clientX - tx; sy = e.clientY - ty;
      stage.classList.add('dragging'); stage.setPointerCapture(e.pointerId);
    });
    stage.addEventListener('pointermove', (e) => {
      if (!dragging) return;
      tx = e.clientX - sx; ty = e.clientY - sy; renderTf();
    });
    const endDrag = () => { dragging = false; stage.classList.remove('dragging'); };
    stage.addEventListener('pointerup', endDrag);
    stage.addEventListener('pointercancel', endDrag);
    addEventListener('keydown', (e) => { if (e.key === 'Escape' && lb.classList.contains('open')) closeLb(); });

    const s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/mermaid@11/dist/mermaid.min.js';
    s.onload = () => {
      window.mermaid.initialize({
        startOnLoad: false, theme: 'dark',
        fontFamily: "'Geist', 'Noto Sans SC', system-ui, sans-serif",
        flowchart: { useMaxWidth: true, htmlLabels: true },
        sequence: {
          useMaxWidth: true, actorMargin: 40, messageMargin: 36,
          actorFontSize: 15, messageFontSize: 14, noteFontSize: 13
        },
        themeVariables: {
          darkMode: true, fontSize: '15px',
          background: '#141412', primaryColor: '#1C1C19',
          primaryTextColor: '#EDEBE6', primaryBorderColor: '#FF4F1F',
          lineColor: '#A6A29A', secondaryColor: '#141412', tertiaryColor: '#0C0C0B'
        }
      });
      const boxes = [];
      mermaidBlocks.forEach((code) => {
        const pre = code.parentElement;
        const box = document.createElement('div');
        box.className = 'mermaid-wrap';
        const btn = document.createElement('button');
        btn.type = 'button'; btn.className = 'mermaid-zoom-btn';
        btn.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35M11 8v6M8 11h6"/></svg><span>${isEn ? 'ZOOM' : '放大查看'}</span>`;
        const inner = document.createElement('div');
        inner.className = 'mermaid';
        inner.textContent = code.textContent.trim();
        box.appendChild(btn);
        box.appendChild(inner);
        pre.replaceWith(box);
        boxes.push(box);
      });
      window.mermaid.run({ querySelector: '.mermaid' }).then(() => {
        boxes.forEach((box) => {
          const svg = $('.mermaid svg', box);
          if (!svg) return;
          box.addEventListener('click', () => openLb(svg));
        });
      });
    };
    document.head.appendChild(s);
  }

  // Syntax Highlighting (local highlight.js, Signal Orange Industrial Dark) + Copy bar
  const mermaidSet = new Set(mermaidBlocks);
  const codeBlocks = prose ? $$('pre > code', prose).filter(c => !mermaidSet.has(c)) : [];
  if (codeBlocks.length) {
    const isEn = document.documentElement.dataset.lang === 'en';
    const wraps = codeBlocks.map((code) => {
      const pre = code.parentElement;
      const clsMatch = (code.className || '').match(/(?:lang|language)-([a-z0-9_+#-]+)/i);
      const langLabel = clsMatch ? clsMatch[1] : 'CODE';
      const wrap = document.createElement('div');
      wrap.className = 'code-wrap';
      const bar = document.createElement('div');
      bar.className = 'code-bar';
      const tag = document.createElement('span');
      tag.className = 'code-lang';
      tag.textContent = langLabel;
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'code-copy';
      btn.textContent = isEn ? 'COPY' : '复制';
      btn.addEventListener('click', () => {
        navigator.clipboard?.writeText(code.textContent || '').then(() => {
          btn.textContent = isEn ? 'COPIED' : '已复制';
          btn.classList.add('copied');
          setTimeout(() => { btn.textContent = isEn ? 'COPY' : '复制'; btn.classList.remove('copied'); }, 1600);
        });
      });
      bar.append(tag, btn);
      pre.parentNode.insertBefore(wrap, pre);
      wrap.append(bar, pre);
      return { code, tag, hasExplicitLang: Boolean(clsMatch) };
    });

    const hs = document.createElement('script');
    hs.src = '<?php $this->options->themeUrl('assets/vendor/highlight.min.js'); ?>';
    hs.onload = () => {
      if (!window.hljs) return;
      wraps.forEach(({ code, tag, hasExplicitLang }) => {
        window.hljs.highlightElement(code);
        if (!hasExplicitLang && code.result && code.result.language) {
          tag.textContent = code.result.language;
        }
      });
    };
    document.head.appendChild(hs);
  }
})();
</script>
<?php $this->footer(); ?>
</body>
</html>
