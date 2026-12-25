const menuButton = document.querySelector('.menu-button');
const nav = document.querySelector('.nav');
menuButton.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  menuButton.setAttribute('aria-expanded', String(open));
  menuButton.setAttribute('aria-label', open ? '关闭菜单' : '打开菜单');
  menuButton.textContent = open ? '×' : '☰';
});
nav.addEventListener('click', event => {
  if (event.target.closest('a')) {
    nav.classList.remove('open');
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', '打开菜单');
    menuButton.textContent = '☰';
  }
});

const toast = document.querySelector('.toast');
let toastTimer;
function notify(message) {
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
}

const qqJoin = document.querySelector('#join-qq');
qqJoin.hidden = true;
async function copyAddress(value) {
  if (navigator.clipboard && window.isSecureContext) {
    try {
      await navigator.clipboard.writeText(value);
      return true;
    } catch {
      // 部分浏览器拒绝剪贴板权限，继续尝试兼容方案。
    }
  }
  const input = document.createElement('textarea');
  input.value = value;
  input.setAttribute('readonly', '');
  input.style.position = 'fixed';
  input.style.left = '-9999px';
  document.body.appendChild(input);
  input.select();
  let copied = false;
  try { copied = document.execCommand('copy'); } catch {}
  input.remove();
  return copied;
}
document.querySelectorAll('[data-copy]').forEach(button => {
  button.disabled = true;
  button.addEventListener('click', async () => {
    if (await copyAddress(button.dataset.copy)) {
      notify('服务器地址已复制，游戏中见！');
    } else {
      notify(`浏览器未允许复制，请手动复制：${button.dataset.copy}`);
    }
  });
});
document.querySelector('.server-address strong').textContent = '正在加载配置…';

try {
  const config = window.siteConfig;
  if (!config || typeof config !== 'object') throw new Error('配置加载失败');
  document.title = config.title;
  if (config.logo) {
    try {
      const logo = new URL(config.logo, document.baseURI);
      if (['http:', 'https:'].includes(logo.protocol)) {
        document.querySelectorAll('.brand-icon').forEach(element => {
          const image = document.createElement('img');
          image.src = logo.href;
          image.alt = '';
          image.className = 'brand-logo';
          image.addEventListener('error', () => { element.textContent = '✦'; });
          element.replaceChildren(image);
        });
      }
    } catch { /* 无效地址时保留默认图标。 */ }
  }
  if (config.favicon) {
    try {
      const icon = new URL(config.favicon, document.baseURI);
      if (['http:', 'https:'].includes(icon.protocol)) {
        let link = document.querySelector('link[rel="icon"]');
        if (!link) {
          link = document.createElement('link');
          link.rel = 'icon';
          document.head.appendChild(link);
        }
        link.href = icon.href;
      }
    } catch { /* 无效地址时保留浏览器默认图标。 */ }
  }
  document.querySelector('meta[name="description"]').content = config.description;
  if (config.backgroundImage) {
    try {
      const image = new URL(config.backgroundImage, document.baseURI);
      if (['http:', 'https:'].includes(image.protocol)) {
        const background = `url(${JSON.stringify(image.href)})`;
        document.querySelector('.hero').style.backgroundImage = background;
      }
    } catch { /* 无效地址时使用默认背景。 */ }
  }
  for (const [key, selector] of Object.entries({survival: '.card-survival', build: '.card-build', friends: '.card-friends'})) {
    const path = config.featureImages && config.featureImages[key];
    if (!path) continue;
    try {
      const image = new URL(path, document.baseURI);
      if (['http:', 'https:'].includes(image.protocol)) {
        document.querySelector(selector).style.backgroundImage = `linear-gradient(0deg, rgba(20,38,25,.93), rgba(25,40,30,.15)), url(${JSON.stringify(image.href)})`;
      }
    } catch { /* 无效地址时使用默认背景。 */ }
  }
  // 配置的文案只作为文本插入，不作为 HTML 执行。
  for (const [selector, text] of Object.entries(config.text || {})) {
    document.querySelectorAll(selector).forEach(element => { element.textContent = text; });
  }
  document.querySelector('.server-address strong').textContent = config.serverAddress;
  document.querySelectorAll('[data-copy]').forEach(button => {
    button.dataset.copy = config.serverAddress;
    button.disabled = !config.serverAddress;
  });
  if (config.qqGroupUrl) {
    const url = new URL(config.qqGroupUrl);
    if (['http:', 'https:'].includes(url.protocol)) {
      qqJoin.href = url.href;
      qqJoin.hidden = false;
    }
  }
} catch (error) {
  document.querySelector('.server-address strong').textContent = '配置加载失败';
  notify('配置加载失败，请联系服务器管理员。');
} finally {
  document.documentElement.classList.remove('config-loading');
}
