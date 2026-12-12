<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Artikel - LAZIS PLN Batam</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v=33">
    <link rel="stylesheet" href="{{ asset('css/berita.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="berita-page page-loaded">

    <!-- PRELOADER -->
    <div id="preloader">
        <div class="preloader-card">
            <div class="preloader-logo-wrap">
                <img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo">
            </div>
            <div class="preloader-progress-track">
                <div class="preloader-progress-bar"></div>
            </div>
        </div>
    </div>

    <!-- HERO HEADER CONTAINER -->
    <div class="hero-header-container">

        <!-- NAVBAR -->
        <div class="pln-navbar-wrapper" id="navbarWrapper">
    <div class="mobile-overlay" id="mobileOverlay"></div>
            <div class="pln-navbar-inner">
                <a href="/" class="pln-logo">
                    <img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo">
                </a>
                <nav class="pln-nav-links">
                    <a href="/">Beranda</a>
                    <a href="/tentang">Tentang Kami</a>
                    <div class="nav-item-dropdown">
                        <a href="javascript:void(0)" class="dropbtn">Program <i class="fa-solid fa-chevron-down"></i></a>
                        <div class="dropdown-content">
                            <a href="/program/pendidikan">Pendidikan</a>
                            <a href="/program/kesehatan">Kesehatan</a>
                            <a href="/program/ekonomi">Ekonomi</a>
                            <a href="/program/dakwah">Sosial Dakwah</a>
                            <a href="/program/kemanusiaan">Kemanusiaan</a>
                        </div>
                    </div>
                    <div class="nav-item-dropdown">
                        <a href="javascript:void(0)" class="dropbtn" style="color: var(--pln-aqua-light);">Berita <i class="fa-solid fa-chevron-down"></i></a>
                        <div class="dropdown-content dropdown-large">
                            <a href="/berita" class="dropdown-main-item"><i class="fa-solid fa-newspaper"></i> Semua Berita</a>
                            <div class="dropdown-group-title">Laporan Penyaluran</div>
                            <a href="/berita/penyaluran">Laporan Penyaluran</a>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-group-title">Laporan Donasi</div>
                            <a href="/berita/donasi/zakat-maal">Zakat Maal</a>
                            <a href="/berita/donasi/infaq">Infaq</a>
                            <a href="/berita/donasi/sedekah">Sedekah</a>
                            <a href="/berita/donasi/pendidikan">Pendidikan</a>
                            <a href="/berita/donasi/kesehatan">Kesehatan</a>
                            <a href="/berita" class="dropdown-cta-item">Lihat Semua Berita <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <a href="/kalkulator">Kalkulator Zakat</a>
                    <a href="/donasi">Donasi</a>
                    <a href="/kontak">Kontak</a>
                </nav>
                <button class="pln-mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="pln-nav-right">
                    <a href="/donasi" class="btn-donate-nav"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                </div>
            </div>
        </div>

        <!-- HERO SECTION BERITA -->
        <section class="pln-style-hero">
            <img src="https://images.unsplash.com/photo-1585829365295-ab7cd400c167?auto=format&fit=crop&w=1920&q=80" alt="Berita dan Artikel" class="hero-bg-img">
            <div class="hero-dark-overlay"></div>
            <div id="globalParticles" class="global-particles"></div>
            <div class="container pln-hero-body">
                <div class="pln-hero-content-box left-align reveal-up">
                    <div class="pln-hero-tag"><i class="fa-solid fa-newspaper"></i> KABAR TERKINI</div>
                    <h1 class="pln-hero-title">Berita & Artikel <span>Terbaru</span></h1>
                    <p class="pln-hero-desc">Ikuti terus update terkini mengenai kegiatan, penyaluran dana zakat, infaq, dan sedekah LAZIS PLN Batam kepada para mustahik.</p>
                    <div class="hero-buttons-wrap">
                        <a href="#berita-utama" class="btn-hero-primary"><i class="fa-solid fa-newspaper"></i> Baca Berita</a>
                        <a href="/donasi" class="btn-hero-outline">Donasi Sekarang &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

    </div><!-- end .hero-header-container -->

    <!-- ========================================= -->
    <!-- BERITA UNGGULAN (FEATURED) -->
    <!-- ========================================= -->
    <section class="berita-featured-section" id="berita-utama">
        <div class="container">
            <div class="section-header-berita reveal-up">
                <span class="section-badge"><i class="fa-solid fa-fire"></i> Berita Pilihan</span>
                <h2>Berita <span>Unggulan</span></h2>
                <p>Sorotan kegiatan dan pencapaian LAZIS PLN Batam yang paling berkesan.</p>
            </div>
            <div class="featured-grid">
                <!-- Featured Main -->
                <div class="featured-main reveal-scale">
                    <div class="featured-img-wrap">
                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80" alt="Distribusi Sembako">
                        <div class="featured-badge">Terbaru</div>
                    </div>
                    <div class="featured-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 15 Okt 2023 &bull; Berita Penyaluran</div>
                        <h2>Distribusi 500 Paket Sembako untuk Warga Pulau Kasu</h2>
                        <p>LAZIS PLN Batam kembali menyalurkan ratusan paket sembako untuk membantu kebutuhan harian warga pesisir yang membutuhkan. Bantuan ini merupakan bagian dari program rutin bulanan yang telah berjalan selama 3 tahun.</p>
                        <a href="#" class="btn-featured" data-berita="1">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
                <!-- Featured Side -->
                <div class="featured-side">
                    <div class="side-card reveal-scale delay-100" data-berita-side="1">
                        <div class="side-img-wrap">
                            <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=400&q=80" alt="Beasiswa">
                        </div>
                        <div class="side-body">
                            <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 02 Okt 2023 &bull; Pendidikan</div>
                            <h4>Penyerahan Beasiswa Prestasi Kepada 150 Anak Yatim</h4>
                            <a href="#" class="side-link" data-berita="2">Baca <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                    <div class="side-card reveal-scale delay-200" data-berita-side="2">
                        <div class="side-img-wrap">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=400&q=80" alt="Ambulans">
                        </div>
                        <div class="side-body">
                            <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 28 Sep 2023 &bull; Kesehatan</div>
                            <h4>Peresmian Layanan Ambulans Gratis Siaga 24 Jam</h4>
                            <a href="#" class="side-link" data-berita="3">Baca <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                    <div class="side-card reveal-scale delay-300" data-berita-side="3">
                        <div class="side-img-wrap">
                            <img src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=400&q=80" alt="UMKM">
                        </div>
                        <div class="side-body">
                            <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 10 Sep 2023 &bull; Ekonomi</div>
                            <h4>Bantuan Modal Usaha Bagi 50 UMKM di Batam</h4>
                            <a href="#" class="side-link" data-berita="4">Baca <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- FILTER KATEGORI -->
    <!-- ========================================= -->
    <section class="berita-filter-section">
        <div class="container">
            <div class="filter-wrap reveal-up">
                <button class="filter-btn active" data-filter="semua">Semua</button>
                <button class="filter-btn" data-filter="penyaluran">Penyaluran</button>
                <button class="filter-btn" data-filter="pendidikan">Pendidikan</button>
                <button class="filter-btn" data-filter="kesehatan">Kesehatan</button>
                <button class="filter-btn" data-filter="ekonomi">Ekonomi</button>
                <button class="filter-btn" data-filter="dakwah">Dakwah</button>
            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- GRID BERITA LENGKAP -->
    <!-- ========================================= -->
    <section class="berita-list-section">
        <div class="container">
            <div class="section-header-berita reveal-up">
                <span class="section-badge"><i class="fa-solid fa-list"></i> Semua Berita</span>
                <h2>Kabar Terkini <span>Kami</span></h2>
            </div>
            <div class="berita-grid" id="beritaGrid">

                <!-- Berita 1 -->
                <div class="berita-card reveal-scale" data-kategori="penyaluran">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=600&q=80" alt="Sembako">
                        <div class="berita-kategori-badge">Penyaluran</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 15 Okt 2023 &bull; Berita Penyaluran</div>
                        <h3>Distribusi 500 Paket Sembako untuk Warga Pulau Kasu</h3>
                        <p>LAZIS PLN Batam kembali menyalurkan ratusan paket sembako untuk membantu kebutuhan harian warga pesisir.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 2 -->
                <div class="berita-card reveal-scale delay-100" data-kategori="pendidikan">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=600&q=80" alt="Beasiswa">
                        <div class="berita-kategori-badge">Pendidikan</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 02 Okt 2023 &bull; Program Pendidikan</div>
                        <h3>Penyerahan Beasiswa Prestasi Kepada 150 Anak Yatim</h3>
                        <p>Dukungan pendidikan terus mengalir. Hari ini LAZIS PLN Batam meresmikan program beasiswa dhuafa periode 2023.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 3 -->
                <div class="berita-card reveal-scale delay-200" data-kategori="kesehatan">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=80" alt="Klinik">
                        <div class="berita-kategori-badge">Kesehatan</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 28 Sep 2023 &bull; Program Kesehatan</div>
                        <h3>Peresmian Layanan Ambulans Gratis Siaga 24 Jam</h3>
                        <p>Fasilitas baru berupa ambulans gratis kini siap melayani masyarakat Batam yang membutuhkan respon medis darurat.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 4 -->
                <div class="berita-card reveal-scale" data-kategori="ekonomi">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=600&q=80" alt="Ekonomi">
                        <div class="berita-kategori-badge">Ekonomi</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 10 Sep 2023 &bull; Program Ekonomi</div>
                        <h3>Bantuan Modal Usaha Bagi 50 UMKM di Batam</h3>
                        <p>Program pemberdayaan ekonomi umat terus berjalan dengan memberikan suntikan modal untuk pedagang kecil.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 5 -->
                <div class="berita-card reveal-scale delay-100" data-kategori="dakwah">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1511649475669-e288648b2339?auto=format&fit=crop&w=600&q=80" alt="Dakwah">
                        <div class="berita-kategori-badge">Dakwah</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 25 Agu 2023 &bull; Sosial Dakwah</div>
                        <h3>Kajian Rutin dan Pembinaan Muallaf Bulan Agustus</h3>
                        <p>Meningkatkan pemahaman agama dan memberikan dukungan moril kepada saudara-saudara kita yang baru memeluk Islam.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 6 -->
                <div class="berita-card reveal-scale delay-200" data-kategori="pendidikan">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=80" alt="Pendidikan">
                        <div class="berita-kategori-badge">Pendidikan</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 12 Agu 2023 &bull; Program Pendidikan</div>
                        <h3>Penyaluran Perlengkapan Sekolah di Awal Semester Baru</h3>
                        <p>Memastikan anak-anak dhuafa memiliki perlengkapan sekolah yang layak untuk memulai tahun ajaran baru.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 7 -->
                <div class="berita-card reveal-scale" data-kategori="kesehatan">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=600&q=80" alt="Kesehatan">
                        <div class="berita-kategori-badge">Kesehatan</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 05 Jul 2023 &bull; Program Kesehatan</div>
                        <h3>Bakti Sosial Kesehatan Gratis di 5 Kelurahan Batam</h3>
                        <p>Pemeriksaan kesehatan, gigi, dan mata gratis diberikan kepada ratusan warga kurang mampu di Batam.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 8 -->
                <div class="berita-card reveal-scale delay-100" data-kategori="penyaluran">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?auto=format&fit=crop&w=600&q=80" alt="Penyaluran">
                        <div class="berita-kategori-badge">Penyaluran</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 20 Jun 2023 &bull; Berita Penyaluran</div>
                        <h3>Idul Adha 1444H: Ribuan Mustahik Terima Daging Kurban</h3>
                        <p>Laporan penyaluran daging kurban Idul Adha 1444H kepada ribuan mustahik di seluruh Kepulauan Riau.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

                <!-- Berita 9 -->
                <div class="berita-card reveal-scale delay-200" data-kategori="ekonomi">
                    <div class="berita-img-wrap">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=600&q=80" alt="Ekonomi">
                        <div class="berita-kategori-badge">Ekonomi</div>
                    </div>
                    <div class="berita-body">
                        <div class="berita-meta"><i class="fa-regular fa-calendar-days"></i> 03 Jun 2023 &bull; Program Ekonomi</div>
                        <h3>Pelatihan Kewirausahaan untuk 30 Kaum Dhuafa</h3>
                        <p>Meningkatkan kemandirian ekonomi umat melalui pelatihan usaha mandiri dan pemberian alat kerja produktif.</p>
                        <a href="#" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================= -->
    <!-- CTA DONASI -->
    <!-- ========================================= -->
    <section class="berita-cta-section reveal-up">
        <div class="container">
            <div class="cta-box">
                <div class="cta-content">
                    <i class="fa-solid fa-hands-holding-heart cta-icon"></i>
                    <h2>Bersama Kita Bisa <span>Membuat Perbedaan</span></h2>
                    <p>Setiap rupiah yang Anda donasikan akan disalurkan secara tepat sasaran kepada saudara-saudara yang membutuhkan di Batam.</p>
                </div>
                <div class="cta-buttons">
                    <a href="/donasi" class="cta-btn-primary"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                    <a href="/kalkulator" class="cta-btn-outline"><i class="fa-solid fa-calculator"></i> Hitung Zakat</a>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWS MODAL -->
    <div id="newsModal" class="news-modal">
        <div class="news-modal-content">
            <span class="news-modal-close" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></span>
            <div class="news-modal-body">
                <div class="news-modal-img-wrap">
                    <img id="modalImg" src="" alt="Berita Image">
                </div>
                <div class="news-modal-text">
                    <div id="modalMeta" class="berita-meta"></div>
                    <h2 id="modalTitle"></h2>
                    <div id="modalDesc" class="news-modal-full-text"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer-rich berita-footer">
        <div class="container">
            <div class="footer-bottom">
                &copy; {{ date('Y') }} LAZIS PLN BATAM. All Rights Reserved. Professional &amp; Trusted Zakat Institution.
            </div>
        </div>
    </footer>

    <!-- SCRIPT -->
    <script>
        window.addEventListener('scroll', function() {
            const navbarWrapper = document.getElementById('navbarWrapper');
            if (window.scrollY > 30) {
                navbarWrapper.classList.add('scrolled');
            } else {
                navbarWrapper.classList.remove('scrolled');
            }
        });

        window.addEventListener('load', function() { hidePreloader(); });
        setTimeout(function() { hidePreloader(); }, 1200);
        function hidePreloader() {
            const preloader = document.getElementById('preloader');
            if (preloader) preloader.classList.add('preloader-hidden');
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Reveal animations
            const observerOptions = { root: null, rootMargin: '0px 0px -50px 0px', threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('active'); });
            }, observerOptions);
            document.querySelectorAll('.reveal-up, .reveal-scale').forEach(el => observer.observe(el));

            // Filter Logic
            const filterBtns = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.berita-grid .berita-card');
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const filter = this.dataset.filter;
                    cards.forEach(card => {
                        if (filter === 'semua' || card.dataset.kategori === filter) {
                            card.style.display = 'flex';
                            setTimeout(() => card.classList.add('active'), 10);
                        } else {
                            card.style.display = 'none';
                            card.classList.remove('active');
                        }
                    });
                });
            });

            // Modal Logic
            const modal = document.getElementById('newsModal');
            document.querySelectorAll('.berita-list-section .btn-card, .btn-featured, .side-link').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const card = this.closest('.berita-card') || this.closest('.featured-main') || this.closest('.side-card');
                    if (!card) return;
                    const imgEl = card.querySelector('img');
                    const h2El = card.querySelector('h2') || card.querySelector('h3') || card.querySelector('h4');
                    const metaEl = card.querySelector('.berita-meta');
                    const pEl = card.querySelector('p');

                    document.getElementById('modalImg').src = imgEl ? imgEl.src : '';
                    document.getElementById('modalTitle').innerText = h2El ? h2El.innerText : '';
                    document.getElementById('modalMeta').innerHTML = metaEl ? metaEl.innerHTML : '';
                    document.getElementById('modalDesc').innerHTML = '<p>' + (pEl ? pEl.innerText : '') + '</p><p>Program ini merupakan bagian dari komitmen berkelanjutan kami untuk terus mendukung masyarakat dan meningkatkan taraf hidup umat. Bantuan disalurkan langsung kepada mereka yang paling membutuhkan setelah melalui proses verifikasi lapangan yang ketat.</p><p>Terima kasih kepada seluruh muzakki dan donatur yang telah mempercayakan Zakat, Infaq, dan Sedekahnya melalui LAZIS PLN Batam. Semoga kebaikan Anda dibalas dengan pahala yang berlipat ganda.</p>';

                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                });
            });
        });

        function closeModal() {
            document.getElementById('newsModal').classList.remove('show');
            document.body.style.overflow = 'auto';
        }
        window.onclick = function(e) { if (e.target == document.getElementById('newsModal')) closeModal(); }
    </script>
    <script src="{{ asset('js/particles.js') }}?v=1"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const navLinks = document.querySelector('.pln-nav-links');
            const mobileOverlay = document.getElementById('mobileOverlay');

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                    mobileOverlay.classList.toggle('active');
                    this.classList.toggle('active');
                    if (this.classList.contains('active')) {
                        this.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                    } else {
                        this.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    }
                });

                mobileOverlay.addEventListener('click', function() {
                    navLinks.classList.remove('active');
                    mobileOverlay.classList.remove('active');
                    mobileToggle.classList.remove('active');
                    mobileToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
                });
            }

            // Mobile dropdown toggle
            const dropdowns = document.querySelectorAll('.nav-item-dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function(e) {
                    if (window.innerWidth <= 991) {
                        this.classList.toggle('active');
                    }
                });
            });
        });
    </script>
</body>
</html>

