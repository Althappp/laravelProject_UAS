
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taskify - Kelola Tugas Lebih Mudah</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #172554;
        }

        .container {
            width: 90%;
            max-width: 1150px;
            margin: auto;
        }

        /* Navbar */
        nav {
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar {
            height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #2563eb;
            letter-spacing: -1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        .btn {
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            transition: .2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-outline {
            border: 1px solid #cbd5e1;
            color: #334155;
        }

        /* Hero */
        .hero {
            padding: 100px 0 90px;
            text-align: center;
        }

        .hero-label {
            display: inline-block;
            background: #dbeafe;
            color: #2563eb;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 56px);
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -2px;
            max-width: 750px;
            margin: auto;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
            max-width: 620px;
            margin: 22px auto 32px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Preview */
        .preview {
            max-width: 850px;
            margin: 55px auto 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px;
            text-align: left;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .07);
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .preview-header h3 {
            font-size: 18px;
        }

        .preview-header span {
            font-size: 12px;
            color: #64748b;
        }

        .task {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 0;
            border-top: 1px solid #f1f5f9;
        }

        .task-check {
            width: 20px;
            height: 20px;
            border: 2px solid #cbd5e1;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .task-check.done {
            background: #2563eb;
            border-color: #2563eb;
        }

        .task-info {
            flex: 1;
        }

        .task-info h4 {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .task-info p {
            font-size: 12px;
            color: #94a3b8;
        }

        .status {
            font-size: 11px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dbeafe;
            color: #2563eb;
        }

        .status.done {
            background: #dcfce7;
            color: #15803d;
        }

        /* Features */
        .features {
            padding: 75px 0 90px;
            background: white;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading h2 {
            font-size: 30px;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .section-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            padding: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }

        .feature-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 10px;
            font-size: 21px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        /* Footer */
        footer {
            padding: 25px 0;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .nav-links {
                gap: 12px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .navbar {
                height: 65px;
            }

            .hero {
                padding: 75px 0;
            }

            .preview {
                padding: 18px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .section-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="container navbar">
            <div class="logo">Taskify.</div>

            <div class="nav-links">
                <a href="#beranda">Beranda</a>
                <a href="#fitur">Fitur</a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}">Akun Saya</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="hero" id="beranda">
        <div class="container">

            <span class="hero-label">PLATFORM MANAJEMEN TUGAS</span>

            <h1>
                Kelola Tugas Lebih Mudah,
                <span>Raih Produktivitas.</span>
            </h1>

            <p>
                Taskify membantu kamu mengatur aktivitas, mengelola daftar tugas,
                dan memantau progres pekerjaan dalam satu tempat.
                Lebih terorganisir, lebih produktif.
            </p>

            <div class="hero-buttons">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Mulai Sekarang
                    </a>
                @endif

                <a href="#fitur" class="btn btn-outline">
                    Pelajari Fitur
                </a>
            </div>

            <div class="preview">
                <div class="preview-header">
                    <h3>Daftar Tugas</h3>
                    <span>Contoh tampilan Taskify</span>
                </div>

                <div class="task">
                    <div class="task-check done"></div>
                    <div class="task-info">
                        <h4>Menyelesaikan tugas sekolah</h4>
                        <p>12 Desember 2026</p>
                    </div>
                    <span class="status done">Selesai</span>
                </div>

                <div class="task">
                    <div class="task-check"></div>
                    <div class="task-info">
                        <h4>Mengerjakan project Laravel</h4>
                        <p>15 Desember 2026</p>
                    </div>
                    <span class="status">Proses</span>
                </div>

                <div class="task">
                    <div class="task-check"></div>
                    <div class="task-info">
                        <h4>Mempersiapkan presentasi</h4>
                        <p>18 Desember 2026</p>
                    </div>
                    <span class="status">Belum</span>
                </div>
            </div>

        </div>
    </section>

    <section class="features" id="fitur">
        <div class="container">

            <div class="section-heading">
                <h2>Semua Tugas, Satu Tempat.</h2>
                <p>Fitur sederhana untuk membantu pekerjaanmu lebih teratur.</p>
            </div>

            <div class="feature-grid">

                <div class="feature-card">
                    <div class="feature-icon">✓</div>
                    <h3>Manajemen Tugas</h3>
                    <p>
                        Buat, lihat, ubah, dan hapus tugas dengan mudah
                        sesuai kebutuhanmu.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">◷</div>
                    <h3>Pantau Progres</h3>
                    <p>
                        Ketahui perkembangan pekerjaan dan pantau
                        tugas yang sudah diselesaikan.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">▦</div>
                    <h3>Lebih Terorganisir</h3>
                    <p>
                        Simpan daftar pekerjaan dalam satu tempat
                        agar aktivitas lebih mudah dikelola.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            © 2026 Taskify. Dibuat untuk membantu produktivitas biar produktif jangan ML terus.
        </div>
    </footer>

</body>
</html>
