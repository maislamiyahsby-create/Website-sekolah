<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MA Islamiyah Bandar Surabaya - Website Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css">
    <style>
        :root {
            --primary-color: #2c6e9b;
            --secondary-color: #f8f9fa;
            --accent-color: #ffc107;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .section-padding {
            padding: 60px 0;
        }
        
        .map-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 400px;
        }
        
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .news-card {
            height: 100%;
        }
        
        .staff-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .bg-light-custom {
            background-color: #f8f9fa;
        }
        
        .contact-info {
            list-style: none;
            padding: 0;
        }
        
        .contact-info li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .contact-info i {
            background-color: var(--primary-color);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            transform: translateY(-5px);
            background: #1c4e75;
        }
        
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0 20px;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
            text-decoration: underline;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #1c4e75;
            border-color: #1c4e75;
        }
        
        .accent-color {
            color: var(--accent-color);
        }
        
        .map-placeholder {
            background-color: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            flex-direction: column;
            padding: 20px;
            text-align: center;
        }
        
        .map-alternative {
            margin-top: 20px;
        }
        
        /* Logo Styles */
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo {
            height: 60px;
            width: auto;
            margin-right: 15px;
            border-radius: 5px;
        }
        
        .logo-text {
            font-weight: bold;
            font-size: 1.2rem;
            color: white;
        }
        
        .logo-hero {
            max-width: 200px;
            height: auto;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .logo-footer {
            max-width: 150px;
            height: auto;
            margin-bottom: 15px;
        }
        
        /* Gallery Slider Styles */
        .gallery-section {
            background-color: #f8f9fa;
            position: relative;
        }
        
        .gallery-slider {
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            padding: 20px 0;
        }
        
        .gallery-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 0 15px;
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
        }
        
        .gallery-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gallery-item:hover .gallery-caption {
            opacity: 1;
        }
        
        .gallery-title {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        
        .gallery-date {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        /* Slider Controls */
        .slider-controls {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 15px;
        }
        
        .slider-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .slider-btn:hover {
            background-color: #1c4e75;
            transform: scale(1.1);
        }
        
        /* Facebook Button Styles */
        .facebook-btn {
            background-color: #3b5998;
            border-color: #3b5998;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .facebook-btn:hover {
            background-color: #2d4373;
            border-color: #2d4373;
        }
        
        .facebook-btn i {
            margin-right: 8px;
        }
        
        /* Staff Section Styles */
        .staff-section {
            background-color: #f8f9fa;
        }
        
        .staff-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .staff-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .staff-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            border: 4px solid var(--primary-color);
        }
        
        .staff-name {
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .staff-position {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .staff-list {
            list-style: none;
            padding: 0;
        }
        
        .staff-list li {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .staff-list li:last-child {
            border-bottom: none;
        }
        
        .staff-category {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            margin: 30px 0 15px;
            font-weight: bold;
        }
        
        /* Developer Card Styles */
        .developer-card {
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            background: linear-gradient(135deg, #2c6e9b 0%, #1c4e75 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            margin-top: 30px;
        }
        
        .developer-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 5px solid rgba(255,255,255,0.2);
        }
        
        .developer-name {
            font-weight: bold;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .developer-role {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        
        /* Custom dots for slider */
        .tns-nav {
            text-align: center;
            margin: 20px 0;
        }
        
        .tns-nav button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #ccc;
            border: none;
            margin: 0 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .tns-nav button.tns-nav-active {
            background-color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .logo {
                height: 50px;
            }
            
            .logo-text {
                font-size: 1rem;
            }
            
            .logo-hero {
                max-width: 150px;
            }
            
            .gallery-img {
                height: 250px;
            }
            
            .slider-btn {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }
            
            .staff-avatar {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <div class="logo-container">
                <img src="LOGO MA.png" alt="Logo MA Islamiyah Bandar Surabaya" class="logo">
                <span class="logo-text">MA ISLAMIYAH<br>BANDAR SURABAYA</span>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#program">Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#staff">Guru & Staf</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <img src="LOGO MA.png" alt="Logo MA Islamiyah Bandar Surabaya" class="logo-hero">
            <h1 class="display-4 fw-bold">MA ISLAMIYAH BANDAR SURABAYA</h1>
            <p class="lead">Mewujudkan Generasi Unggul, Berkarakter Islami dan Berprestasi</p>
            <div class="mt-4">
                <a href="#about" class="btn btn-primary btn-lg mt-3">Jelajahi Sekolah Kami</a>
                <a href="https://www.facebook.com/groups/1422893317969404/" target="_blank" class="btn btn-lg mt-3 facebook-btn">
                    <i class="fab fa-facebook-f"></i> Facebook Group
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="mb-4">Tentang <span class="accent-color">MA Islamiyah</span></h2>
                    <p class="lead">MA Islamiyah Bandar Surabaya adalah sekolah unggulan yang telah berdiri sejak tahun 1985. Kami berkomitmen untuk memberikan pendidikan terbaik dengan fasilitas modern dan guru-guru yang berpengalaman.</p>
                    <p>Visi kami adalah "Mewujudkan Generasi Unggul, Berkarakter Islami dan Berprestasi". Misi kami adalah memberikan pendidikan yang holistik, mengembangkan bakat siswa, dan membentuk karakter yang kuat berdasarkan nilai-nilai Islam.</p>
                    <div class="mt-4">
                        <div class="d-flex mb-3">
                            <div class="me-4">
                                <i class="fas fa-user-graduate fa-2x accent-color"></i>
                            </div>
                            <div>
                                <h5>Akreditasi A</h5>
                                <p>Sekolah dengan akreditasi tertinggi</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="me-4">
                                <i class="fas fa-chalkboard-teacher fa-2x accent-color"></i>
                            </div>
                            <div>
                                <h5>Guru Berpengalaman</h5>
                                <p>Guru-guru profesional dan berpengalaman</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="https://www.facebook.com/groups/1422893317969404/" target="_blank" class="btn facebook-btn">
                            <i class="fab fa-facebook-f"></i> Ikuti Group Facebook Kami
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1569848771194-2dbfe01f4e93?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Gedung Sekolah" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section-padding gallery-section">
        <div class="container">
            <h2 class="text-center mb-5">Galeri <span class="accent-color">Kegiatan</span></h2>
            <p class="text-center mb-5">Berikut adalah dokumentasi kegiatan dan momen penting di MA Islamiyah Bandar Surabaya</p>
            
            <div class="gallery-slider">
                <div class="gallery-item">
                    <img src="13.jpg" alt="Kegiatan Sekolah" class="gallery-img">
                    <div class="gallery-caption">
                        <div class="gallery-title">Kegiatan Belajar Mengajar</div>
                        <div class="gallery-date">Oleh: Dedi Hidayat | 02/05/2025</div>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kegiatan Ekstrakurikuler" class="gallery-img">
                    <div class="gallery-caption">
                        <div class="gallery-title">Kegiatan Ekstrakurikuler</div>
                        <div class="gallery-date">Oleh: Admin | 15/04/2023</div>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Perayaan Hari Besar" class="gallery-img">
                    <div class="gallery-caption">
                        <div class="gallery-title">Perayaan Hari Besar Islam</div>
                        <div class="gallery-date">Oleh: Admin | 10/03/2023</div>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kegiatan Olahraga" class="gallery-img">
                    <div class="gallery-caption">
                        <div class="gallery-title">Kegiatan Olahraga</div>
                        <div class="gallery-date">Oleh: Admin | 05/02/2023</div>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1584697964358-3e14ca57658b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Studi Lapangan" class="gallery-img">
                    <div class="gallery-caption">
                        <div class="gallery-title">Studi Lapangan</div>
                        <div class="gallery-date">Oleh: Admin | 20/01/2023</div>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Acara Sekolah" class="gallery-img">
                    <div class="gallery-caption">
                        <div class="gallery-title">Acara Sekolah</div>
                        <div class="gallery-date">Oleh: Admin | 15/12/2022</div>
                    </div>
                </div>
            </div>
            
            <div class="slider-controls">
                <button class="slider-btn" id="prev-slide">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-btn" id="next-slide">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="text-center mt-5">
                <a href="https://www.facebook.com/groups/1422893317969404/" target="_blank" class="btn btn-lg facebook-btn">
                    <i class="fab fa-facebook-f"></i> Lihat Lebih Banyak di Facebook
                </a>
            </div>
        </div>
    </section>

    <!-- Staff Section -->
    <section id="staff" class="section-padding staff-section">
        <div class="container">
            <h2 class="text-center mb-5">Guru & <span class="accent-color">Staf</span></h2>
            <p class="text-center mb-5">Berikut adalah daftar guru dan staf pengajar di MA Islamiyah Bandar Surabaya</p>
            
            <div class="staff-category">Guru</div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="staff-card">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="FATONI, S.Pd.I" class="staff-avatar">
                        <div class="staff-name">FATONI, S.Pd.I</div>
                        <div class="staff-position">Guru</div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="staff-card">
                        <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="JOKO SUSANTO, S.Pd.I" class="staff-avatar">
                        <div class="staff-name">JOKO SUSANTO, S.Pd.I</div>
                        <div class="staff-position">Guru</div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="staff-card">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="DEDI HIDAYAT, S.Pd" class="staff-avatar">
                        <div class="staff-name">DEDI HIDAYAT, S.Pd</div>
                        <div class="staff-position">Guru</div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="staff-card">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="SLAMET, S.Ag" class="staff-avatar">
                        <div class="staff-name">SLAMET, S.Ag</div>
                        <div class="staff-position">Guru</div>
                    </div>
                </div>
            </div>
            
            <div class="staff-category">Staf</div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="staff-card">
                        <img src="https://randomuser.me/api/portraits/women/23.jpg" alt="FITHRIYANI ALIF FAJRIN, S.Pd" class="staff-avatar">
                        <div class="staff-name">FITHRIYANI ALIF FAJRIN, S.Pd</div>
                        <div class="staff-position">Staf</div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="staff-card">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="WIWIN SUNANI, SE" class="staff-avatar">
                        <div class="staff-name">WIWIN SUNANI, SE</div>
                        <div class="staff-position">Staf</div>
                    </div>
                </div>
            </div>
            
            <div class="staff-category">Daftar Lengkap Guru dan Staf</div>
            <div class="row">
                <div class="col-md-6">
                    <ul class="staff-list">
                        <li><span>FATONI, S.Pd.I</span> <span class="staff-position">Guru</span></li>
                        <li><span>JOKO SUSANTO, S.Pd.I</span> <span class="staff-position">Guru</span></li>
                        <li><span>AHMAD MUZAKI</span> <span class="staff-position">Guru</span></li>
                        <li><span>NURUL HUDA, S.Pd.I</span> <span class="staff-position">Guru</span></li>
                        <li><span>FITHRIYANI ALIF FAJRIN, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>DHARMA SOFIANA RIDHA, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>WIWIN SUNANI, SE</span> <span class="staff-position">Staf</span></li>
                        <li><span>UMI ROHAYATI, S.Pd</span> <span class="staff-position">Guru</span></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="staff-list">
                        <li><span>M. ABDUL FATHONI, S.Pd.I</span> <span class="staff-position">Guru</span></li>
                        <li><span>SLAMET, S.Ag</span> <span class="staff-position">Guru</span></li>
                        <li><span>DEDI HIDAYAT, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>AHMAD KOLIS, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>REVA DWI PERTIWI, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>DEVITA SARI, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>TUTI HANDAYANI, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>LELA GUSMINI SARI, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>MUHAMAD NUR, S.Pd</span> <span class="staff-position">Guru</span></li>
                        <li><span>AHMAD ROSIDIN, S.Pd</span> <span class="staff-position">Guru</span></li>
                    </ul>
                </div>
            </div>
            
            <!-- Developer Section -->
            <div class="developer-card">
                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="Andri Juansyah" class="developer-avatar">
                <div class="developer-name">ANDRI JUANSYAH</div>
                <div class="developer-role">Pembuat Website</div>
                <p>Website ini dikembangkan oleh Andri Juansyah untuk MA Islamiyah Bandar Surabaya</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="section-padding bg-light-custom">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">Lokasi <span class="accent-color">Sekolah</span></h2>
                    <p>MA Islamiyah Bandar Surabaya berlokasi di daerah yang strategis dan mudah dijangkau dari berbagai penjuru kota. Kami dengan bangga melayani masyarakat dengan memberikan pendidikan terbaik.</p>
                    <div class="mt-4">
                        <ul class="contact-info">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <h5>Alamat</h5>
                                    <p>Jl. Pendidikan No. 123, Bandar Surabaya, Lampung Tengah</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-clock"></i>
                                <div>
                                    <h5>Jam Operasional</h5>
                                    <p>Senin - Jumat: 07:00 - 16:00 WIB</p>
                                    <p>Sabtu: 08:00 - 12:00 WIB</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="map-container">
                        <!-- Alternatif 1: Static Map Image -->
                        <div id="static-map">
                            <img src="https://maps.googleapis.com/maps/api/staticmap?center=-4.6840413,105.7165844&zoom=15&size=600x400&markers=color:red%7Clabel:S%7C-4.6840413,105.7165844&key=AIzaSyCew2xMYBG6Q_2Mb7QZ0_2eOZxQwq9ZfJ4" alt="Peta Lokasi MA Islamiyah Bandar Surabaya" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        
                        <!-- Alternatif 2: Placeholder dengan link -->
                        <div id="map-alternative" class="map-placeholder" style="display: none;">
                            <i class="fas fa-map-marked-alt fa-3x mb-3" style="color: #2c6e9b;"></i>
                            <h4>Peta Tidak Dapat Dimuat</h4>
                            <p>Silakan klik tombol di bawah untuk melihat lokasi sekolah di Google Maps</p>
                            <a href="https://www.google.com/maps/search/MAPS+MA+ISLAMIYAH+BANDAR+SURABAYA/@-4.684041極力3,105.7165844,15.96z?entry=ttu" target="_blank" class="btn btn-primary mt-2">
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Section -->
    <section id="program" class="section-padding">
        <div class="container">
            <h2 class="text-center mb-5">Program <span class="accent-color">Unggulan</span></h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-quran fa-3x accent-color mb-3"></i>
                            <h4 class="card-title">Tahfizh Al-Qur'an</h4>
                            <p class="card-text">Program menghafal Al-Qur'an dengan target hafalan 3 juz selama masa studi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-language fa-3x accent-color mb-3"></i>
                            <h4 class="card-title">Bahasa Asing</h4>
                            <p class="card-text">Penguasaan bahasa Arab dan Inggris untuk persiapan studi lanjut dan globalisasi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-laptop-code fa-3x accent-color mb-3"></i>
                            <h4 class="card-title">IT & Robotika</h4>
                            <p class="card-text">Pengenalan dan pengembangan kemampuan di bidang teknologi informasi dan robotika.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding bg-light-custom">
        <div class="container">
            <h2 class="text-center mb-5">Hubungi <span class="accent-color">Kami</span></h2>
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Kirim Pesan</h4>
                            <form>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Informasi Kontak</h4>
                            <ul class="contact-info">
                                <li>
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <h5>Alamat</h5>
                                        <p>Jl. Pendidikan No. 123, Bandar Surabaya, Lampung Tengah</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-phone"></i>
                                    <div>
                                        <h5>Telepon</h5>
                                        <p>(0721) 1234-5678</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <h5>Email</h5>
                                        <p>info@maislamiyah.sch.id</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fab fa-facebook"></i>
                                    <div>
                                        <h5>Facebook</h5>
                                        <p>
                                            <a href="https://www.facebook.com/groups/1422893317969404/" target="_blank" style="color: #3b5998; text-decoration: none;">
                                                Group MA Islamiyah Bandar Surabaya
                                            </a>
                                        </p>
                                    </div>
                                </li>
                            </ul>
                            <div class="mt-4">
                                <h5>Ikuti Kami</h5>
                                <div class="social-links mt-3">
                                    <a href="https://www.facebook.com/groups/142289331796極力4/" target="_blank">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-極力4 mb-lg-0">
                    <img src="LOGO MA.png" alt="Logo MA Islamiyah Bandar Surabaya" class="logo-footer">
                    <h5>MA Islamiyah Bandar Surabaya</h5>
                    <p>Mewujudkan Generasi Unggul, Berkarakter Islami dan Berprestasi</p>
                    <div class="social-links mt-3">
                        <a href="https://www.facebook.com/groups/1422893317969404/" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>Tautan Cepat</h5>
                    <ul class="footer-links">
                        <li><a href="#">Beranda</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#program">Program</a></li>
                       極力<li><a href="#gallery">Galeri</a></li>
                        <li><a href="#staff">Guru & Staf</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Kontak Kami</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Jl. Pendidikan No. 123, Bandar Surabaya</li>
                        <li><i class="fas fa-phone me-2"></極力> (0721) 1234-5678</li>
                        <li><i class="fas fa-envelope me-2"></i> info@maislamiyah.sch.id</li>
                        <li>
                            <i class="fab fa-facebook me-2"></i> 
                            <a href="https://www.facebook.com/groups/1422893317969404/" target="_blank" style="color: #ddd; text-decoration: none;">
                                Facebook Group
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="mt-4 mb-4" style="border-color: rgba(255,255,255,0.1)">
            <div class="text-center">
                <p>&copy; 2023 MA Islamiyah Bandar Surabaya. Semua Hak Dilindungi.</p>
                <p>Website dikembangkan oleh <strong>Andri Juansyah</strong></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>
    
    <script>
        // Initialize gallery slider
        document.addEventListener('DOMContentLoaded', function() {
            const slider = tns({
                container: '.gallery-slider',
                items: 1,
                slideBy: 1,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayButtonOutput: false,
                controls: false,
                nav: true,
                responsive: {
                    640: {
                        items: 2
                    },
                    992: {
                        items: 3
                    }
                }
            });
            
            // Custom controls
            document.getElementById('prev-slide').addEventListener('click', function() {
                slider.goTo('prev');
            });
            
            document.getElementById('next-slide').addEventListener('click', function() {
                slider.goTo('next');
            });
            
            // Fallback jika static map tidak berhasil dimuat
            const staticMap = document.getElementById('static-map');
            const mapAlternative = document.getElementById('map-alternative');
            
            if (staticMap) {
                staticMap.querySelector('img').onerror = function() {
                    staticMap.style.display = 'none';
                    if (mapAlternative) mapAlternative.style.display = 'flex';
                };
            }
        });
    </script>
</body>
</html>