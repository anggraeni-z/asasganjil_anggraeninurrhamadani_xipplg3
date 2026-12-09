<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - SMKN 4 Tasikmalaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #d6d6d6;
            color: #1f1f1f;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background-color: #f8d7e8;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 25px 15px;
            flex-shrink: 0;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
            z-index: 10;
        }

        .logo-box {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #ffffff;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            margin-bottom: 12px;
            position: relative;
            overflow: hidden;
        }

        .logo-box svg {
            width: 65px;
            height: 65px;
        }

        .school-name {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: #222;
            line-height: 1.4;
            margin-bottom: 28px;
        }

        .nav-menu {
            width: 100%;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: auto;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 20px;
            transition: all 0.2s ease;
        }

        .nav-icon {
            width: 28px;
            text-align: center;
            font-size: 18px;
            color: #111;
        }

        .nav-label {
            font-size: 12px;
            font-weight: 500;
            color: #222;
            padding: 6px 16px;
            border-radius: 20px;
            flex: 1;
            transition: background-color 0.2s ease;
        }

        .nav-item:hover .nav-label {
            background-color: rgba(154, 156, 245, 0.35);
        }

        .nav-item.active .nav-label {
            background-color: #9a9cf5;
            color: #111;
            font-weight: 600;
        }

        .sidebar-tagline {
            text-align: center;
            font-size: 10.5px;
            line-height: 1.5;
            color: #333;
            margin-top: 30px;
            padding-top: 15px;
        }

        /* Main Content Area */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Top Header */
        .top-header {
            background-color: #9a9cf5;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-title h1 {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
            margin-left: 55px;
        }

        .header-title p {
            font-size: 11px;
            font-weight: 500;
            color: #222;
        }

        .search-bar {
            background-color: #f8d7e8;
            border-radius: 25px;
            padding: 7px 18px;
            display: flex;
            align-items: center;
            width: 250px;
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 12px;
            color: #333;
            width: 100%;
        }

        .search-bar input::placeholder {
            color: #555;
        }

        .search-bar i {
            color: #111;
            font-size: 16px;
            cursor: pointer;
        }

        /* Page Sections */
        .content-section {
            display: none;
            flex: 1;
            animation: fadeIn 0.25s ease-in-out;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* TV-1: Beranda & Profil Jurusan */
        .hero-banner {
            position: relative;
            width: 100%;
            height: 290px;
            background-color: #2c3531;
            background-image: linear-gradient(to right, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.25) 60%, rgba(0, 0, 0, 0.35) 100%),
                              url('https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 35px 40px;
            color: #ffffff;
        }

        .hero-text h2 {
            font-size: 15px;
            font-weight: 500;
            line-height: 1.5;
            text-shadow: 0 1px 4px rgba(0,0,0,0.6);
        }

        .btn-next {
            align-self: flex-start;
            background-color: #9a9cf5;
            color: #1a1a1a;
            border: none;
            border-radius: 20px;
            padding: 8px 22px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.2s, transform 0.15s;
        }

        .btn-next:hover {
            background-color: #8486ed;
            transform: translateX(2px);
        }

        .cards-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            padding: 28px 36px;
        }

        .info-card {
            background-color: #f3f3f3;
            border-radius: 22px;
            padding: 22px 26px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 14px;
        }

        .card-header i {
            font-size: 34px;
            color: #111;
        }

        .card-header h3 {
            font-size: 14px;
            font-weight: 600;
            color: #1f1f1f;
        }

        .info-card p {
            font-size: 11.5px;
            line-height: 1.55;
            color: #333;
        }

        .info-card.facilities h3 {
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .info-card.facilities ul {
            padding-left: 20px;
            font-size: 12px;
            line-height: 1.8;
            color: #222;
        }

        /* TV-2 & TV-3 Inner Padding */
        .inner-container {
            padding: 28px 40px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
        }

        .section-heading i {
            font-size: 46px;
            color: #111;
        }

        .section-heading-text h2 {
            font-size: 15px;
            font-weight: 600;
            color: #1f1f1f;
            margin-bottom: 4px;
        }

        .section-heading-text p {
            font-size: 11.5px;
            color: #333;
        }

        /* TV-2: Data Guru Grid */
        .teacher-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .teacher-card {
            background-color: #f3f3f3;
            border-radius: 20px;
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            transition: transform 0.2s ease;
        }

        .teacher-card:hover {
            transform: translateY(-3px);
        }

        .avatar-circle {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .avatar-circle i {
            font-size: 46px;
            color: #111;
        }

        .teacher-name {
            font-size: 12.5px;
            font-weight: 500;
            color: #1f1f1f;
            line-height: 1.4;
        }

        /* TV-3: Data Pembuat */
        .creator-profile-row {
            display: flex;
            gap: 28px;
            align-items: stretch;
            margin-bottom: 28px;
        }

        .creator-photo-box {
            width: 175px;
            height: 175px;
            background-color: #efefef;
            border-radius: 22px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: 12px;
            overflow: hidden;
        }

        .creator-bio-card {
            flex: 1;
            background-color: #f3f3f3;
            border-radius: 22px;
            padding: 24px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .creator-bio-card h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #1a1a1a;
        }

        .bio-table {
            border-collapse: collapse;
            font-size: 13px;
            color: #222;
        }

        .bio-table td {
            padding: 5px 0;
        }

        .bio-table td:first-child {
            width: 85px;
        }

        .bio-table td:nth-child(2) {
            width: 18px;
        }

        .about-me-box {
            background-color: #9a9cf5;
            border-radius: 24px;
            padding: 22px 32px;
            color: #1a1a1a;
        }

        .about-me-box h3 {
            font-size: 14px;
            font-weight: 600;
            margin-left: 35px;
            margin-bottom: 10px;
        }

        .about-me-box p {
            font-size: 12.5px;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 850px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 15px;
            }
            .nav-menu {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }
            .sidebar-tagline {
                display: none;
            }
            .cards-row, .teacher-grid {
                grid-template-columns: 1fr;
            }
            .creator-profile-row {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo-box">
            <!-- Emblem Logo SMKN 4 Tasikmalaya -->
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 6 L88 22 V52 C88 74 70 89 50 95 C30 89 12 74 12 52 V22 L50 6 Z" fill="#0077b6" stroke="#ffffff" stroke-width="4"/>
                <circle cx="50" cy="48" r="22" fill="#facc15"/>
                <path d="M25 62 Q50 48 75 62 L70 76 Q50 85 30 76 Z" fill="#16a34a"/>
                <rect x="44" y="34" width="12" height="24" rx="2" fill="#dc2626"/>
                <text x="50" y="24" font-size="8" font-weight="bold" fill="#ffffff" text-anchor="middle">SMKN 4</text>
            </svg>
        </div>

        <div class="school-name">
            SMKN 4<br>Tasikmalaya
        </div>

        <ul class="nav-menu">
            <li class="nav-item active" data-target="beranda">
                <span class="nav-icon"><i class="fa-solid fa-house"></i></span>
                <span class="nav-label">Beranda</span>
            </li>
            <li class="nav-item" data-target="profil">
                <span class="nav-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                <span class="nav-label">Profil Jurusan</span>
            </li>
            <li class="nav-item" data-target="guru">
                <span class="nav-icon"><i class="fa-solid fa-users"></i></span>
                <span class="nav-label">Data Guru</span>
            </li>
            <li class="nav-item" data-target="pembuat">
                <span class="nav-icon"><i class="fa-solid fa-user"></i></span>
                <span class="nav-label">Data Pembuat</span>
            </li>
        </ul>

        <div class="sidebar-tagline">
            PPLG<br>
            Berprestasi<br>
            Berinovasi<br>
            Dan Siap Menghadapi<br>
            Masa Depan
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header -->
        <header class="top-header">
            <div class="header-title">
                <h1>PPLG</h1>
                <p>Pengembangan Perangkat Lunak Dan Gim</p>
            </div>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Cari......" onkeyup="handleSearch()">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </header>

        <!-- TV-1: Halaman Beranda -->
        <section id="beranda" class="content-section active">
            <div class="hero-banner">
                <div class="hero-text">
                    <h2>Jurusan PPLG<br>SMKN 4 Tasikmalaya</h2>
                </div>
                <button class="btn-next" onclick="switchTab('guru')">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

            <div class="cards-row">
                <div class="info-card">
                    <div class="card-header">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <h3>Tentang Jurusan</h3>
                    </div>
                    <p>
                        PPLG (Pengembangan Perangkat Lunak dan Gim) adalah jurusan yang mempelajari pembuatan aplikasi, website, serta pengembangan gim dengan teknologi terkini.
                    </p>
                </div>

                <div class="info-card facilities">
                    <h3>Fasilitas Unggulan</h3>
                    <ul>
                        <li>Lab Komputer</li>
                        <li>Pembelajaran berbasis proyek</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Halaman Profil Jurusan -->
        <section id="profil" class="content-section">
            <div class="inner-container">
                <div class="section-heading">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <div class="section-heading-text">
                        <h2>Profil Jurusan PPLG</h2>
                        <p>Informasi Kompetensi &amp; Fasilitas SMKN 4 Tasikmalaya</p>
                    </div>
                </div>

                <div class="cards-row" style="padding: 0;">
                    <div class="info-card">
                        <div class="card-header">
                            <i class="fa-solid fa-code"></i>
                            <h3>Kompetensi Keahlian</h3>
                        </div>
                        <p>
                            Siswa dibekali keterampilan pemrograman web, aplikasi mobile, basis data, desain antarmuka (UI/UX), serta pengembangan gim interaktif sesuai kebutuhan industri digital.
                        </p>
                    </div>

                    <div class="info-card facilities">
                        <h3>Fasilitas Unggulan</h3>
                        <ul>
                            <li>Lab Komputer</li>
                            <li>Pembelajaran berbasis proyek</li>
                            <li>Akses Internet Kecepatan Tinggi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- TV-2: Halaman Data Guru -->
        <section id="guru" class="content-section">
            <div class="inner-container">
                <div class="section-heading">
                    <i class="fa-solid fa-users"></i>
                    <div class="section-heading-text">
                        <h2>Data Guru</h2>
                        <p>Daftar Guru Jurusan PPLG</p>
                    </div>
                </div>

                <div class="teacher-grid" id="teacherGrid">
                    <div class="teacher-card">
                        <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
                        <div class="teacher-name">Imas Masruroh S.T</div>
                    </div>

                    <div class="teacher-card">
                        <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
                        <div class="teacher-name">Andi Moh Permadi<br>S.Kom</div>
                    </div>

                    <div class="teacher-card">
                        <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
                        <div class="teacher-name">Deni Maulana S.T</div>
                    </div>

                    <div class="teacher-card">
                        <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
                        <div class="teacher-name">Suminar S.Kom,<br>M.Kom</div>
                    </div>

                    <div class="teacher-card">
                        <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
                        <div class="teacher-name">Bintang Anugrahing<br>Widhi S.T</div>
                    </div>

                    <div class="teacher-card">
                        <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
                        <div class="teacher-name">Adi Iasan S.T</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TV-3: Halaman Data Pembuat -->
        <section id="pembuat" class="content-section">
            <div class="inner-container">
                <div class="section-heading">
                    <i class="fa-solid fa-user"></i>
                    <div class="section-heading-text">
                        <h2>Data Pembuat</h2>
                        <p>Informasi Pembuat Website</p>
                    </div>
                </div>

                <div class="creator-profile-row">
                    <div class="creator-photo-box">
                        <!-- Tempat Foto Pembuat -->
                    </div>

                    <div class="creator-bio-card">
                        <h3>Anggraeni Nur Rhamadani</h3>
                        <table class="bio-table">
                            <tr>
                                <td>kelas</td>
                                <td>:</td>
                                <td>XI PPLG 3</td>
                            </tr>
                            <tr>
                                <td>NIS</td>
                                <td>:</td>
                                <td>242510257</td>
                            </tr>
                            <tr>
                                <td>Sekolah</td>
                                <td>:</td>
                                <td>SMKN 4 Tasikmalaya</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="about-me-box">
                    <h3>Tentang Saya</h3>
                    <p>
                        Saya adalah siswi jurusan PPLG di SMKN 4 Tasikmalaya yang memiliki minat di bidang teknologi, khususnya pengembangan aplikasi dan desain UI/UX.
                    </p>
                </div>
            </div>
        </section>
    </div>

    <script>
        const navItems = document.querySelectorAll('.nav-item');
        const sections = document.querySelectorAll('.content-section');

        function switchTab(targetId) {
            navItems.forEach(item => {
                item.classList.toggle('active', item.getAttribute('data-target') === targetId);
            });
            sections.forEach(sec => {
                sec.classList.toggle('active', sec.id === targetId);
            });
        }

        navItems.forEach(item => {
            item.addEventListener('click', () => {
                const target = item.getAttribute('data-target');
                switchTab(target);
            });
        });

        function handleSearch() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const teacherCards = document.querySelectorAll('.teacher-card');
            
            if (query.trim() !== '') {
                switchTab('guru');
            }

            teacherCards.forEach(card => {
                const name = card.innerText.toLowerCase();
                card.style.display = name.includes(query) ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>