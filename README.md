# Cozy Home Storefront — 温馨家居风 WordPress 独立主题 & 三语插件

一套面向家居小物、礼品与生活方式独立站的 **WordPress 通用独立块主题（v2.1.0）**，以及配套的 **轻量三语切换独立插件（英文 EN / 西班牙语 ES / 简体中文）**。

![Cozy Home Storefront 主题预览](theme/cindynow-cozy/screenshot.png)

---

## 核心特性

### 1. 通用独立块主题（`theme/cindynow-cozy/`）
- **100% 独立运行，无需父主题**：可直接上传安装到任意 WordPress 6.4+ 站点并一键启用。
- **温馨暖调设计系统**：内置暖奶油、燕麦、陶土橘、胡桃棕、鼠尾草绿配色方案，以及 `Fraunces` + `Plus Jakarta Sans` 字体排版。
- **开箱即用的完整首页与 10 个区块样板**：内置首屏海报、四项信任保障条、四格分类展示（含母婴好物）、3 列示范商品卡片（含宽口径奶瓶保温防摔套）、精选商品区、品牌故事、常见问题折叠（FAQ）、底部行动号召横幅与四栏动态页脚，并自带无水印高清示范配图。
- **深度适配 WooCommerce**：平衡 3 列商品网格、迷你购物车抽屉、购物车/结账页暖调美化、商品相册放大镜/灯箱/轮播，以及后台可视化自定义的 **商品买家保障条**；未安装 WooCommerce 时也会自动展示友好的引导卡片，绝不报错或露出乱码。
- **完整整站页面模板**：涵盖首页（`home`）、文章列表（`index`）、单篇文章（`single`）、标准页面（`page`）、全宽无标题页（`page-no-title`）、分类归档（`archive`）、搜索结果（`search`）与 404 页面。

### 2. 轻量三语独立插件（`plugins/cindynow-multilang/`）
- **三语自由切换，不影响后台语言**：访客可在 **英文（EN）/ 西班牙语（ES）/ 简体中文（中文）** 之间自由切换，管理员后台始终保持你自己的语言不受影响。
- **同一商品共用一份库存**：无需把商品复制多份，不拖慢网站、库存永不冲突。
- **兼容任意 WordPress 主题**：有 WooCommerce 迷你购物车时自动排在购物车旁；没有时自动在页面右下角显示悬浮地球仪按钮，也支持用短代码 `[cindynow_lang_switcher]` 任意摆放。
- **零代码后台管理翻译**：
  - 编辑任意 **商品 / 页面 / 文章** 时，编辑器下方自带“多语言翻译（西班牙语 / 简体中文）”输入框；
  - 后台 **设置 → 多语言翻译** 内置“自定义短语对照表”，修改公告栏、页脚或换到其他主题时，填词保存即可实时生效。

---

## 目录结构

```text
.
├── theme/
│   └── cindynow-cozy/              # Cozy Home Storefront 独立块主题源码（v2.1.0）
│       ├── screenshot.png          # 1200×900 主题封面预览图
│       ├── style.css               # 整站及 WooCommerce / 移动端样式
│       ├── theme.json              # 全局配色、字号阶梯、字体与模板注册
│       ├── functions.php           # 主题初始化、区块样板分类、Customizer 保障设置与短代码
│       ├── parts/                  # 通用页头（header.html）与动态页脚（footer.html）
│       ├── templates/              # home / index / page / page-no-title / single / archive / search / 404
│       ├── patterns/               # 10 个可复用可视化区块样板（含宽口径奶瓶保温防摔套示范商品区）
│       ├── assets/images/          # 内置示范高清配图
│       └── readme.txt              # WordPress 标准主题说明文档
└── plugins/
    └── cindynow-multilang/         # Cozy Multi-Language 通用三语插件源码（v2.1.0）
        ├── cindynow-multilang.php  # 插件主程序与后台自定义短语设置页
        ├── includes/translations.php # 内置三语词典（已完整对齐独立主题 v2.1.0）
        ├── assets/switcher.css     # 地球仪语言切换器样式
        └── readme.txt              # WordPress 标准插件说明文档
```

---

## 快速安装指南（不用懂代码）

### 第一步：安装独立主题
1. 从本仓库右侧 **Releases** 下载 `cindynow-cozy.zip`（或将 `theme/cindynow-cozy/` 文件夹压缩为 `.zip`，确保解压顶层为 `cindynow-cozy/`）。
2. 登录你的 WordPress 后台，进入 **外观 → 主题 → 添加新主题 → 上传主题**，上传并点击 **启用**。
3. （可选）在 **插件 → 安装新插件** 中搜索安装免费的 **WooCommerce** 插件即可开启完整商城与结账功能。

### 第二步：安装三语多语言插件（可选）
1. 从 **Releases** 下载 `cindynow-multilang.zip`（或将 `plugins/cindynow-multilang/` 文件夹压缩为 `.zip`）。
2. 在 WordPress 后台进入 **插件 → 安装新插件 → 上传插件**，上传并点击 **启用**。

---

## 日常可视化自定义（全后台操作）

- **修改首页、公告栏、导航栏与页脚**：进入 **外观 → 编辑器**，直接点击任意文字或图片即可替换；编辑页面时点 `+` 号 → **样板 → Cozy Home Storefront** 可一键插入主题模块。
- **修改商品详情页“买家保障提示”**：进入 **外观 → 自定义 → Storefront Product Perks**，可自由开关或修改 3 条保障文字。
- **上架/管理商品与订单**：安装 WooCommerce 后，在 **产品 → 所有产品** 上架商品，在 **WooCommerce → 订单** 查看订单。
- **自定义三语翻译**：
  - 单个商品/页面/文章：编辑页下方直接填写“西班牙语 / 简体中文”输入框；
  - 公共短语/公告栏/第三方主题文案：进入 **设置 → 多语言翻译**，在对照表中添加保存即可。

---

## 许可协议

本项目主题与插件源码均采用 **GNU General Public License v2.0 or later（GPLv2+）** 协议开源。
