# CYNICISM — Signal Orange Industrial Theme for Typecho

一款工业机能风（Teenage Engineering / Vercel 风格）的 Typecho 个人博客与作品展示主题。暖黑底 `#0C0C0B` + 纸白 `#EDEBE6` + 信号橙 `#FF4F1F`，零构建、纯原生 Web API，内置真实 UART 115200 8N1 串口波形、代码语法高亮、Mermaid 缩放灯箱、音频试听播放器与浏览器硬件工具箱。

- **在线演示**：[https://cynicism.me/](https://cynicism.me/)
- **适用环境**：Typecho 1.2 / 1.3+，PHP 7.4 / 8.x

![Theme Preview](screenshot.png)

## 特性一览

- **工业机能视觉系统**：统一缓动曲线、纸感 SVG 噪点、原生 `@view-transition` 跨页过渡、`document.startViewTransition` 卡片/列表切换、底部悬浮 Dock 分类 FLIP 过滤动画。
- **真实 UART 协议波形**：首屏底部 Canvas 按标准 UART `115200 8N1`（起始位 0 + 8-bit LSB-first + 停止位 1）实时编码并解码自定义字符串，滚动加速联动波特流。
- **阅读体验与工程支持**：
  - 文章页自动生成左侧吸顶目录（TOC）与阅读进度条。
  - **自托管代码语法高亮**：内置 `highlight.js`（信号橙工业暗色配色）+ 顶栏语言标签与一键复制，零外部 CDN 阻塞。
  - **Mermaid 图表灯箱**：自动识别 `mermaid` 代码块，支持滚轮缩放、拖拽平移与键盘 `Esc` 关闭。
  - **按需 3D 模型预览**：填写 `model3d` 自定义字段即可加载 `.glb / .gltf` 交互预览。
- **音频 / Beat Store 专页**：在指定分类（默认 `music`）填写 `audio` 自定义字段，自动生成带吸底迷你播放器的音频试听列表（按需加载，不预拉大文件）。
- **内置在线硬件工具箱 (`tools.html`)**：
  - WebSerial / WebSocket 双通道串口调试终端（支持 UTF-8 / GBK / ASCII / HEX / Base64 实时重解码）。
  - 本地图片压缩/格式转换（WebP / PNG / JPEG）与 JSON / CSV / Base64 互转。
  - 物联网报文与 CRC 校验台（Modbus CRC16、CCITT、CRC8、CRC32、IEEE-754 浮点与 16-bit 位域点击器）。
  - 矢量二维码与 Wi-Fi 配网码生成器（自托管 `qrcode-generator`）。
- **性能与可访问性**：
  - 字体异步非阻塞加载，核心 JS（`Lenis`、`highlight.js`、`qrcode-generator`）全部本地自托管，中国大陆访问无白屏阻塞。
  - rAF 循环读写分离、闲时自动降载、完整支持 `prefers-reduced-motion` 与隐藏抽屉 `inert` 键盘无障碍。
  - 内置中英双语自动切换（`?lang=zh|en` + Cookie + `Vary: Cookie`）。

## 安装方法

1. 下载本仓库或最新 Release 压缩包，将文件夹重命名为 `cynicism`。
2. 上传到 Typecho 站点的 `usr/themes/cynicism` 目录。
3. 登录 Typecho 后台，进入 **控制台 → 外观**，启用 **CYNICISM** 主题。
4. 点击 **设置外观**，按需修改品牌名、Logo、首屏标题、UART 波形文本、联系邮箱、备案号与页脚外链。

## 文章自定义字段

启用主题后，撰写文章页底部会自动显示三个自定义字段：

| 字段名 | 说明 |
| :--- | :--- |
| `audio` | 音频直链（建议压缩为 192k MP3 / M4A / Opus），填入后在文章页和音频分类页显示播放器 |
| `sticky` | 在音频分类中设为「是」且不填 `audio` 时，显示为伴奏专页顶部授权声明卡片 |
| `model3d` | `.glb` / `.gltf` 模型直链，填入后在文章页顶部自动渲染交互式 3D 预览 |

## 目录结构

```text
cynicism/
├── index.php           # 首页（Hero + UART 波形 + 笔记网格 + 伴奏区 + About + Stack + 工具入口）
├── post.php            # 文章阅读页（左侧 TOC + 代码高亮 + Mermaid 灯箱 + 音频/3D 支持）
├── archive.php         # 分类 / 标签 / 搜索归档 + 音频专页（Beat Store）
├── functions.php       # 后台主题配置面板 & 文章自定义字段注册
├── tools.html          # 浏览器硬件工具箱（串口助手 / 文件转换 / CRC / 二维码）
├── screenshot.png      # 后台外观预览图
└── assets/
    ├── favicon.svg
    └── vendor/
        ├── highlight.min.js
        ├── lenis.min.js
        └── qrcode.min.js
```

## 开源协议

本项目基于 [MIT License](LICENSE) 开源，欢迎自由修改与二次开发。
