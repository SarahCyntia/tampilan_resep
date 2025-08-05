<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Resep Makanan DapuerKita</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #c53030;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }

        .nav-links a:hover {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
            transform: translateY(-2px);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .profile-pic:hover {
            transform: scale(1.1);
        }

        .hero-section {
            text-align: center;
            padding: 4rem 2rem;
            color: white;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto 2rem;
            position: relative;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .search-box {
            width: 100%;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            outline: none;
            transition: all 0.3s ease;
        }

        .search-box:focus {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-50%) scale(1.05);
        }

        .category-select {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .category-select:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .card-description {
            color: #666;
            line-height: 1.6;
        }

        .popular-recipes {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .section-title {
            font-size: 2rem;
            font-weight: bold;
            color: #c53030;
            text-align: center;
            margin-bottom: 2rem;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .recipe-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .recipe-image {
            width: 100%;
            height: 150px;
            background: linear-gradient(45deg, #ff9a9e, #fecfef);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .recipe-content {
            padding: 1rem;
        }

        .recipe-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .recipe-meta {
            color: #666;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
        }

        .chef-mascot {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: bounce 2s infinite;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .chef-mascot:hover {
            transform: scale(1.1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            margin: 2rem 0;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .stat-item {
            text-align: center;
            background: rgba(255, 255, 255, 0.9);
            padding: 1.5rem;
            border-radius: 15px;
            min-width: 150px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #c53030;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }

        /* User Dashboard Styles */
        .user-dashboard {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .dashboard-title {
            font-size: 2rem;
            color: #6366f1;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .dashboard-subtitle {
            color: #666;
            margin-bottom: 2rem;
        }

        .dashboard-search {
            max-width: 500px;
            margin: 0 auto;
            position: relative;
            margin-bottom: 2rem;
        }

        .dashboard-search-input {
            width: 100%;
            padding: 1rem 3rem 1rem 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .dashboard-search-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .dashboard-search-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: #6366f1;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dashboard-search-btn:hover {
            background: #4f46e5;
            transform: translateY(-50%) scale(1.1);
        }

        .user-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .user-stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .user-stat-card:nth-child(2) {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .user-stat-card:nth-child(3) {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .user-stat-card:nth-child(4) {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .user-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .popular-section {
            margin-top: 2rem;
        }

        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .filter-tab {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 25px;
            background: #f3f4f6;
            color: #666;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filter-tab.active,
        .filter-tab:hover {
            background: #6366f1;
            color: white;
            transform: translateY(-2px);
        }

        .user-recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .user-recipe-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .user-recipe-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .recipe-image-placeholder {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }

        .user-recipe-content {
            padding: 1.5rem;
        }

        .user-recipe-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .user-recipe-desc {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        .recipe-meta-info {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: #666;
        }

        .recipe-tags {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .tag {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            color: white;
        }

        .tag-tradisional { background: #ef4444; }
        .tag-pedas { background: #f97316; }
        .tag-praktis { background: #10b981; }
        .tag-premium { background: #8b5cf6; }
        .tag-segar { background: #06b6d4; }
        .tag-manis { background: #ec4899; }
        .tag-cepat { background: #84cc16; }

        .recipe-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-action {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-view {
            background: #6366f1;
            color: white;
            flex: 1;
        }

        .btn-view:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

        .btn-favorite {
            background: #f3f4f6;
            color: #666;
            padding: 0.75rem;
            min-width: 45px;
        }

        .btn-favorite.active {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-favorite:hover {
            transform: scale(1.1);
        }
            .nav-links {
                display: none;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .search-container {
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">🍳 DapuerKita</a>
            <ul class="nav-links">
                <li><a href="#beranda" onclick="showSection('home')">Beranda</a></li>
                <li><a href="#dashboard" onclick="showSection('dashboard')">Dashboard</a></li>
                <li><a href="#resep">Resep Saya</a></li>
                <li><a href="#favorit">Favorit</a></li>
                <li><a href="#kategori">Kategori</a></li>
            </ul>
            <div class="user-profile">
                <span style="margin-right: 1rem; color: #666;">Ahmad</span>
                <div class="profile-pic" onclick="toggleProfile()">A</div>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <h1 class="hero-title">Resep Makanan<br>DapuerKita</h1>
        <p class="hero-subtitle">Kamu mau masak tapi bingung caranya? Atau bingung bahanya apa aja?<br>Tepat sekali! Web ini membantu kamu untuk mencari berbagai resep.<br>Have a nice day!</p>
        
        <div class="search-container">
            <input type="text" class="search-box" placeholder="Cari resep favorit kamu..." id="searchInput">
            <button class="search-btn" onclick="searchRecipe()">Cari</button>
        </div>
        
        <select class="category-select" onchange="filterCategory(this.value)">
            <option value="">Pilih Kategori</option>
            <option value="sarapan">Sarapan</option>
            <option value="makan-siang">Makan Siang</option>
            <option value="makan-malam">Makan Malam</option>
            <option value="cemilan">Cemilan</option>
            <option value="dessert">Dessert</option>
        </select>
    </section>

    <main class="main-content">
        <!-- User Dashboard Section -->
        <div class="user-dashboard" id="userDashboard" style="display: none;">
            <div class="dashboard-header">
                <h2 class="dashboard-title">Dashboard Resep</h2>
                <p class="dashboard-subtitle">Temukan dan kelola koleksi resep favorit Anda</p>
                
                <div class="dashboard-search">
                    <input type="text" placeholder="Cari resep makanan..." class="dashboard-search-input">
                    <button class="dashboard-search-btn">🔍</button>
                </div>
            </div>

            <div class="user-stats">
                <div class="user-stat-card">
                    <div class="stat-number">6</div>
                    <div class="stat-label">Total Resep</div>
                </div>
                <div class="user-stat-card">
                    <div class="stat-number">1</div>
                    <div class="stat-label">Favorit</div>
                </div>
                <div class="user-stat-card">
                    <div class="stat-number">4</div>
                    <div class="stat-label">Kategori</div>
                </div>
                <div class="user-stat-card">
                    <div class="stat-number">1</div>
                    <div class="stat-label">Baru Ditambah</div>
                </div>
            </div>

            <div class="popular-section">
                <h3 class="section-title">⭐ Resep Populer</h3>
                
                <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterRecipes('semua')">Semua</button>
                    <button class="filter-tab" onclick="filterRecipes('makanan-utama')">Makanan Utama</button>
                    <button class="filter-tab" onclick="filterRecipes('cemilan')">Cemilan</button>
                    <button class="filter-tab" onclick="filterRecipes('minuman')">Minuman</button>
                    <button class="filter-tab" onclick="filterRecipes('dessert')">Dessert</button>
                </div>

                <div class="user-recipe-grid">
                    <div class="user-recipe-card">
                        <div class="recipe-image-placeholder">🍚</div>
                        <div class="user-recipe-content">
                            <h4 class="user-recipe-title">Nasi Goreng Spesial</h4>
                            <p class="user-recipe-desc">Nasi goreng dengan bumbu rempah pilihan dan telur mata sapi</p>
                            <div class="recipe-meta-info">
                                <span class="recipe-time">⏱️ 20 menit</span>
                                <span class="recipe-difficulty">🔥 Mudah</span>
                                <span class="recipe-rating">⭐ 4.8</span>
                            </div>
                            <div class="recipe-tags">
                                <span class="tag tag-tradisional">Tradisional</span>
                                <span class="tag tag-pedas">Pedas</span>
                                <span class="tag tag-praktis">Praktis</span>
                            </div>
                            <div class="recipe-actions">
                                <button class="btn-action btn-view" onclick="viewRecipe('nasi-goreng')">👁️ Lihat Resep</button>
                                <button class="btn-action btn-favorite">❤️</button>
                            </div>
                        </div>
                    </div>

                    <div class="user-recipe-card">
                        <div class="recipe-image-placeholder">🥩</div>
                        <div class="user-recipe-content">
                            <h4 class="user-recipe-title">Rendang Daging Sapi</h4>
                            <p class="user-recipe-desc">Rendang daging sapi khas Padang dengan santan kental</p>
                            <div class="recipe-meta-info">
                                <span class="recipe-time">⏱️ 3 jam</span>
                                <span class="recipe-difficulty">🔥 Sulit</span>
                                <span class="recipe-rating">⭐ 4.9</span>
                            </div>
                            <div class="recipe-tags">
                                <span class="tag tag-tradisional">Tradisional</span>
                                <span class="tag tag-pedas">Pedas</span>
                                <span class="tag tag-premium">Premium</span>
                            </div>
                            <div class="recipe-actions">
                                <button class="btn-action btn-view" onclick="viewRecipe('rendang')">👁️ Lihat Resep</button>
                                <button class="btn-action btn-favorite active">❤️</button>
                            </div>
                        </div>
                    </div>

                    <div class="user-recipe-card">
                        <div class="recipe-image-placeholder">🥤</div>
                        <div class="user-recipe-content">
                            <h4 class="user-recipe-title">Es Teh Manis</h4>
                            <p class="user-recipe-desc">Minuman segar es teh manis untuk cuaca panas</p>
                            <div class="recipe-meta-info">
                                <span class="recipe-time">⏱️ 5 menit</span>
                                <span class="recipe-difficulty">🔥 Mudah</span>
                                <span class="recipe-rating">⭐ 4.5</span>
                            </div>
                            <div class="recipe-tags">
                                <span class="tag tag-segar">Segar</span>
                                <span class="tag tag-manis">Manis</span>
                                <span class="tag tag-cepat">Cepat</span>
                            </div>
                            <div class="recipe-actions">
                                <button class="btn-action btn-view" onclick="viewRecipe('es-teh')">👁️ Lihat Resep</button>
                                <button class="btn-action btn-favorite">❤️</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats-container" id="homeStats">
            <div class="stat-item">
                <div class="stat-number">1,250+</div>
                <div class="stat-label">Resep Tersedia</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">45K+</div>
                <div class="stat-label">Pengguna Aktif</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Tingkat Kepuasan</div>
            </div>
        </div>

        <div class="dashboard-grid" id="homeDashboard">
            <div class="dashboard-card">
                <div class="card-icon">🍽️</div>
                <h3 class="card-title">Resep Favorit</h3>
                <p class="card-description">Temukan resep-resep yang paling disukai oleh pengguna lain. Mulai dari masakan tradisional hingga modern.</p>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">⭐</div>
                <h3 class="card-title">Rating Tinggi</h3>
                <p class="card-description">Resep dengan rating terbaik dari komunitas. Dijamin enak dan mudah dibuat!</p>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">⚡</div>
                <h3 class="card-title">Masak Cepat</h3>
                <p class="card-description">Resep praktis untuk kamu yang sibuk. Masakan lezat dalam waktu singkat.</p>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">💰</div>
                <h3 class="card-title">Hemat Budget</h3>
                <p class="card-description">Resep dengan bahan-bahan murah meriah tapi tetap bergizi dan lezat.</p>
            </div>
        </div>

        <div class="popular-recipes" id="homeRecipes">
            <div class="dashboard-card">
                <div class="card-icon">🍽️</div>
                <h3 class="card-title">Resep Favorit</h3>
                <p class="card-description">Temukan resep-resep yang paling disukai oleh pengguna lain. Mulai dari masakan tradisional hingga modern.</p>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">⭐</div>
                <h3 class="card-title">Rating Tinggi</h3>
                <p class="card-description">Resep dengan rating terbaik dari komunitas. Dijamin enak dan mudah dibuat!</p>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">⚡</div>
                <h3 class="card-title">Masak Cepat</h3>
                <p class="card-description">Resep praktis untuk kamu yang sibuk. Masakan lezat dalam waktu singkat.</p>
            </div>
            
            <div class="dashboard-card">
                <div class="card-icon">💰</div>
                <h3 class="card-title">Hemat Budget</h3>
                <p class="card-description">Resep dengan bahan-bahan murah meriah tapi tetap bergizi dan lezat.</p>
            </div>
        </div>

        <div class="popular-recipes">
            <h2 class="section-title">Resep Populer Hari Ini</h2>
            <div class="recipe-grid" id="recipeGrid">
                <div class="recipe-card" onclick="openRecipe('nasi-goreng')">
                    <div class="recipe-image">🍚</div>
                    <div class="recipe-content">
                        <h4 class="recipe-title">Nasi Goreng Spesial</h4>
                        <div class="recipe-meta">
                            <span>⭐ 4.8</span>
                            <span>🕐 20 menit</span>
                        </div>
                    </div>
                </div>
                
                <div class="recipe-card" onclick="openRecipe('rendang')">
                    <div class="recipe-image">🥩</div>
                    <div class="recipe-content">
                        <h4 class="recipe-title">Rendang Daging</h4>
                        <div class="recipe-meta">
                            <span>⭐ 4.9</span>
                            <span>🕐 2 jam</span>
                        </div>
                    </div>
                </div>
                
                <div class="recipe-card" onclick="openRecipe('soto-ayam')">
                    <div class="recipe-image">🍲</div>
                    <div class="recipe-content">
                        <h4 class="recipe-title">Soto Ayam</h4>
                        <div class="recipe-meta">
                            <span>⭐ 4.7</span>
                            <span>🕐 45 menit</span>
                        </div>
                    </div>
                </div>
                
                <div class="recipe-card" onclick="openRecipe('gado-gado')">
                    <div class="recipe-image">🥗</div>
                    <div class="recipe-content">
                        <h4 class="recipe-title">Gado-Gado</h4>
                        <div class="recipe-meta">
                            <span>⭐ 4.6</span>
                            <span>🕐 30 menit</span>
                        </div>
                    </div>
                </div>
                
                <div class="recipe-card" onclick="openRecipe('bakso')">
                    <div class="recipe-image">🍜</div>
                    <div class="recipe-content">
                        <h4 class="recipe-title">Bakso Homemade</h4>
                        <div class="recipe-meta">
                            <span>⭐ 4.8</span>
                            <span>🕐 1 jam</span>
                        </div>
                    </div>
                </div>
                
                <div class="recipe-card" onclick="openRecipe('martabak')">
                    <div class="recipe-image">🥞</div>
                    <div class="recipe-content">
                        <h4 class="recipe-title">Martabak Manis</h4>
                        <div class="recipe-meta">
                            <span>⭐ 4.5</span>
                            <span>🕐 25 menit</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="chef-mascot" onclick="showTip()" title="Klik untuk tips memasak!">
        👨‍🍳
    </div>

    <script>
        function showSection(section) {
            const userDashboard = document.getElementById('userDashboard');
            const homeDashboard = document.getElementById('homeDashboard');
            const homeRecipes = document.getElementById('homeRecipes');
            const homeStats = document.getElementById('homeStats');
            
            if (section === 'dashboard') {
                userDashboard.style.display = 'block';
                homeDashboard.style.display = 'none';
                homeRecipes.style.display = 'none';
                homeStats.style.display = 'none';
            } else {
                userDashboard.style.display = 'none';
                homeDashboard.style.display = 'grid';
                homeRecipes.style.display = 'block';
                homeStats.style.display = 'flex';
            }
        }

        function filterRecipes(category) {
            // Update active tab
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Filter logic would go here
            console.log(`Filtering by: ${category}`);
        }

        function viewRecipe(recipeId) {
            alert(`Membuka detail resep: ${recipeId}`);
        }

        function searchRecipe() {
            const searchTerm = document.getElementById('searchInput').value;
            if (searchTerm.trim()) {
                alert(`Mencari resep: "${searchTerm}"`);
                // Di sini bisa ditambahkan logika pencarian yang sebenarnya
            } else {
                alert('Masukkan kata kunci pencarian terlebih dahulu!');
            }
        }

        function filterCategory(category) {
            if (category) {
                alert(`Menampilkan resep kategori: ${category}`);
                // Di sini bisa ditambahkan logika filter kategori
            }
        }

        function openRecipe(recipeId) {
            alert(`Membuka resep: ${recipeId}`);
            // Di sini bisa ditambahkan navigasi ke halaman detail resep
        }

        function toggleProfile() {
            alert('Menu profil: Pengaturan | Resep Favorit | Keluar');
            // Di sini bisa ditambahkan dropdown menu profil
        }

        function showTip() {
            const tips = [
                "💡 Selalu cuci tangan sebelum memasak!",
                "💡 Siapkan semua bahan sebelum mulai memasak",
                "💡 Gunakan api sedang untuk hasil yang lebih baik",
                "💡 Cicipi makanan sebelum disajikan",
                "💡 Bersihkan peralatan masak setelah digunakan"
            ];
            const randomTip = tips[Math.floor(Math.random() * tips.length)];
            alert(randomTip);
        }

        // Event listener untuk Enter key pada search box
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchRecipe();
            }
        });

        // Animasi pada scroll
        window.addEventListener('scroll', function() {
            const cards = document.querySelectorAll('.dashboard-card, .recipe-card');
            cards.forEach(card => {
                const cardTop = card.getBoundingClientRect().top;
                const cardVisible = 150;
                
                if (cardTop < window.innerHeight - cardVisible) {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }
            });
        });

        // Inisialisasi animasi
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.dashboard-card, .recipe-card');
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease';
            });
        });
    </script>
</body>
</html>