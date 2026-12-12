import os
import shutil

# Create directory
os.makedirs(r'c:\laragon\www\Lazispln\resources\views\berita', exist_ok=True)

# Laporan Penyaluran Template
penyaluran_content = """<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyaluran - LAZIS PLN Batam</title>
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}">
    <link rel="stylesheet" href="{{ asset('css/berita.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="berita-page page-loaded">
    <!-- NAVBAR (Simple include for demo) -->
    <div class="pln-navbar-wrapper scrolled" id="navbarWrapper">
        <div class="pln-navbar-inner">
            <a href="/" class="pln-logo"><img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo"></a>
            <nav class="pln-nav-links">
                <a href="/">Beranda</a>
                <a href="/tentang">Tentang Kami</a>
                <a href="/program">Program</a>
                <div class="nav-item-dropdown">
                    <a href="javascript:void(0)" class="dropbtn" style="color: var(--pln-aqua);">Berita <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="dropdown-content dropdown-large">
                        <a href="/berita/penyaluran" class="dropdown-main-item">Laporan Penyaluran</a>
                        <div class="dropdown-group-title">Laporan Donasi</div>
                        <a href="/berita/donasi/zakat-maal">Zakat Maal</a>
                        <a href="/berita/donasi/infaq">Infaq</a>
                        <a href="/berita/donasi/sedekah">Sedekah</a>
                        <a href="/berita/donasi/pendidikan">Pendidikan</a>
                        <a href="/berita/donasi/kesehatan">Kesehatan</a>
                    </div>
                </div>
                <a href="/donasi">Donasi</a>
                <a href="/kontak">Kontak</a>
            </nav>
        </div>
    </div>

    <section class="pln-style-hero" style="min-height: 50vh; padding: 120px 0 60px 0;">
        <img src="https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=1920&q=80" alt="Laporan Penyaluran" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div class="container pln-hero-body" style="text-align: center;">
            <div class="pln-hero-tag" style="margin: 0 auto 20px auto;"><i class="fa-solid fa-hand-holding-heart"></i> TRANSPARANSI</div>
            <h1 class="pln-hero-title" style="margin: 0 auto;">Laporan <span>Penyaluran</span></h1>
            <p class="pln-hero-desc" style="margin: 20px auto 0 auto;">Laporan aktual penyaluran dana ZIS kepada para mustahik dan program-program kebaikan.</p>
        </div>
    </section>

    <section class="berita-list-section" style="padding: 60px 0;">
        <div class="container">
            <div class="berita-grid">
                <div class="berita-card reveal-up">
                    <div class="berita-img-wrap"><img src="https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=600&q=80"></div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 15 Okt 2023 &bull; Penyaluran</div>
                        <h3>Distribusi 500 Paket Sembako untuk Warga Pulau Kasu</h3>
                        <p>LAZIS PLN Batam menyalurkan paket sembako untuk kebutuhan harian warga pesisir.</p>
                    </div>
                </div>
                <div class="berita-card reveal-up delay-100">
                    <div class="berita-img-wrap"><img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?auto=format&fit=crop&w=600&q=80"></div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 20 Jun 2023 &bull; Penyaluran</div>
                        <h3>Ribuan Mustahik Terima Daging Kurban</h3>
                        <p>Laporan penyaluran daging kurban Idul Adha 1444H di Kepulauan Riau.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
"""

# Laporan Donasi Template
donasi_content = """<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Donasi {{ $kategori }} - LAZIS PLN Batam</title>
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}">
    <link rel="stylesheet" href="{{ asset('css/berita.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="berita-page page-loaded">
    <!-- NAVBAR (Simple include for demo) -->
    <div class="pln-navbar-wrapper scrolled" id="navbarWrapper">
        <div class="pln-navbar-inner">
            <a href="/" class="pln-logo"><img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo"></a>
            <nav class="pln-nav-links">
                <a href="/">Beranda</a>
                <a href="/tentang">Tentang Kami</a>
                <a href="/program">Program</a>
                <div class="nav-item-dropdown">
                    <a href="javascript:void(0)" class="dropbtn" style="color: var(--pln-aqua);">Berita <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="dropdown-content dropdown-large">
                        <a href="/berita/penyaluran" class="dropdown-main-item">Laporan Penyaluran</a>
                        <div class="dropdown-group-title">Laporan Donasi</div>
                        <a href="/berita/donasi/zakat-maal">Zakat Maal</a>
                        <a href="/berita/donasi/infaq">Infaq</a>
                        <a href="/berita/donasi/sedekah">Sedekah</a>
                        <a href="/berita/donasi/pendidikan">Pendidikan</a>
                        <a href="/berita/donasi/kesehatan">Kesehatan</a>
                    </div>
                </div>
                <a href="/donasi">Donasi</a>
                <a href="/kontak">Kontak</a>
            </nav>
        </div>
    </div>

    <section class="pln-style-hero" style="min-height: 50vh; padding: 120px 0 60px 0;">
        <img src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1920&q=80" alt="Laporan Donasi" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div class="container pln-hero-body" style="text-align: center;">
            <div class="pln-hero-tag" style="margin: 0 auto 20px auto;"><i class="fa-solid fa-list-check"></i> UPDATE DONASI</div>
            <h1 class="pln-hero-title" style="margin: 0 auto;">Laporan Donasi <span>{{ $kategori }}</span></h1>
            <p class="pln-hero-desc" style="margin: 20px auto 0 auto;">Berikut adalah daftar para dermawan yang telah menyisihkan hartanya untuk {{ $kategori }}.</p>
        </div>
    </section>

    <section class="stats-section" style="padding: 60px 0;">
        <div class="container">
            <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); max-width: 800px; margin: 0 auto;">
                <div class="stat-card reveal-up">
                    <div class="stat-header"><span>Total Terkumpul</span> <i class="fa-solid fa-wallet"></i></div>
                    <div class="stat-value aqua">Rp 125.000.000</div>
                    <p class="stat-desc-text">Untuk kategori {{ $kategori }} bulan ini</p>
                </div>
                <div class="stat-card reveal-up delay-100">
                    <div class="stat-header"><span>Jumlah Donatur</span> <i class="fa-solid fa-users"></i></div>
                    <div class="stat-value">345</div>
                    <p class="stat-desc-text">Orang Baik berpartisipasi</p>
                </div>
            </div>
            
            <div style="max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 20px; color: var(--pln-navy);">Daftar Donatur Terbaru</h3>
                <table style="width: 100%; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #eee;">
                            <th style="padding: 15px 10px; color: #64748b;">Tanggal</th>
                            <th style="padding: 15px 10px; color: #64748b;">Nama Donatur</th>
                            <th style="padding: 15px 10px; color: #64748b; text-align: right;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px 10px;">16 Okt 2023</td>
                            <td style="padding: 15px 10px; font-weight: bold;">Hamba Allah</td>
                            <td style="padding: 15px 10px; text-align: right; color: var(--pln-aqua); font-weight: bold;">Rp 500.000</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px 10px;">16 Okt 2023</td>
                            <td style="padding: 15px 10px; font-weight: bold;">Bapak Budi</td>
                            <td style="padding: 15px 10px; text-align: right; color: var(--pln-aqua); font-weight: bold;">Rp 1.000.000</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px 10px;">15 Okt 2023</td>
                            <td style="padding: 15px 10px; font-weight: bold;">Hamba Allah</td>
                            <td style="padding: 15px 10px; text-align: right; color: var(--pln-aqua); font-weight: bold;">Rp 250.000</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px 10px;">14 Okt 2023</td>
                            <td style="padding: 15px 10px; font-weight: bold;">Keluarga Ibu Siti</td>
                            <td style="padding: 15px 10px; text-align: right; color: var(--pln-aqua); font-weight: bold;">Rp 750.000</td>
                        </tr>
                    </tbody>
                </table>
                <div style="text-align: center; margin-top: 30px;">
                    <button style="background: var(--pln-aqua); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer;">Muat Lebih Banyak</button>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
"""

with open(r'c:\laragon\www\Lazispln\resources\views\berita\penyaluran.blade.php', 'w', encoding='utf-8') as f:
    f.write(penyaluran_content)

with open(r'c:\laragon\www\Lazispln\resources\views\berita\donasi.blade.php', 'w', encoding='utf-8') as f:
    f.write(donasi_content)

print("Created pages successfully")
