// Local WordPress for the theme (PHP in WebAssembly). The site is rebuilt on every start.
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const at = (...parts) => path.join(root, ...parts);
const port = process.env.PORT || '4340';

const args = [
  at('node_modules', '@wp-playground', 'cli', 'wp-playground.js'), 'server',
  '--port', port, '--wp', '7.1.5', '--php', '8.3', '--login',
  '--mount-dir', at('theme', 'mansoob'), '/wordpress/wp-content/themes/mansoob',
  '--mount-dir', at('plugin', 'mansoob-core'), '/wordpress/wp-content/plugins/mansoob-core',
  '--mount-dir', at('dev'), '/mansoob-dev',
  '--blueprint', at('dev', 'blueprint.json'),
];
spawn(process.execPath, args, { stdio: 'inherit', cwd: root }).on('exit', (code) => process.exit(code ?? 0));
