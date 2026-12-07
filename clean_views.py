import re
from pathlib import Path

ROOT = Path('resources/views/admin')
WRAPPER = re.compile(r'^[ \t]*<div id="main-wrapper">[ \t]*\n', re.M)
SIDEBAR = re.compile(r"^[ \t]*@include\('admin\.includes\.sidebar'\)[ \t]*\n", re.M)
TBODY = re.compile(r'(</tr>\s*)</tbody>(\s*@endforeach)')


def balance(text):
    text = re.sub(r'\{\{--.*?--\}\}', '', text, flags=re.S)
    text = re.sub(r'<!--.*?-->', '', text, flags=re.S)
    return len(re.findall(r'<div\b', text)) - len(re.findall(r'</div>', text))


for path in sorted(ROOT.rglob('*.blade.php')):
    src = path.read_text(encoding='utf-8')
    if "@extends('admin.layout.master')" not in src:
        continue

    out = SIDEBAR.sub('', src)

    n = len(WRAPPER.findall(out))
    if n:
        out = WRAPPER.sub('', out)
        idx = out.rfind('@endsection')
        head, tail = out[:idx], out[idx:]
        head, k = re.subn(r'(?:\s*</div>){%d}\s*$' % n, '\n\n', head)
        if not k:
            print('PERIKSA MANUAL (penutup wrapper tidak ditemukan):', path)
        out = head + tail

    out = TBODY.sub(lambda m: m.group(1) + m.group(2).lstrip('\n') + '\n</tbody>', out)

    out = re.sub(r'[ \t]+\n', '\n', out)
    out = re.sub(r'\n{3,}', '\n\n', out)
    out = out.rstrip() + '\n'

    if out != src:
        path.write_text(out, encoding='utf-8')
        b = balance(out)
        print(('OK    ' if b == 0 else 'DIV TIDAK SEIMBANG (%+d) ' % b), path)