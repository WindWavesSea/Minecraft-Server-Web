# Minecraft 服务器官网

一个通过配置文件自定义内容的服务器官网。使用 PHP 运行，不需要数据库。

## 环境要求

- PHP 7.4 或更高版本
- Nginx、Apache 或其他支持 PHP 的 Web 服务器
- 推荐启用 HTTPS，确保复制按钮在更多浏览器中正常工作

## 宝塔部署

1. 在宝塔软件商店安装 Nginx（或 Apache）和 PHP。
2. 在「网站」中添加站点，选择安装好的 PHP 版本，数据库选择不创建。
3. 将项目文件上传到站点根目录，确保 `index.php` 和 `config.json` 直接位于该目录中，不要多嵌套一层文件夹。
4. 在站点设置中确认默认文档包含 `index.php`；如果默认的 `index.html` 优先显示，可调整默认文档顺序。
5. 修改 `config.json`，保存后访问网站。建议在宝塔中为域名申请并启用 HTTPS。

本网站**不需要反向代理**。Nginx 直接提供静态文件，并通过 PHP-FPM 运行 PHP。不要直接双击打开 `index.php`。

### 本地预览

在安装了 PHP 的电脑上，在项目目录执行：

```bash
php -S 127.0.0.1:8000
```

打开 <http://127.0.0.1:8000>。PHP 内置服务器仅适合本地开发，不建议直接用于生产环境。

## 修改网站内容

使用宝塔文件管理器或文本编辑器打开站点目录里的 `config.json`。保存后刷新网页即可生效，无需重启服务；所有访客看到的是同一份配置。首页由 PHP 读取并嵌入配置，页面内容应用完成前会暂时隐藏，避免显示示例内容；请确保浏览器允许 JavaScript。

> 配置内容会通过网站接口公开，不要在配置中填写密码、令牌等敏感信息。当前没有在线管理后台，需要直接编辑文件。

### 基本设置

| 配置项 | 用途 | 示例 |
| --- | --- | --- |
| `title` | 浏览器标签页标题 | `"我的服务器官网"` |
| `description` | 网站描述 | `"欢迎来到我的世界服务器"` |
| `favicon` | 浏览器标签页图标 | `"images/favicon.png"` |
| `logo` | 页头和页脚的 Logo | `"images/logo.png"` |
| `serverAddress` | 显示和复制的服务器地址 | `"mc.example.com:25565"` |
| `qqGroupUrl` | QQ 群邀请链接 | `"https://qm.qq.com/你的邀请链接"` |

`qqGroupUrl` 留空时隐藏加群按钮。`favicon` 留空时使用浏览器默认图标；`logo` 留空或加载失败时使用默认图标。图片可填写网站内相对路径或完整的 HTTPS 链接。图标更新后如仍显示旧图，请尝试强制刷新或清除浏览器缓存。

### 设置图片

将图片上传到站点目录，例如 `images` 文件夹，再修改相应路径：

```json
"backgroundImage": "images/background.png",
"featureImages": {
  "survival": "images/feature-survival.png",
  "build": "images/feature-build.png",
  "friends": "images/feature-friends.png"
}
```

- `backgroundImage`：首页大图。
- `survival`：自由生存卡片。
- `build`：尽情创造卡片。
- `friends`：温暖社区卡片。

图片也可使用完整的 HTTPS 链接；留空时使用默认方块背景。示例是配置文件中的片段，修改时请保留文件中其他设置，并注意 JSON 的逗号和双引号。

### 修改文案

在 `config.json` 的 `text` 部分修改对应文字，例如：

```json
".card-survival h3": "特色生存",
".card-survival p": "和朋友一起探索世界。"
```

左侧是页面元素的 CSS 选择器，右侧是要显示的纯文本。可按需增加选择器；修改时注意不要删除相邻项目之间的逗号。

## 常见问题

### 打开网站出现 502

在宝塔中确认站点选择的 PHP 版本已经安装且正在运行。如果开启了反向代理，先禁用不需要的代理。仍有问题时，查看站点的 Nginx 错误日志，检查 PHP-FPM 连接地址和服务状态。

### 网站显示“配置加载失败”

确认通过 PHP 服务器访问网站，`config.php` 和 `config.json` 位于站点目录，且 PHP 能读取配置文件。检查 JSON 语法：字符串使用英文双引号，最后一项后不能多写逗号。

### 点击复制没有反应

建议启用 HTTPS。网站在非 HTTPS 环境会尝试兼容复制，但仍可能受浏览器限制；复制失败时会提示手动复制。

## Nginx 配置模板

`nginx.conf.example` 可供自行配置 Nginx 时参考。使用前替换域名、站点目录和 PHP-FPM 地址。宝塔站点配置已有 `server` 块时，不要再嵌套一个，并保留宝塔的 SSL 和证书验证配置。修改后先测试 Nginx 配置，再重载服务。
