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

let html = await get(`${site}/`);
if (!html.includes('data-hero')) throw new Error('This is not the home page.');
if (html.includes('wpadminbar')) throw new Error('The admin bar is showing.');

const demoScript = `<script>
document.querySelector('.mz-form').addEventListener('submit', (event) => {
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

html = html
  // WordPress extras that mean nothing without a server
  .replace(/<link rel='dns-prefetch'[^>]*>\n?/g, '')
  .replace(/<link rel="(https:\/\/api\.w\.org\/|EditURI)"[^>]*>\n?/g, '')
  .replace(/<meta name="generator"[^>]*>\n?/g, '')
  .replace(/<style id="wp-emoji-styles-inline-css">[\s\S]*?<\/style>\n?/g, '')
  .replace(/<script id="wp-emoji-settings"[\s\S]*?<\/script>\n?/g, '')
  .replace(/<script type="module">[\s\S]*?wp-emoji[\s\S]*?<\/script>\n?/g, '')
  // the request form cannot send from a static page
  .replace(/ method="post" action="[^"]*admin-post\.php"/, ' novalidate')
  .replace(/\s*<input type="hidden"[^>]*>/g, '')
  // local addresses become relative
  .replaceAll(`${site}/wp-content/themes/mansoob/`, '')
  .replace(/(assets\/[^"'?]+)\?ver=[\d.]+/g, '$1')
  .replaceAll(`${site}/#`, '#')
  .replaceAll(`${site}/`, './')
  .replace('Seyofi Intelligent Core. All Rights Reserved.</span></p>',
    `Seyofi Intelligent Core. All Rights Reserved.</span></p>\n\t\t<p>معاينة ثابتة لقالب WordPress. <a href="${repo}">الشيفرة وتجربة لوحة التحكم على GitHub</a></p>`)
  .replace('</body>', `${demoScript}</body>`);

if (/127\.0\.0\.1|localhost|wp-admin|nonce/.test(html)) throw new Error('A local address or form token is left in the page.');

const docs = path.join(root, 'docs');
fs.rmSync(docs, { recursive: true, force: true });
fs.mkdirSync(docs, { recursive: true });
fs.cpSync(path.join(root, 'theme', 'mansoob', 'assets'), path.join(docs, 'assets'), { recursive: true });
fs.writeFileSync(path.join(docs, 'index.html'), html);
fs.writeFileSync(path.join(docs, '.nojekyll'), '');
console.log('docs/index.html', Math.round(html.length / 1024), 'KB');
