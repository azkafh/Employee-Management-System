import re
from pathlib import Path

PATTERN = re.compile(
    r'[ \t]*<div class="ml-auto text-right">\s*<nav aria-label="breadcrumb">.*?</nav>\s*</div>[ \t]*\n',
    re.S,
)

for path in sorted(Path('resources/views/admin').rglob('*.blade.php')):
    src = path.read_text(encoding='utf-8')
    out, n = PATTERN.subn('', src)
    if n:
        path.write_text(out, encoding='utf-8')
        print('OK', path)
    