import os
import glob

views_dir = r'c:\laragon\www\Lazispln\resources\views'
blade_files = glob.glob(os.path.join(views_dir, '**', '*.blade.php'), recursive=True)

old_nav_1 = '<a href="/berita">Berita</a>'
old_nav_2 = '<a href="/program">Berita</a>'
old_nav_3 = '<a href="/berita" class="active">Berita</a>'

new_nav = '''<div class="nav-item-dropdown">
                    <a href="javascript:void(0)" class="dropbtn">Berita <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="dropdown-content dropdown-large">
                        <a href="/berita/penyaluran" class="dropdown-main-item">Laporan Penyaluran</a>
                        <div class="dropdown-group-title">Laporan Donasi</div>
                        <a href="/berita/donasi/zakat-maal">Zakat Maal</a>
                        <a href="/berita/donasi/infaq">Infaq</a>
                        <a href="/berita/donasi/sedekah">Sedekah</a>
                        <a href="/berita/donasi/pendidikan">Pendidikan</a>
                        <a href="/berita/donasi/kesehatan">Kesehatan</a>
                    </div>
                </div>'''

for file_path in blade_files:
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    modified = False
    if old_nav_1 in content:
        content = content.replace(old_nav_1, new_nav)
        modified = True
    if old_nav_2 in content:
        content = content.replace(old_nav_2, new_nav)
        modified = True
    if old_nav_3 in content:
        content = content.replace(old_nav_3, new_nav)
        modified = True
        
    if modified:
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f'Updated {file_path}')
