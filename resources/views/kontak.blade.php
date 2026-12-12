<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - LAZIS PLN BATAM</title>
    <meta name="description" content="Hubungi LAZIS PLN BATAM untuk informasi donasi, program zakat, dan pertanyaan lainnya.">
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v=32">
    <link rel="stylesheet" href="{{ asset('css/kontak.css') }}?v=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="tentang-kami-page page-loaded">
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
    <script>
        (function() {
            var isInternal = document.referrer.includes(window.location.hostname);
            var isReload = performance.navigation.type === 1;
            if (isInternal && !isReload) {
                var preloader = document.getElementById('preloader');
                if (preloader) preloader.style.display = 'none';
            }
        })();
    </script>
    <div class="hero-header-container">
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
                    <a href="javascript:void(0)" class="dropbtn">Berita <i class="fa-solid fa-chevron-down"></i></a>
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
                <a href="/kontak" style="color: var(--pln-aqua-light);">Kontak</a>
            </nav>
            <button class="pln-mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="pln-nav-right">
                <a href="/donasi" class="btn-donate-nav"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
            </div>
        </div>
        </div>
        <section class="pln-style-hero">
            <img src="{{ asset('images/kontak-hero.jpeg') }}" alt="Kontak Kami" class="hero-bg-img">
            <div class="hero-dark-overlay"></div>
            <div id="globalParticles" class="global-particles"></div>
            <div class="container pln-hero-body">
                <div class="pln-hero-content-box left-align reveal-up">
                    <div class="pln-hero-tag"><i class="fa-solid fa-headset"></i> HUBUNGI KAMI</div>
                    <h1 class="pln-hero-title">Kami Siap <span>Melayani Anda</span></h1>
                    <p class="pln-hero-desc">Ada pertanyaan seputar zakat, donasi, atau program kami? Tim LAZIS PLN BATAM siap membantu Anda kapan saja.</p>
                    <div class="hero-buttons-wrap">
                        <a href="https://wa.me/628XXXXXXXXX" target="_blank" class="btn-hero-primary"><i class="fa-brands fa-whatsapp"></i> Chat WhatsApp</a>
                        <a href="mailto:lazis@plnbatam.com" class="btn-hero-outline" style="border-color:rgba(255,255,255,0.5);color:white;"><i class="fa-solid fa-envelope"></i> Kirim Email</a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- KONTAK INFO CARDS -->
    <section class="kontak-info-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-address-book"></i> Informasi Kontak</div>
                <h2>Cara <span>Menghubungi Kami</span></h2>
                <p>Pilih saluran komunikasi yang paling nyaman untuk Anda</p>
            </div>
            <div class="kontak-cards-grid">
                <div class="kontak-card reveal-up">
                    <div class="kontak-card-icon kontak-icon-wa"><i class="fa-brands fa-whatsapp"></i></div>
                    <h4>WhatsApp</h4>
                    <p>Respon cepat, langsung terhubung dengan tim kami</p>
                    <a href="https://wa.me/628XXXXXXXXX" target="_blank" class="kontak-card-link kontak-link-wa"><i class="fa-brands fa-whatsapp"></i> +62 8XX-XXXX-XXXX</a>
                    <div class="kontak-card-tag kontak-tag-wa">Respon &lt; 1 Jam</div>
                </div>
                <div class="kontak-card reveal-up delay-100">
                    <div class="kontak-card-icon kontak-icon-email"><i class="fa-solid fa-envelope"></i></div>
                    <h4>Email</h4>
                    <p>Untuk keperluan resmi, kerjasama, dan surat menyurat</p>
                    <a href="mailto:lazis@plnbatam.com" class="kontak-card-link kontak-link-email"><i class="fa-solid fa-envelope"></i> lazis@plnbatam.com</a>
                    <div class="kontak-card-tag kontak-tag-email">Hari Kerja</div>
                </div>
                <div class="kontak-card reveal-up delay-200">
                    <div class="kontak-card-icon kontak-icon-phone"><i class="fa-solid fa-phone"></i></div>
                    <h4>Telepon Kantor</h4>
                    <p>Hubungi langsung kantor sekretariat LAZIS PLN Batam</p>
                    <a href="tel:07781234567" class="kontak-card-link kontak-link-phone"><i class="fa-solid fa-phone"></i> (0778) 123-4567</a>
                    <div class="kontak-card-tag kontak-tag-phone">Senin-Jumat</div>
                </div>
                <div class="kontak-card reveal-up delay-300">
                    <div class="kontak-card-icon kontak-icon-map"><i class="fa-solid fa-location-dot"></i></div>
                    <h4>Alamat Kantor</h4>
                    <p>Kunjungi kami secara langsung di kantor sekretariat</p>
                    <span class="kontak-card-link kontak-link-map" style="font-size: 0.85rem;"><i class="fa-solid fa-map-pin"></i> Jl. Jend. Sudirman, Sukajadi, Batam Kota</span>
                    <div class="kontak-card-tag kontak-tag-map">08.00 - 16.00 WIB</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FORM + MAP -->
    <section class="kontak-main-section">
        <div class="container">
            <div class="kontak-main-grid">
                <div class="kontak-form-wrap reveal-up">
                    <div class="kontak-form-header">
                        <div class="section-badge" style="display:inline-flex;margin-bottom:16px;"><i class="fa-solid fa-paper-plane"></i> Kirim Pesan</div>
                        <h2>Ada Pertanyaan? <span>Tulis di Sini</span></h2>
                        <p>Kami akan membalas pesan Anda secepatnya.</p>
                    </div>
                    <form class="kontak-form" id="kontakForm" onsubmit="submitKontak(event)">
                        <div class="kontak-form-row">
                            <div class="kontak-form-group">
                                <label for="kontakNama"><i class="fa-solid fa-user"></i> Nama Lengkap</label>
                                <input type="text" id="kontakNama" placeholder="Nama Anda" required>
                            </div>
                            <div class="kontak-form-group">
                                <label for="kontakTelepon"><i class="fa-solid fa-phone"></i> No. Telepon / WA</label>
                                <input type="tel" inputmode="numeric" id="kontakTelepon" placeholder="Contoh: 08123456789" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            </div>
                        </div>
                        <div class="kontak-form-group">
                            <label for="kontakEmail"><i class="fa-solid fa-envelope"></i> Alamat Email</label>
                            <input type="email" id="kontakEmail" placeholder="email@anda.com" required>
                        </div>
                        <div class="kontak-form-group">
                            <label for="kontakTopik"><i class="fa-solid fa-tags"></i> Topik</label>
                            <select id="kontakTopik">
                                <option value="Informasi Donasi">Informasi Donasi</option>
                                <option value="Informasi Zakat">Informasi Zakat</option>
                                <option value="Program & Penyaluran">Program &amp; Penyaluran</option>
                                <option value="Laporan Keuangan">Laporan Keuangan</option>
                                <option value="Kerjasama / Kemitraan">Kerjasama / Kemitraan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="kontak-form-group">
                            <label for="kontakPesan"><i class="fa-solid fa-comment-dots"></i> Pesan Anda</label>
                            <textarea id="kontakPesan" rows="5" placeholder="Tuliskan pertanyaan atau pesan Anda di sini..." required></textarea>
                        </div>
                        <button type="submit" class="btn-kontak-submit">
                            <i class="fa-brands fa-whatsapp"></i> Kirim via WhatsApp
                        </button>
                        <p class="kontak-form-note"><i class="fa-solid fa-circle-info"></i> Pesan Anda akan diteruskan langsung ke WhatsApp tim kami.</p>
                    </form>
                </div>

                <div class="kontak-info-wrap reveal-up" style="animation-delay:0.2s;">
                    <div class="kontak-hours-card">
                        <div class="kontak-hours-header">
                            <div class="kontak-hours-icon"><i class="fa-solid fa-clock"></i></div>
                            <h4>Jam Operasional</h4>
                        </div>
                        <div class="kontak-hours-list">
                            <div class="kontak-hours-row">
                                <span>Senin - Jumat</span>
                                <span class="kontak-hours-time open">08.00 - 16.00 WIB</span>
                            </div>
                            <div class="kontak-hours-row">
                                <span>Sabtu</span>
                                <span class="kontak-hours-time">08.00 - 12.00 WIB</span>
                            </div>
                            <div class="kontak-hours-row">
                                <span>Minggu &amp; Hari Libur</span>
                                <span class="kontak-hours-time closed">Tutup</span>
                            </div>
                        </div>
                        <div class="kontak-hours-badge">
                            <i class="fa-solid fa-circle" id="statusDot"></i>
                            <span id="statusText">Memeriksa status...</span>
                        </div>
                    </div>

                    <div class="kontak-sosmed-card">
                        <h4><i class="fa-solid fa-share-nodes"></i> Ikuti Kami</h4>
                        <p>Dapatkan informasi program &amp; laporan terbaru</p>
                        <div class="kontak-sosmed-links">
                            <a href="#" class="kontak-sosmed-btn sosmed-ig"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
                            <a href="#" class="kontak-sosmed-btn sosmed-fb"><i class="fa-brands fa-facebook-f"></i><span>Facebook</span></a>
                            <a href="#" class="kontak-sosmed-btn sosmed-yt"><i class="fa-brands fa-youtube"></i><span>YouTube</span></a>
                            <a href="#" class="kontak-sosmed-btn sosmed-tw"><i class="fa-brands fa-twitter"></i><span>Twitter</span></a>
                        </div>
                    </div>

                    <div class="kontak-map-card map-hover-effect">
                        <div class="kontak-map-header"><i class="fa-solid fa-map-location-dot map-pulse"></i><span>Lokasi Kantor Kami</span></div>
                        <div class="kontak-map-embed">
                            <iframe src="https://maps.google.com/maps?q=INFRASTRUCTURE%20BISNIS%20UNIT%2C%20Jl.%20Jenderal%20Sudirman%2C%20Sukajadi%2C%20Batam%20Kota&t=&z=17&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <a href="https://maps.google.com/?q=INFRASTRUCTURE+BISNIS+UNIT,+Jl.+Jenderal+Sudirman,+Sukajadi,+Kec.+Batam+Kota,+Kota+Batam,+Kepulauan+Riau+29432" target="_blank" class="kontak-map-open"><i class="fa-solid fa-arrow-up-right-from-square"></i> Buka di Google Maps</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="kontak-faq-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-circle-question"></i> FAQ</div>
                <h2>Pertanyaan yang <span>Sering Ditanyakan</span></h2>
                <p>Temukan jawaban atas pertanyaan umum seputar donasi dan program kami</p>
            </div>
            <div class="faq-grid reveal-up">
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q"><i class="fa-solid fa-circle-question"></i><span>Bagaimana cara memastikan donasi saya sampai ke penerima?</span><i class="fa-solid fa-chevron-down faq-arrow"></i></div>
                    <div class="faq-a">Setiap donasi dikelola secara transparan dan dilaporkan secara berkala. Kami menerbitkan laporan keuangan yang diaudit oleh pihak independen dan dapat diakses oleh seluruh muzaki.</div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q"><i class="fa-solid fa-circle-question"></i><span>Apakah LAZIS PLN Batam terdaftar secara resmi?</span><i class="fa-solid fa-chevron-down faq-arrow"></i></div>
                    <div class="faq-a">Ya. LAZIS PLN BATAM terdaftar dan diakui oleh Kementerian Agama RI sebagai Lembaga Amil Zakat yang sah. Seluruh operasional berjalan sesuai regulasi yang berlaku.</div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q"><i class="fa-solid fa-circle-question"></i><span>Berapa nominal minimum donasi yang bisa saya berikan?</span><i class="fa-solid fa-chevron-down faq-arrow"></i></div>
                    <div class="faq-a">Tidak ada batas minimum. Setiap rupiah sangat berarti bagi para penerima manfaat. Untuk kemudahan, kami menyarankan minimal Rp 10.000.</div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q"><i class="fa-solid fa-circle-question"></i><span>Apakah saya akan mendapatkan bukti donasi?</span><i class="fa-solid fa-chevron-down faq-arrow"></i></div>
                    <div class="faq-a">Tentu. Setelah konfirmasi donasi via WhatsApp, tim kami akan mengirimkan bukti donasi resmi beserta informasi penyalurannya.</div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q"><i class="fa-solid fa-circle-question"></i><span>Bagaimana cara mendaftarkan diri sebagai penerima manfaat?</span><i class="fa-solid fa-chevron-down faq-arrow"></i></div>
                    <div class="faq-a">Hubungi kami via WhatsApp atau datang ke kantor dengan membawa KTP, KK, dan surat keterangan tidak mampu. Tim kami akan melakukan verifikasi data.</div>
                </div>
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q"><i class="fa-solid fa-circle-question"></i><span>Bisakah perusahaan menyalurkan zakat melalui LAZIS PLN Batam?</span><i class="fa-solid fa-chevron-down faq-arrow"></i></div>
                    <div class="faq-a">Bisa. Kami membuka layanan kerjasama bagi perusahaan yang ingin menyalurkan dana CSR, zakat perusahaan, atau infaq kolektif. Hubungi kami untuk informasi lebih lanjut.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-prog-section">
        <div class="cta-prog-deco deco-1"></div>
        <div class="cta-prog-deco deco-2"></div>
        <div class="container cta-prog-content reveal-up">
            <div class="cta-prog-icon"><i class="fa-solid fa-handshake-angle"></i></div>
            <h2>Bersama, Kita Wujudkan <br>Batam yang Lebih Berdaya</h2>
            <p>Setiap kepedulian Anda adalah cahaya harapan bagi mereka yang membutuhkan.</p>
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;margin-top:32px;">
                <a href="/donasi" class="btn-hero-primary"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                <a href="https://wa.me/628XXXXXXXXX" target="_blank" class="btn-hero-outline" style="border-color:rgba(255,255,255,0.5);color:white;"><i class="fa-brands fa-whatsapp"></i> Hubungi Kami</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-rich">
        <div class="container">
            <div class="footer-bottom">
                &copy; {{ date('Y') }} LAZIS PLN BATAM. All Rights Reserved. Professional &amp; Trusted Zakat Institution.
            </div>
        </div>
    </footer>

    <script>
    window.addEventListener('scroll', function() {
        const nb = document.getElementById('navbarWrapper');
        if (nb) { nb.classList.toggle('scrolled', window.scrollY > 30); }
    });
    window.addEventListener('load', function() { hidePreloader(); });
    setTimeout(function() { hidePreloader(); }, 1200);
    function hidePreloader() {
        const p = document.getElementById('preloader');
        if (p) p.classList.add('preloader-hidden');
    }
    document.addEventListener('DOMContentLoaded', function() {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('active'); });
        }, { rootMargin: '0px 0px -50px 0px', threshold: 0.1 });
        document.querySelectorAll('.reveal-up, .reveal-scale').forEach(el => obs.observe(el));

        const container = document.getElementById('globalParticles');
        if (container) {
            const colors = ['rgba(0,180,216,0.5)', 'rgba(103,232,249,0.4)', 'rgba(255,255,255,0.25)'];
            for (let i = 0; i < 18; i++) {
                const p = document.createElement('div');
                p.className = 'g-particle';
                const size = Math.random() * 6 + 3;
                p.style.cssText = `width:${size}px;height:${size}px;left:${Math.random()*100}%;bottom:-${size}px;background:${colors[Math.floor(Math.random()*colors.length)]};animation:floatUp ${Math.random()*12+10}s ${Math.random()*10}s infinite linear;`;
                container.appendChild(p);
            }
        }

        const dot = document.getElementById('statusDot');
        const text = document.getElementById('statusText');
        if (dot && text) {
            const now = new Date();
            const day = now.getDay();
            const t = now.getHours() * 60 + now.getMinutes();
            const open = (day >= 1 && day <= 5 && t >= 480 && t < 960) || (day === 6 && t >= 480 && t < 720);
            dot.style.color = open ? '#10b981' : '#ef4444';
            text.textContent = open ? 'Kantor sedang Buka' : 'Kantor sedang Tutup';
        }
    });
    function toggleFaq(item) {
        document.querySelectorAll('.faq-item').forEach(i => { if (i !== item) i.classList.remove('active'); });
        item.classList.toggle('active');
    }
    function blockNonDigit(e) {
        const allowed = [8,9,13,27,35,36,37,38,39,40,46];
        if (allowed.includes(e.keyCode)) return;
        if ((e.ctrlKey || e.metaKey) && [65,67,86,88,90].includes(e.keyCode)) return;
        if (e.key && !/^[0-9]$/.test(e.key)) {
            e.preventDefault();
        }
    }

    function handlePasteNumeric(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text');
        const digits = text.replace(/[^0-9]/g, '');
        if (digits) e.target.value = digits;
    }

    function submitKontak(e) {
        e.preventDefault();
        if (!confirm("Apakah Anda yakin ingin mengirim pesan ini?")) {
            return;
        }
        const nama   = document.getElementById('kontakNama').value.trim();
        const telepon = document.getElementById('kontakTelepon').value.trim();
        const email  = document.getElementById('kontakEmail').value.trim();
        const topik  = document.getElementById('kontakTopik').value;
        const pesan  = document.getElementById('kontakPesan').value.trim();
        const msg = encodeURIComponent(`Assalamualaikum, saya ingin menyampaikan pesan:\n\nNama   : ${nama}\nTelepon: ${telepon||'-'}\nEmail  : ${email}\nTopik  : ${topik}\n\nPesan  :\n${pesan}`);
        window.open(`https://wa.me/628XXXXXXXXX?text=${msg}`, '_blank');
    }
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

