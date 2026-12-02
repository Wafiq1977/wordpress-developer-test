import fs from 'fs';
import path from 'path';
import engine from 'php-parser';

function lintPhp(filePath) {
  const parser = new engine({ parser: { extractDoc: false, php8: true }, ast: { withPositions: false } });
  const code = fs.readFileSync(filePath, 'utf8');
  try { parser.parseCode(code, filePath); return { ok: true }; }
  catch (e) { return { ok: false, error: String(e.message).slice(0, 300), line: e.lineNumber || '?' }; }
}

function walk(dir, files = []) {
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, e.name);
    if (e.isDirectory()) walk(p, files);
    else if (e.name.endsWith('.php')) files.push(p);
  }
  return files;
}

let fail = 0;
for (const f of walk(process.argv[2])) {
  const r = lintPhp(f);
  if (!r.ok) { fail++; console.log(`FAIL ${f}: line ${r.line}: ${r.error}`); }
  else console.log(`OK   ${f}`);
}
process.exit(fail ? 1 : 0);
