<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psy.Secret | Layanan Psikologi</title>

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #B8A4D9;
            --primary-dark: #8E7AB5;
            --soft: #F6F1FB;
            --ink: #4B4453;
            --muted: #7C7287;
            --cream: #FAF7F2;
            --brown: #B08968;
            --brown-dark: #8B6B4E;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Nunito', sans-serif;
            color: var(--ink);
            background: #ffffff;
        }

        .container {
            width: min(1140px, calc(100% - 40px));
            margin: 0 auto;
        }

        .section {
            padding: 88px 0;
        }

        .section-title {
            text-align: center;
            max-width: 820px;
            margin: 0 auto 54px;
        }

        .eyebrow {
            color: var(--primary-dark);
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            font-size: 14px;
            margin-bottom: 14px;
        }

        h1, h2, h3 {
            font-family: 'Inter', sans-serif;
            margin: 0;
            color: #111827;
        }

        h2 {
            font-size: clamp(34px, 5vw, 56px);
            line-height: 1.05;
            letter-spacing: -0.04em;
        }

        p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 18px;
            margin: 0;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid #e2e8f0;
        }

        .nav-inner {
            height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #0f172a;
            font-family: 'Inter', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--brown));
            display: grid;
            place-items: center;
            color: white;
            box-shadow: 0 12px 28px rgba(142,122,181,.25);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-weight: 800;
            transition: .2s;
        }

        .nav-links a:hover {
            color: var(--primary-dark);
        }

        .btn {
            border: 0;
            border-radius: 999px;
            padding: 15px 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 900;
            text-decoration: none;
            cursor: pointer;
            transition: .25s;
        }

        .btn-primary {
            background: var(--primary-dark);
            color: white;
            box-shadow: 0 16px 30px rgba(142,122,181,.24);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: #7A679F;
        }

        .btn-soft {
            background: white;
            color: var(--brown-dark);
            border: 1px solid #E8D8C7;
        }

        .hero {
            position: relative;
            padding: 86px 0 76px;
            overflow: hidden;
            background: radial-gradient(circle at 15% 20%, #F1E8FF 0, transparent 30%),
                        linear-gradient(135deg, #FAF7F2 0%, #fff 55%, #F6F1FB 100%);
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            right: -130px;
            top: 110px;
            background: rgba(184,164,217,.22);
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 64px;
            align-items: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 999px;
            background: white;
            color: var(--primary-dark);
            font-weight: 900;
            margin-bottom: 22px;
            box-shadow: 0 12px 30px rgba(142,122,181,.12);
        }

        .hero h1 {
            font-size: clamp(44px, 6vw, 76px);
            line-height: .98;
            letter-spacing: -0.06em;
            margin-bottom: 26px;
        }

        .hero h1 span {
            color: var(--primary-dark);
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 34px;
        }

        .hero-card {
            position: relative;
            border-radius: 34px;
            padding: 18px;
            background: white;
            box-shadow: 0 30px 80px rgba(15,23,42,.13);
        }

        .hero-card img {
            width: 100%;
            height: 520px;
            object-fit: cover;
            border-radius: 26px;
            display: block;
        }

        .floating-card {
            position: absolute;
            left: -26px;
            bottom: 30px;
            background: white;
            border-radius: 22px;
            padding: 18px 20px;
            box-shadow: 0 22px 55px rgba(15,23,42,.16);
            max-width: 260px;
        }

        .floating-card strong {
            display: block;
            font-family: Inter, sans-serif;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .floating-card small {
            color: var(--muted);
            line-height: 1.55;
            display: block;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .intro-card,
        .service-card,
        .pricing-card,
        .step-card,
        .form-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            box-shadow: 0 18px 45px rgba(15,23,42,.06);
        }

        .intro-card {
            padding: 32px;
        }

        .icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: var(--soft);
            font-size: 28px;
            margin-bottom: 24px;
        }

        .intro-card h3,
        .service-card h3,
        .pricing-card h3,
        .step-card h3 {
            font-size: 23px;
            margin-bottom: 12px;
            letter-spacing: -0.03em;
        }

        .intro-card p,
        .service-card p,
        .step-card p {
            font-size: 16px;
        }

        .services {
            background: #f8fafc;
        }

        .service-row {
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            gap: 34px;
            align-items: center;
            margin-bottom: 32px;
        }

        .service-row.reverse {
            grid-template-columns: 1.15fr .85fr;
        }

        .service-image {
            height: 360px;
            border-radius: 34px;
            overflow: hidden;
            box-shadow: 0 22px 60px rgba(15,23,42,.12);
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .service-card {
            padding: 38px;
        }

        .pill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .pill {
            background: #F3ECFF;
            color: var(--primary-dark);
            border-radius: 999px;
            padding: 9px 14px;
            font-size: 14px;
            font-weight: 900;
        }

        .about-section {
            background: #FAF7F2;
            position: relative;
            overflow: hidden;
        }

        .about-section::before {
            content: '';
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: rgba(184,164,217,.22);
            top: -120px;
            left: -120px;
        }

        .about-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            gap: 28px;
            align-items: start;
        }

        .about-main,
        .about-profile,
        .about-card {
            background: #fff;
            border: 1px solid #E8D8C7;
            border-radius: 30px;
            box-shadow: 0 22px 70px rgba(75,68,83,.08);
        }

        .about-main {
            padding: 42px;
        }

        .about-main h3 {
            font-size: 36px;
            line-height: 1.15;
            letter-spacing: -0.05em;
            margin-bottom: 18px;
        }

        .about-main p {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .about-highlight {
            margin-top: 26px;
            padding: 22px;
            border-radius: 24px;
            background: linear-gradient(135deg, #F6F1FB, #FAF7F2);
            border: 1px solid #D8C7F0;
        }

        .about-highlight strong {
            display: block;
            font-family: Inter, sans-serif;
            color: var(--primary-dark);
            margin-bottom: 8px;
            font-size: 18px;
        }

        .about-side {
            display: grid;
            gap: 20px;
        }

        .about-profile,
        .about-card {
            padding: 30px;
        }

        .about-profile h3,
        .about-card h3 {
            font-size: 25px;
            margin-bottom: 12px;
            letter-spacing: -0.03em;
        }

        .about-profile p {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .about-card ul {
            margin: 0;
            padding-left: 20px;
            color: var(--muted);
            line-height: 1.9;
            font-weight: 700;
        }

        .psychologists {
            background: #ffffff;
        }

        .psychologist-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            align-items: stretch;
        }

        .psychologist-card {
            background: #fff;
            border: 1px solid #E8D8C7;
            border-radius: 28px;
            padding: 34px;
            box-shadow: 0 22px 70px rgba(75,68,83,.08);
            transition: .25s;
            min-height: 100%;
        }

        .psychologist-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 90px rgba(15,23,42,.12);
        }

        .psychologist-photo {
            width: 124px;
            height: 124px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 0 auto 26px;
            background: #f1f5f9;
        }

        .psychologist-card h3 {
            font-size: 28px;
            line-height: 1.25;
            letter-spacing: -0.04em;
            margin-bottom: 18px;
            color: #0f172a;
        }

        .psychologist-meta {
            margin: 0 0 18px;
            padding: 0;
            list-style: none;
            color: #475569;
            line-height: 1.8;
            font-weight: 700;
        }

        .psychologist-meta strong {
            color: #0f172a;
            display: block;
            font-size: 14px;
            margin-top: 10px;
        }

        .psychologist-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 22px 0 26px;
        }

        .psychologist-tag {
            background: #F3ECFF;
            color: var(--primary-dark);
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 900;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .pricing-card {
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .pricing-card.featured {
            border-color: #D8C7F0;
            background: linear-gradient(180deg, #F6F1FB, #fff);
        }

        .price {
            color: var(--primary-dark);
            font-family: Inter, sans-serif;
            font-size: 34px;
            font-weight: 900;
            margin: 16px 0 18px;
            letter-spacing: -0.04em;
        }

        .pricing-card ul {
            padding-left: 20px;
            margin: 0 0 26px;
            color: #64748b;
            line-height: 1.9;
        }

        .steps {
            background: linear-gradient(135deg, #8E7AB5, #B08968);
            color: white;
        }

        .steps h2,
        .steps h3,
        .steps .eyebrow {
            color: white;
        }

        .steps p {
            color: rgba(255,255,255,.78);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .step-card {
            padding: 28px;
            background: rgba(255,255,255,.1);
            border-color: rgba(255,255,255,.18);
            box-shadow: none;
            backdrop-filter: blur(10px);
        }

        .number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: white;
            color: var(--primary-dark);
            display: grid;
            place-items: center;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 34px;
            align-items: start;
        }

        .contact-info {
            padding: 34px;
            border-radius: 30px;
            background: #FAF7F2;
            border: 1px solid #E8D8C7;
        }

        .contact-info h3 {
            font-size: 34px;
            letter-spacing: -0.05em;
            margin-bottom: 16px;
        }

        .form-panel {
            padding: 34px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        input,
        textarea,
        select {
            width: 100%;
            border: 1px solid #dbe3ea;
            border-radius: 18px;
            padding: 17px 18px;
            font: 700 15px Nunito, sans-serif;
            color: #0f172a;
            outline: none;
            transition: .2s;
            background: #fff;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
            grid-column: 1 / -1;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(184,164,217,.16);
        }

        .full {
            grid-column: 1 / -1;
        }

        .success {
            padding: 16px 18px;
            border-radius: 18px;
            background: #dcfce7;
            color: #166534;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            font-weight: 800;
            margin-top: 6px;
        }

        footer {
            padding: 46px 0;
            background: #5E548E;
            color: white;
        }

        .footer-grid {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            align-items: center;
        }

        footer p,
        footer a {
            color: rgba(255,255,255,.72);
            text-decoration: none;
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 900px) {
            .nav-links {
                display: none;
            }

            .hero-grid,
            .service-row,
            .service-row.reverse,
            .contact-grid,
            .about-grid {
                grid-template-columns: 1fr;
            }

            .intro-grid,
            .psychologist-grid,
            .pricing-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .hero-card img {
                height: 410px;
            }

            .floating-card {
                left: 16px;
                right: 16px;
                max-width: none;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 68px 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-inner">
            <a href="#home" class="brand"><span class="brand-mark">P</span>Psy.Secret</a>
            <div class="nav-links">
                <a href="#home">Beranda</a>
                <a href="#services">Layanan</a>
                <a href="#about">Tentang Kami</a>
                <a href="#psychologists">Tim Psikolog</a>
                <a href="#pricing">Paket</a>
                <a href="#contact">Kontak</a>
            </div>
            <a class="btn btn-primary" href="#contact">Jadwalkan Konsultasi</a>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="container hero-grid">
            <div class="reveal">
                <div class="badge">🌿 Ruang aman untuk bertumbuh</div>
                <h1>Layanan psikologi untuk membantu kamu <span>lebih tenang.</span></h1>
                <p>Psy.Secret hadir sebagai tempat bercerita yang hangat, aman, dan profesional. Mulai dari konseling online, asesmen psikologis, hingga pendampingan untuk memahami diri dengan lebih baik.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#pricing">Lihat Layanan</a>
                    <a class="btn btn-soft" href="#contact">Konsultasi Sekarang</a>
                </div>
            </div>
            <div class="hero-card reveal">
                <img src="https://images.unsplash.com/photo-1544027993-37dbfe43562a?q=80&w=1400&auto=format&fit=crop" alt="Sesi konseling psikologi yang nyaman">
                <div class="floating-card">
                    <strong>Privat & nyaman</strong>
                    <small>Konsultasi dilakukan secara online dengan pendekatan yang empatik dan rahasia.</small>
                </div>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="section-title reveal">
                <div class="eyebrow">Kenapa Psy.Secret?</div>
                <h2>Dukungan yang mudah diakses, hangat, dan sesuai kebutuhanmu.</h2>
            </div>

            <div class="intro-grid">
                <div class="intro-card reveal">
                    <div class="icon">💬</div>
                    <h3>Ruang Cerita Aman</h3>
                    <p>Kamu bisa bercerita tanpa takut dihakimi, dengan sesi yang fokus pada kebutuhan personalmu.</p>
                </div>

                <div class="intro-card reveal">
                    <div class="icon">🧠</div>
                    <h3>Pendekatan Profesional</h3>
                    <p>Layanan dirancang untuk membantu memahami emosi, pola pikir, serta langkah pemulihan yang sehat.</p>
                </div>

                <div class="intro-card reveal">
                    <div class="icon">💻</div>
                    <h3>Online & Fleksibel</h3>
                    <p>Sesi bisa dilakukan dari rumah melalui video call, sehingga lebih praktis dan nyaman.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section services">
        <div class="container">
            <div class="section-title reveal">
                <div class="eyebrow">Layanan Kami</div>
                <h2>Pilih layanan yang paling sesuai dengan kondisimu.</h2>
                <p>Kami menyediakan dukungan psikologi untuk individu, pasangan, pengembangan diri, dan pemeriksaan kondisi mental awal.</p>
            </div>

            <div class="service-row reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1573497491208-6b1acb260507?q=80&w=1200&auto=format&fit=crop" alt="Konseling online">
                </div>
                <div class="service-card">
                    <div class="eyebrow">Konseling Online</div>
                    <h3>Temukan ruang aman untuk bicara tentang perasaanmu.</h3>
                    <p>Sesi konseling online membantu kamu mengurai masalah, memahami emosi, dan menyusun langkah yang lebih sehat untuk kehidupan sehari-hari.</p>
                    <div class="pill-list">
                        <span class="pill">Individu</span>
                        <span class="pill">Pasangan</span>
                        <span class="pill">Pranikah</span>
                    </div>
                </div>
            </div>

            <div class="service-row reverse reveal">
                <div class="service-card">
                    <div class="eyebrow">Asesmen Psikologis</div>
                    <h3>Pahami potensi, kondisi, dan kebutuhan dirimu lebih dalam.</h3>
                    <p>Asesmen membantu memberikan gambaran mengenai kondisi psikologis, minat, kemampuan, serta area yang perlu dikembangkan.</p>
                    <div class="pill-list">
                        <span class="pill">Tes IQ</span>
                        <span class="pill">Karier</span>
                        <span class="pill">Mental Check-Up</span>
                    </div>
                </div>
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=1200&auto=format&fit=crop" alt="Asesmen psikologis">
                </div>
            </div>

            <div class="service-row reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1527137342181-19aab11a8ee8?q=80&w=1200&auto=format&fit=crop" alt="Psikoterapi">
                </div>
                <div class="service-card">
                    <div class="eyebrow">Psikoterapi</div>
                    <h3>Pendampingan untuk proses pemulihan yang lebih terarah.</h3>
                    <p>Psikoterapi membantu kamu mengenali pola yang mengganggu, membangun strategi coping, dan bertumbuh dengan dukungan profesional.</p>
                    <div class="pill-list">
                        <span class="pill">Stres</span>
                        <span class="pill">Cemas</span>
                        <span class="pill">Burnout</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section about-section">
        <div class="container">
            <div class="section-title reveal">
                <div class="eyebrow">Tentang Kami</div>
                <h2>Mengenal Psy.Secret Lebih Dekat</h2>
                <p>Psy.Secret hadir sebagai ruang aman untuk bercerita, memahami diri, dan menemukan dukungan psikologis yang nyaman.</p>
            </div>

            <div class="about-grid">
                <div class="about-main reveal">
                    <h3>Dari Psychology dan Secret, menjadi “Say Secret”.</h3>
                    <p>Psy.Secret berasal dari gabungan kata <strong>psychology</strong> dan <strong>secret</strong>. Secara makna, nama ini menggambarkan tempat untuk “say secret”, yaitu ruang aman bagi siapa pun yang ingin bercerita tentang hal-hal pribadi, emosi, pikiran, maupun masalah yang selama ini sulit diungkapkan.</p>
                    <p>Berdiri pada tahun <strong>2026</strong>, Psy.Secret dikembangkan sebagai layanan psikologi yang hangat, modern, dan mudah diakses. Kami percaya bahwa setiap orang berhak memiliki tempat untuk didengar tanpa dihakimi, serta mendapatkan pendampingan yang tepat untuk tumbuh menjadi versi diri yang lebih kuat dan tenang.</p>

                    <div class="about-highlight">
                        <strong>Tujuan Psy.Secret</strong>
                        <p>Membantu pengguna mendapatkan dukungan emosional dan layanan psikologi melalui platform yang praktis, informatif, serta tetap menjaga rasa aman, nyaman, dan privasi.</p>
                    </div>

                    <div class="about-highlight">
                        <strong>Makna Warna Psy.Secret</strong>
                        <p>Warna ungu pastel dipilih karena memberikan kesan lembut, tenang, dan menenangkan secara visual. Kombinasi soft brown digunakan untuk menghadirkan nuansa hangat, aman, dan nyaman. Perpaduan warna ini mencerminkan ruang cerita yang damai, empatik, dan terpercaya.</p>
                    </div>
                </div>

                <div class="about-side">
                    <div class="about-profile reveal">
                        <h3>Profil Founder</h3>
                        <p>Psy.Secret dikembangkan oleh <strong>Erza Farandi</strong>, seorang mahasiswa Psikologi semester 8 di <strong>Universitas Islam Bandung</strong>. Dengan latar belakang akademik di bidang psikologi, founder memiliki ketertarikan untuk menghadirkan ruang digital yang dapat membantu individu merasa lebih aman, didengar, dan dipahami.</p>
                        <p>Melalui Psy.Secret, founder ingin menghadirkan website layanan psikologi yang tidak hanya terlihat profesional, tetapi juga terasa dekat, tenang, dan mudah digunakan oleh pengguna.</p>
                    </div>

                    <div class="about-card reveal">
                        <h3>Keunggulan Website</h3>
                        <ul>
                            <li>Tampilan modern dengan tema ungu pastel dan soft brown yang menenangkan.</li>
                            <li>Informasi layanan dibuat jelas agar pengguna mudah memilih kebutuhan konsultasi.</li>
                            <li>Tersedia profil tim psikolog agar pengguna lebih percaya sebelum melakukan konsultasi.</li>
                            <li>Form konsultasi online yang praktis untuk menghubungi admin Psy.Secret.</li>
                        </ul>
                    </div>

                    <div class="about-card reveal">
                        <h3>Program yang Disediakan</h3>
                        <ul>
                            <li>Konseling individu untuk kebutuhan personal dan emosional.</li>
                            <li>Konseling pasangan untuk komunikasi dan hubungan yang lebih sehat.</li>
                            <li>Asesmen psikologis untuk memahami potensi, minat, dan kondisi diri.</li>
                            <li>Mental check-up sebagai pemeriksaan awal kondisi psikologis.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="psychologists" class="section psychologists">
        <div class="container">
            <div class="section-title reveal">
                <div class="eyebrow">Psikolog Kami</div>
                <h2>Bertemu dengan psikolog profesional Psy.Secret.</h2>
                <p>Data berikut masih dummy untuk kebutuhan tampilan website. Nama, foto, dan detail dapat diganti sesuai data psikolog asli dari client.</p>
            </div>

            <div class="psychologist-grid">
                <div class="psychologist-card reveal">
                    <img class="psychologist-photo" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=500&auto=format&fit=crop" alt="Psikolog dummy">
                    <h3>Dr. Anindya Larasati, M.Psi., Psikolog</h3>
                    <ul class="psychologist-meta">
                        <li><strong>Pendidikan</strong>S1 Psikologi Universitas Indonesia<br>S2 Profesi Psikologi Klinis</li>
                        <li><strong>Pengalaman</strong>7 tahun menangani konseling dewasa dan remaja.</li>
                    </ul>
                    <div class="psychologist-tags">
                        <span class="psychologist-tag">Kecemasan</span>
                        <span class="psychologist-tag">Burnout</span>
                        <span class="psychologist-tag">Self Growth</span>
                    </div>
                    <a href="#contact" class="btn btn-soft full">Jadwalkan Konsultasi</a>
                </div>

                <div class="psychologist-card reveal">
                    <img class="psychologist-photo" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=500&auto=format&fit=crop" alt="Psikolog dummy">
                    <h3>Nadia Putri Ramadhani, M.Psi., Psikolog</h3>
                    <ul class="psychologist-meta">
                        <li><strong>Pendidikan</strong>S1 Psikologi Universitas Padjadjaran<br>S2 Psikologi Profesi Klinis Dewasa</li>
                        <li><strong>Pengalaman</strong>5 tahun mendampingi klien individu dan pasangan.</li>
                    </ul>
                    <div class="psychologist-tags">
                        <span class="psychologist-tag">Hubungan</span>
                        <span class="psychologist-tag">Emosi</span>
                        <span class="psychologist-tag">Pasangan</span>
                    </div>
                    <a href="#contact" class="btn btn-soft full">Jadwalkan Konsultasi</a>
                </div>

                <div class="psychologist-card reveal">
                    <img class="psychologist-photo" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=500&auto=format&fit=crop" alt="Psikolog dummy">
                    <h3>Raka Mahendra, M.Psi., Psikolog</h3>
                    <ul class="psychologist-meta">
                        <li><strong>Pendidikan</strong>S1 Psikologi Universitas Gadjah Mada<br>S2 Psikologi Profesi Pendidikan</li>
                        <li><strong>Pengalaman</strong>6 tahun pada asesmen minat bakat dan karier.</li>
                    </ul>
                    <div class="psychologist-tags">
                        <span class="psychologist-tag">Karier</span>
                        <span class="psychologist-tag">Asesmen</span>
                        <span class="psychologist-tag">Remaja</span>
                    </div>
                    <a href="#contact" class="btn btn-soft full">Jadwalkan Konsultasi</a>
                </div>

                <div class="psychologist-card reveal">
                    <img class="psychologist-photo" src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=500&auto=format&fit=crop" alt="Psikolog dummy">
                    <h3>dr. Keisha Amanda, Sp.KJ</h3>
                    <ul class="psychologist-meta">
                        <li><strong>Pendidikan</strong>S1 Kedokteran Universitas Airlangga<br>Spesialis Kedokteran Jiwa</li>
                        <li><strong>Pengalaman</strong>8 tahun membantu evaluasi kesehatan mental terpadu.</li>
                    </ul>
                    <div class="psychologist-tags">
                        <span class="psychologist-tag">Psikiatri</span>
                        <span class="psychologist-tag">Mood</span>
                        <span class="psychologist-tag">Evaluasi</span>
                    </div>
                    <a href="#contact" class="btn btn-soft full">Jadwalkan Konsultasi</a>
                </div>

                <div class="psychologist-card reveal">
                    <img class="psychologist-photo" src="https://images.unsplash.com/photo-1537368910025-700350fe46c7?q=80&w=500&auto=format&fit=crop" alt="Psikolog dummy">
                    <h3>Fahri Alvaro, M.Psi., Psikolog</h3>
                    <ul class="psychologist-meta">
                        <li><strong>Pendidikan</strong>S1 Psikologi Universitas Brawijaya<br>S2 Psikologi Profesi Klinis Anak</li>
                        <li><strong>Pengalaman</strong>5 tahun menangani tumbuh kembang anak dan keluarga.</li>
                    </ul>
                    <div class="psychologist-tags">
                        <span class="psychologist-tag">Anak</span>
                        <span class="psychologist-tag">Keluarga</span>
                        <span class="psychologist-tag">Parenting</span>
                    </div>
                    <a href="#contact" class="btn btn-soft full">Jadwalkan Konsultasi</a>
                </div>

                <div class="psychologist-card reveal">
                    <img class="psychologist-photo" src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?q=80&w=500&auto=format&fit=crop" alt="Psikolog dummy">
                    <h3>Michelle Tan, M.Psi., Psikolog</h3>
                    <ul class="psychologist-meta">
                        <li><strong>Pendidikan</strong>S1 Psikologi Universitas Atma Jaya<br>S2 Psikologi Profesi Klinis</li>
                        <li><strong>Pengalaman</strong>6 tahun mendampingi isu stres kerja dan penyesuaian diri.</li>
                    </ul>
                    <div class="psychologist-tags">
                        <span class="psychologist-tag">Stres Kerja</span>
                        <span class="psychologist-tag">Adaptasi</span>
                        <span class="psychologist-tag">Coping</span>
                    </div>
                    <a href="#contact" class="btn btn-soft full">Jadwalkan Konsultasi</a>
                </div>
            </div>
        </div>
    </section>

    <section id="pricing" class="section">
        <div class="container">
            <div class="section-title reveal">
                <div class="eyebrow">Paket Konseling</div>
                <h2>Layanan online yang kami sediakan untukmu.</h2>
            </div>

            <div class="pricing-grid">
                <div class="pricing-card reveal">
                    <div class="icon">👤</div>
                    <h3>Konseling Individu</h3>
                    <p>Untuk kamu yang membutuhkan ruang personal.</p>
                    <div class="price">Rp150.000</div>
                    <ul>
                        <li>Durasi 60 menit/sesi</li>
                        <li>Video call Google Meet</li>
                        <li>Privat dan rahasia</li>
                    </ul>
                    <a href="#contact" class="btn btn-soft full">Booking Sekarang</a>
                </div>

                <div class="pricing-card featured reveal">
                    <div class="icon">🤝</div>
                    <h3>Konseling Pasangan</h3>
                    <p>Membantu komunikasi dan pemahaman hubungan.</p>
                    <div class="price">Rp350.000</div>
                    <ul>
                        <li>Durasi 90 menit/sesi</li>
                        <li>Video call Google Meet</li>
                        <li>Fokus pada komunikasi sehat</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary full">Booking Sekarang</a>
                </div>

                <div class="pricing-card reveal">
                    <div class="icon">📝</div>
                    <h3>Mental Check-Up</h3>
                    <p>Screening awal kondisi mental dan stres.</p>
                    <div class="price">Mulai Rp225.000</div>
                    <ul>
                        <li>Screening awal</li>
                        <li>Feedback hasil asesmen</li>
                        <li>Rekomendasi tindak lanjut</li>
                    </ul>
                    <a href="#contact" class="btn btn-soft full">Booking Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section steps">
        <div class="container">
            <div class="section-title reveal">
                <div class="eyebrow">Alur Konsultasi</div>
                <h2>Mulai konsultasi dengan langkah yang sederhana.</h2>
            </div>

            <div class="steps-grid">
                <div class="step-card reveal">
                    <div class="number">1</div>
                    <h3>Isi Form</h3>
                    <p>Ceritakan kebutuhan atau keluhan singkatmu melalui form.</p>
                </div>

                <div class="step-card reveal">
                    <div class="number">2</div>
                    <h3>Konfirmasi</h3>
                    <p>Tim akan menghubungi untuk mencocokkan jadwal sesi.</p>
                </div>

                <div class="step-card reveal">
                    <div class="number">3</div>
                    <h3>Sesi Online</h3>
                    <p>Konseling dilakukan melalui video call secara privat.</p>
                </div>

                <div class="step-card reveal">
                    <div class="number">4</div>
                    <h3>Tindak Lanjut</h3>
                    <p>Kamu mendapat arahan atau rekomendasi langkah berikutnya.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <div class="container contact-grid">
            <div class="contact-info reveal">
                <div class="eyebrow">Jadwalkan Konsultasi</div>
                <h3>Siap bercerita?</h3>
                <p>Isi form berikut, lalu admin Psy.Secret akan menghubungi kamu untuk proses konsultasi selanjutnya.</p>
                <div class="pill-list" style="margin-top:26px">
                    <span class="pill">Rahasia</span>
                    <span class="pill">Empatik</span>
                    <span class="pill">Profesional</span>
                </div>
            </div>

            <div class="form-panel reveal">
                @if(session('success'))
                    <div class="success">{{ session('success') }}</div>
                @endif

                <form action="{{ url('/consultation') }}" method="POST" class="form-grid">
                    @csrf

                    <div>
                        <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <input type="email" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required>
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="full">
                        <input type="text" name="phone" placeholder="Nomor Telepon / WhatsApp" value="{{ old('phone') }}" required>
                        @error('phone') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <textarea name="message" placeholder="Ceritakan keluhan atau kebutuhan konsultasimu..." required>{{ old('message') }}</textarea>
                    @error('message') <div class="error full">{{ $message }}</div> @enderror

                    <button type="submit" class="btn btn-primary full">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-grid">
            <div>
                <strong style="font-family:Inter,sans-serif;font-size:24px">Psy.Secret</strong>
                <p>Ruang aman untuk cerita, pulih, dan bertumbuh.</p>
            </div>
            <p>© {{ date('Y') }} Psy.Secret. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('show');
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>