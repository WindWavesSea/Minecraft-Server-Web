<?php
$configData = @file_get_contents(__DIR__ . '/config.json');
$config = $configData === false ? null : json_decode($configData, true);
if (!is_array($config)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('网站配置加载失败，请联系管理员检查 config.json。');
}
header('Cache-Control: no-store');
$title = htmlspecialchars($config['title'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$description = htmlspecialchars($config['description'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $description ?>">
  <title><?= $title ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Noto+Sans+SC:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
  <link rel="stylesheet" href="blocks.css?v=<?= filemtime(__DIR__ . '/blocks.css') ?>">
  <style>[hidden] { display: none !important; } .config-loading body { visibility: hidden; }</style>
  <script>document.documentElement.classList.add('config-loading');</script>
  <script>window.siteConfig = <?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;</script>
</head>
<body>
  <header class="header">
    <a class="brand" href="#top" aria-label="方块纪元首页"><span class="brand-icon">✦</span><span>方块纪元<small>BLOCK ERA</small></span></a>
    <nav class="nav" aria-label="主导航"><a class="active" href="#top">首页</a><a href="#features">服务器特色</a><a href="#journey">开始游戏</a><a href="#community">社区</a></nav>
    <a class="nav-button" href="#journey">加入服务器 <span>↗</span></a>
    <button class="menu-button" aria-label="打开菜单" aria-expanded="false">☰</button>
  </header>

  <main id="top">
    <section class="hero">
      <div class="hero-shade"></div>
      <div class="hero-content wrap">
        <div class="eyebrow"><span class="pulse"></span> 一个值得停留的 Minecraft 世界</div>
        <h1>你的故事，<br><em>从这里开始。</em></h1>
        <p>在熟悉的方块世界里，遇见新的朋友。<br>一起探索、建造，创造属于我们的无限可能。</p>
        <div class="hero-actions"><a class="button primary" href="#journey">开始你的冒险 <span>↗</span></a><a class="button glass" href="#features"><span class="play">▶</span> 探索服务器</a></div>
      </div>
      <div class="hero-bottom wrap"><div class="scroll-hint"><span></span> 向下探索</div><div class="hero-coordinate">EST. 2024 &nbsp; / &nbsp; A WORLD FOR EVERYONE</div></div>
      <div class="hero-label"><span>01 / 03</span><div class="label-lines"><i></i><i></i><i></i></div><small>YOUR NEXT<br>ADVENTURE</small></div>
    </section>

    <section class="server-bar wrap" aria-label="服务器地址">
      <div class="server-title"><span class="server-icon">✳</span><div><strong>准备好加入了吗？</strong><small>复制服务器地址，开启你的旅程</small></div></div>
      <div class="server-address"><span><i></i> JAVA 版服务器地址</span><strong>play.blockera.cn</strong></div>
      <button class="copy-button" data-copy="play.blockera.cn">复制地址 <span>⧉</span></button>
    </section>

    <section class="features section wrap" id="features">
      <div class="section-heading"><div><div class="section-kicker"><span></span> WHY BLOCK ERA</div><h2>不止是一个服务器，<br><em>更是你的另一个世界。</em></h2></div><p>无论你是热衷探索的冒险家，还是天马行空的建筑师，这里总有属于你的一片天地。</p></div>
      <div class="feature-grid">
        <article class="feature-card card-survival"><div class="card-top"><span>01 / EXPLORE</span><span>↗</span></div><div class="card-content"><div class="card-icon">⌁</div><h3>自由生存</h3><p>从一块木头开始，在广阔天地中书写你的生存故事。</p><span class="card-tag">原汁原味 · 无限探索</span></div></article>
        <article class="feature-card card-build"><div class="card-top"><span>02 / CREATE</span><span>↗</span></div><div class="card-content"><div class="card-icon">◇</div><h3>尽情创造</h3><p>将脑海中的奇思妙想，一方一块变成真实的风景。</p><span class="card-tag">自由建造 · 分享灵感</span></div></article>
        <article class="feature-card card-friends"><div class="card-top"><span>03 / CONNECT</span><span>↗</span></div><div class="card-content"><div class="card-icon">✳</div><h3>温暖社区</h3><p>遇见志同道合的伙伴，一起留下值得珍藏的回忆。</p><span class="card-tag">友好氛围 · 一起冒险</span></div></article>
      </div>
    </section>

    <section class="journey" id="journey"><div class="wrap journey-inner"><div><div class="section-kicker light"><span></span> YOUR JOURNEY STARTS HERE</div><h2>只差一步，<br>就能抵达<span>新世界。</span></h2><p>带上你的好奇心，剩下的交给这个世界。<br>无论什么时候出发，我们都在这里等你。</p><button class="button primary journey-copy" data-copy="play.blockera.cn">复制服务器地址 <span>⧉</span></button></div><div class="steps"><div><b>01</b><span><strong>启动 Minecraft</strong><small>打开 Java 版游戏客户端</small></span><i>↗</i></div><div><b>02</b><span><strong>添加服务器</strong><small>在多人游戏中输入服务器地址</small></span><i>↗</i></div><div><b>03</b><span><strong>开始你的冒险</strong><small>加入世界，创造属于你的故事</small></span><i>↗</i></div></div></div></section>
    <section class="community wrap" id="community"><div><div class="section-kicker"><span></span> BETTER TOGETHER</div><h2>好玩的世界，<em>要一起玩。</em></h2><p>叫上朋友，一起在方块纪元留下属于你们的足迹。</p></div><a class="button dark qq-join" id="join-qq" href="#community" target="_blank" rel="noopener noreferrer">加入 QQ 群 <span>↗</span></a></section>
  </main>
  <footer><div class="wrap footer-inner"><a class="brand footer-brand" href="#top"><span class="brand-icon">✦</span><span>方块纪元<small>BLOCK ERA</small></span></a><p>由热爱方块世界的人们，用心创造。<br><span>© 2024–2026 BLOCK ERA. NOT AN OFFICIAL MINECRAFT SERVICE.</span></p><a href="#top">回到顶部 ↑</a></div></footer>
  <div class="toast" role="status" aria-live="polite"></div>
  <script src="script.js?v=<?= filemtime(__DIR__ . '/script.js') ?>"></script>
</body>
</html>
