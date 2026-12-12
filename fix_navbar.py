import os

views_dir = r'c:\laragon\www\Lazispln\resources\views'
files_to_fix = []

for root, dirs, files in os.walk(views_dir):
    for f in files:
        if f.endswith('.blade.php'):
            files_to_fix.append(os.path.join(root, f))

changes = 0
for filepath in files_to_fix:
    with open(filepath, 'r', encoding='utf-8') as fh:
        content = fh.read()

    old = '<a href="/rekening">Rekening</a>'
    new = '<a href="/donasi">Donasi</a>'
    new_content = content.replace(old, new)

    if new_content != content:
        with open(filepath, 'w', encoding='utf-8') as fh:
            fh.write(new_content)
        changes += 1
        print('Updated:', filepath)

print('Total files updated:', changes)
