// Builds docs/ (the static GitHub Pages preview) from the running local WordPress.
// Usage: node dev/serve.mjs   then, in a second terminal:   node dev/build-demo.mjs
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const site = `http://127.0.0.1:${process.env.PORT || '4340'}`;
const repo = 'https://github.com/seyofi/seyofi-mansoob-wordpress';

// A visitor without cookies: Playground signs its first request in and redirects once.
const jar = new Map();
async function get(url) {
  for (let hop = 0; hop < 5; hop++) {
    const response = await fetch(url, { redirect: 'manual', headers: { cookie: [...jar].map((c) => c.join('=')).join('; ') } });
    for (const line of response.headers.getSetCookie()) {
      const [name, ...value] = line.split(';')[0].split('=');
      jar.set(name, value.join('='));
    }
    if (response.status < 300 || response.status >= 400) return response.text();
    url = new URL(response.headers.get('location'), url).href;
  }
  throw new Error('Too many redirects');
}

const demoScript = `<script>
document.querySelector('.mz-form')?.addEventListener('submit', (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  let note = form.querySelector('[role="status"]');
  if (!note) {
    note = Object.assign(document.createElement('p'), { className: 'notice-ok mz-wide' });
    note.setAttribute('role', 'status');
    form.prepend(note);
  }
  note.textContent = 'هذه معاينة ثابتة: لم يُرسل شيء ولم يُحفظ. في موقع WordPress يصل الطلب إلى لوحة التحكم.';
  note.scrollIntoView({ block: 'center' });
});
</script>
`;

const { projects } = JSON.parse(fs.readFileSync(path.join(root, 'theme', 'mansoob', 'data', 'seed.json'), 'utf8'));
const pages = ['', 'services/', 'projects/', ...projects.map((p) => `projects/${p.slug}/`), 'process/', 'about/', 'contact/', 'privacy/', 'terms/'];
const published = '/seyofi-mansoob-wordpress/'; // where GitHub Pages serves the preview

/** One rendered page made static; `up` leads from it back to the preview's root. */
function still(html, up) {
  html = html
    // WordPress extras that mean nothing without a server
    .replace(/<link rel=(["'])(dns-prefetch|canonical|shortlink|alternate|https:\/\/api\.w\.org\/|EditURI)\1[^>]*>\n?/g, '')
    .replace(/<meta name="generator"[^>]*>\n?/g, '')
    .replace(/<style id="wp-emoji-styles-inline-css">[\s\S]*?<\/style>\n?/g, '')
    .replace(/<script type="speculationrules">[\s\S]*?<\/script>\n?/g, '')
    .replace(/<script id="wp-emoji-settings"[\s\S]*?<\/script>\n?/g, '')
    .replace(/<script type="module">[\s\S]*?wp-emoji[\s\S]*?<\/script>\n?/g, '')
    // the request form cannot send from a static page
    .replace(/ method="post" action="[^"]*admin-post\.php"/, ' novalidate')
    .replace(/\s*<input type="hidden"[^>]*>/g, '')
    // local addresses become relative
    .replaceAll(`${site}/wp-content/themes/mansoob/`, up)
    .replace(/(assets\/[^"'?]+)\?ver=[\d.]+/g, '$1')
    .replaceAll(`${site}/#`, `${up}#`)
    .replaceAll(`${site}/`, up || './')
    .replace('Seyofi Intelligent Core. All Rights Reserved.</span></p>',
      `Seyofi Intelligent Core. All Rights Reserved.</span></p>\n\t\t<p>معاينة ثابتة لقالب WordPress. <a href="${repo}">الشيفرة وتجربة لوحة التحكم على GitHub</a></p>`)
    .replace('</body>', `${demoScript}</body>`);
  if (/127\.0\.0\.1|localhost|wp-admin|nonce/.test(html)) throw new Error('A local address or form token is left in a page.');
  return html;
}

const docs = path.join(root, 'docs');
const built = [];
for (const page of [...pages, '404']) {
  const html = await get(`${site}/${page === '404' ? 'nothing-here/' : page}`);
  if (!html.includes('mz-header')) throw new Error(`Not a page of the theme: /${page}`);
  if (html.includes('wpadminbar')) throw new Error('The admin bar is showing.');
  if (page === '404') built.push(['404.html', still(html, published)]);
  else built.push([`${page}index.html`, still(html, '../'.repeat(page.split('/').length - 1))]);
}

fs.rmSync(docs, { recursive: true, force: true });
fs.cpSync(path.join(root, 'theme', 'mansoob', 'assets'), path.join(docs, 'assets'), { recursive: true });
for (const [file, html] of built) {
  fs.mkdirSync(path.dirname(path.join(docs, file)), { recursive: true });
  fs.writeFileSync(path.join(docs, file), html);
}
fs.writeFileSync(path.join(docs, '.nojekyll'), '');
console.log(built.length, 'pages in docs/');
