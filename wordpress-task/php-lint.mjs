import fs from 'fs';
import path from 'path';
import engine from 'php-parser';

export function lintPhp(filePath) {
  const parser = new engine({
    parser: { extractDoc: false, php8: true },
    ast: { withPositions: false },
  });
  const code = fs.readFileSync(filePath, 'utf8');
  try {
    parser.parseCode(code, filePath);
    return { ok: true };
  } catch (e) {
    return { ok: false, error: String(e.message).slice(0, 300), line: e.lineNumber || '?' };
  }
}

if (process.argv[2]) {
  const r = lintPhp(process.argv[2]);
  console.log(process.argv[2], r.ok ? 'OK' : `SYNTAX ERROR line ${r.line}: ${r.error}`);
  process.exit(r.ok ? 0 : 1);
}
