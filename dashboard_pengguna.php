<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Resep - My Recipe Collection</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
        }

        .nav-menu a:hover, .nav-menu a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .user-profile:hover {
            background: #f8f9ff;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .dashboard-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 300;
        }

        .dashboard-header p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 30px;
        }

        .search-bar {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            position: relative;
        }

        .search-input {
            flex: 1;
            padding: 15px 20px 15px 50px;
            border: 2px solid #e1e5e9;
            border-radius: 25px 0 0 25px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .search-btn {
            padding: 15px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 0 25px 25px 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--card-color);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card.total::before { background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.favorites::before { background: linear-gradient(90deg, #fa709a 0%, #fee140 100%); }
        .stat-card.categories::before { background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%); }
        .stat-card.recent::before { background: linear-gradient(90deg, #a8edea 0%, #fed6e3 100%); }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .category-filter {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .filter-btn:hover, .filter-btn.active {
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            transform: translateY(-2px);
        }

        .recipes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .recipe-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            cursor: pointer;
        }

        .recipe-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .recipe-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }

        .recipe-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, 
                rgba(102, 126, 234, 0.8) 0%, 
                rgba(118, 75, 162, 0.8) 100%);
            z-index: 1;
        }

        .recipe-image i {
            position: relative;
            z-index: 2;
        }

        .recipe-content {
            padding: 25px;
        }

        .recipe-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .recipe-description {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .recipe-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #888;
        }

        .recipe-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .recipe-tags {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .tag {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .recipe-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-recipe {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-favorite {
            background: transparent;
            color: #ff6b6b;
            border: 2px solid #ff6b6b;
        }

        .btn-favorite:hover, .btn-favorite.active {
            background: #ff6b6b;
            color: white;
        }

        .floating-add-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(67, 233, 123, 0.4);
            transition: all 0.3s ease;
            z-index: 50;
        }

        .floating-add-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 35px rgba(67, 233, 123, 0.6);
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .dashboard-header h1 {
                font-size: 2rem;
            }

            .search-bar {
                flex-direction: column;
                max-width: 100%;
            }

            .search-input {
                border-radius: 25px;
                margin-bottom: 10px;
            }

            .search-btn {
                border-radius: 25px;
            }

            .recipes-grid {
                grid-template-columns: 1fr;
            }

            .category-filter {
                gap: 10px;
            }

            .filter-btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            transform: scale(0.7);
            transition: transform 0.3s ease;
        }

        .modal.show .modal-content {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .ingredients-list {
            list-style: none;
            margin-bottom: 20px;
        }

        .ingredients-list li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ingredients-list li:before {
            content: '✓';
            color: #43e97b;
            font-weight: bold;
        }

        .instructions {
            line-height: 1.6;
            color: #666;
        }

        .animation-fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-utensils"></i>
                <span>My Recipe</span>
            </div>
            <ul class="nav-menu">
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="#">Resep Saya</a></li>
                <li><a href="#">Favorit</a></li>
                <li><a href="#">Kategori</a></li>
            </ul>
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <span>Ahmad</span>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header animation-fade-in">
            <h1><i class="fas fa-chef-hat"></i> Dashboard Resep</h1>
            <p>Temukan dan kelola koleksi resep favorit Anda</p>
            
            <div class="search-bar">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Cari resep makanan..." id="searchInput">
                <button class="search-btn" onclick="searchRecipes()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <div class="stats-grid animation-fade-in" style="animation-delay: 0.2s;">
            <div class="stat-card total">
                <div class="stat-number" id="totalRecipes">24</div>
                <div class="stat-label">Total Resep</div>
            </div>
            <div class="stat-card favorites">
                <div class="stat-number" id="favoriteRecipes">8</div>
                <div class="stat-label">Favorit</div>
            </div>
            <div class="stat-card categories">
                <div class="stat-number" id="totalCategories">6</div>
                <div class="stat-label">Kategori</div>
            </div>
            <div class="stat-card recent">
                <div class="stat-number" id="recentRecipes">3</div>
                <div class="stat-label">Baru Ditambah</div>
            </div>
        </div>

        <h2 class="section-title animation-fade-in" style="animation-delay: 0.4s;">
            <i class="fas fa-fire"></i> Resep Populer
        </h2>

        <div class="category-filter animation-fade-in" style="animation-delay: 0.5s;">
            <button class="filter-btn active" onclick="filterRecipes('all')">Semua</button>
            <button class="filter-btn" onclick="filterRecipes('makanan-utama')">Makanan Utama</button>
            <button class="filter-btn" onclick="filterRecipes('cemilan')">Cemilan</button>
            <button class="filter-btn" onclick="filterRecipes('minuman')">Minuman</button>
            <button class="filter-btn" onclick="filterRecipes('dessert')">Dessert</button>
        </div>

        <div class="recipes-grid" id="recipesGrid">
            <!-- Resep akan dimuat dengan JavaScript -->
        </div>
    </div>

    <button class="floating-add-btn" onclick="showAddRecipeModal()">
        <i class="fas fa-plus"></i>
    </button>

    <!-- Modal Detail Resep -->
    <div class="modal" id="recipeModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Detail Resep</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody">
                <!-- Konten detail resep -->
            </div>
        </div>
    </div>

    <script>
        // Data resep sample
        const recipes = [
            {
                id: 1,
                title: "Nasi Goreng Spesial",
                description: "Nasi goreng dengan bumbu rempah pilihan dan telur mata sapi",
                category: "makanan-utama",
                time: "20 menit",
                difficulty: "Mudah",
                rating: 4.8,
                tags: ["Indonesia", "Pedas", "Praktis"],
                ingredients: ["2 piring nasi putih", "2 butir telur", "3 siung bawang putih", "2 sdm kecap manis", "1 sdt terasi", "Cabai rawit secukupnya"],
                instructions: "1. Panaskan minyak dalam wajan\n2. Tumis bawang putih hingga harum\n3. Masukkan telur, orak-arik\n4. Tambahkan nasi, aduk rata\n5. Beri kecap manis dan bumbu lainnya\n6. Aduk hingga merata dan sajikan",
                isFavorite: true
            },
            {
                id: 2,
                title: "Rendang Daging Sapi",
                description: "Rendang daging sapi khas Padang dengan santan kental",
                category: "makanan-utama",
                time: "3 jam",
                difficulty: "Sulit",
                rating: 4.9,
                tags: ["Padang", "Santan", "Tradisional"],
                ingredients: ["1 kg daging sapi", "400ml santan kental", "5 lembar daun jeruk", "3 batang serai", "Bumbu halus lengkap"],
                instructions: "1. Potong daging sesuai selera\n2. Haluskan semua bumbu\n3. Tumis bumbu hingga harum\n4. Masukkan daging, masak hingga berubah warna\n5. Tuang santan, masak dengan api kecil\n6. Aduk sesekali hingga kuah mengental dan berminyak",
                isFavorite: false
            },
            {
                id: 3,
                title: "Es Teh Manis",
                description: "Minuman segar es teh manis untuk cuaca panas",
                category: "minuman",
                time: "5 menit",
                difficulty: "Mudah",
                rating: 4.5,
                tags: ["Segar", "Manis", "Dingin"],
                ingredients: ["2 kantong teh celup", "3 sdm gula pasir", "200ml air panas", "Es batu secukupnya"],
                instructions: "1. Seduh teh dengan air panas\n2. Tambahkan gula, aduk rata\n3. Biarkan hingga dingin\n4. Tambahkan es batu\n5. Sajikan dalam gelas tinggi",
                isFavorite: true
            },
            {
                id: 4,
                title: "Pisang Goreng Crispy",
                description: "Pisang goreng dengan tepung crispy yang renyah",
                category: "cemilan",
                time: "15 menit",
                difficulty: "Mudah",
                rating: 4.6,
                tags: ["Goreng", "Renyah", "Manis"],
                ingredients: ["5 buah pisang kepok", "100g tepung terigu", "50g tepung beras", "1 sdt garam", "Minyak untuk menggoreng"],
                instructions: "1. Kupas pisang, potong serong\n2. Campur tepung dengan air dan garam\n3. Celupkan pisang ke adonan tepung\n4. Goreng hingga kuning keemasan\n5. Angkat dan tiriskan\n6. Sajikan selagi hangat",
                isFavorite: false
            },
            {
                id: 5,
                title: "Brownies Coklat",
                description: "Brownies coklat yang lembut dan legit dengan topping kacang",
                category: "dessert",
                time: "45 menit",
                difficulty: "Sedang",
                rating: 4.7,
                tags: ["Coklat", "Manis", "Panggang"],
                ingredients: ["200g dark chocolate", "150g butter", "3 butir telur", "100g gula", "75g tepung terigu", "Kacang almond"],
                instructions: "1. Lelehkan coklat dan butter\n2. Kocok telur dan gula hingga mengembang\n3. Campurkan dengan coklat leleh\n4. Tambahkan tepung, aduk rata\n5. Tuang ke loyang, taburi kacang\n6. Panggang 180°C selama 25-30 menit",
                isFavorite: true
            },
            {
                id: 6,
                title: "Gado-Gado Jakarta",
                description: "Gado-gado dengan bumbu kacang khas Jakarta yang gurih",
                category: "makanan-utama",
                time: "30 menit",
                difficulty: "Sedang",
                rating: 4.4,
                tags: ["Sayuran", "Sehat", "Kacang"],
                ingredients: ["Sayuran rebus (kangkung, tauge, wortel)", "Lontong", "Telur rebus", "Kerupuk", "Bumbu kacang"],
                instructions: "1. Rebus semua sayuran\n2. Buat bumbu kacang dengan kacang tanah sangrai\n3. Haluskan kacang dengan cabai dan bumbu\n4. Tata sayuran di piring\n5. Siram dengan bumbu kacang\n6. Tambahkan kerupuk dan telur",
                isFavorite: false
            }
        ];

        let currentFilter = 'all';
        let favoriteCount = recipes.filter(r => r.isFavorite).length;

        // Load recipes saat halaman dimuat
        window.addEventListener('load', function() {
            loadRecipes();
            updateStats();
        });

        function loadRecipes(filter = 'all', searchTerm = '') {
            const grid = document.getElementById('recipesGrid');
            let filteredRecipes = recipes;

            // Filter berdasarkan kategori
            if (filter !== 'all') {
                filteredRecipes = filteredRecipes.filter(recipe => recipe.category === filter);
            }

            // Filter berdasarkan pencarian
            if (searchTerm) {
                filteredRecipes = filteredRecipes.filter(recipe => 
                    recipe.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                    recipe.description.toLowerCase().includes(searchTerm.toLowerCase()) ||
                    recipe.tags.some(tag => tag.toLowerCase().includes(searchTerm.toLowerCase()))
                );
            }

            grid.innerHTML = '';

            filteredRecipes.forEach((recipe, index) => {
                const recipeCard = createRecipeCard(recipe);
                recipeCard.style.opacity = '0';
                recipeCard.style.transform = 'translateY(30px)';
                grid.appendChild(recipeCard);

                // Animasi stagger
                setTimeout(() => {
                    recipeCard.style.transition = 'all 0.6s ease';
                    recipeCard.style.opacity = '1';
                    recipeCard.style.transform = 'translateY(0)';
                }, index * 100);
            });
        }

        function createRecipeCard(recipe) {
            const card = document.createElement('div');
            card.className = 'recipe-card';
            card.onclick = () => showRecipeDetail(recipe);

            const iconMap = {
                'makanan-utama': 'fa-bowl-rice',
                'cemilan': 'fa-cookie-bite',
                'minuman': 'fa-glass-water',
                'dessert': 'fa-ice-cream'
            };

            card.innerHTML = `
                <div class="recipe-image">
                    <i class="fas ${iconMap[recipe.category] || 'fa-utensils'}"></i>
                </div>
                <div class="recipe-content">
                    <h3 class="recipe-title">${recipe.title}</h3>
                    <p class="recipe-description">${recipe.description}</p>
                    <div class="recipe-meta">
                        <span><i class="fas fa-clock"></i> ${recipe.time}</span>
                        <span><i class="fas fa-signal"></i> ${recipe.difficulty}</span>
                        <span><i class="fas fa-star"></i> ${recipe.rating}</span>
                    </div>
                    <div class="recipe-tags">
                        ${recipe.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                    </div>
                    <div class="recipe-actions">
                        <button class="btn-recipe btn-primary">
                            <i class="fas fa-eye"></i> Lihat Resep
                        </button>
                        <button class="btn-recipe btn-favorite ${recipe.isFavorite ? 'active' : ''}" 
                                onclick="event.stopPropagation(); toggleFavorite(${recipe.id})">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
            `;

            return card;
        }

        function filterRecipes(category) {
            currentFilter = category;
            
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            loadRecipes(category, document.getElementById('searchInput').value);
        }

        function searchRecipes() {
            const searchTerm = document.getElementById('searchInput').value;
            loadRecipes(currentFilter, searchTerm);
        }

        // Event listener untuk real-time search
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value;
            if (searchTerm.length >= 2 || searchTerm.length === 0) {
                loadRecipes(currentFilter, searchTerm);
            }
        });

        function toggleFavorite(recipeId) {
            const recipe = recipes.find(r => r.id === recipeId);
            if (recipe) {
                recipe.isFavorite = !recipe.isFavorite;
                favoriteCount = recipes.filter(r => r.isFavorite).length;
                updateStats();
                loadRecipes(currentFilter, document.getElementById('searchInput').value);
                
                // Show notification
                showNotification(
                    recipe.isFavorite ? 'Ditambahkan ke favorit!' : 'Dihapus dari favorit!',
                    recipe.isFavorite ? 'success' : 'info'
                );
            }
        }

        function showRecipeDetail(recipe) {
            const modal = document.getElementById('recipeModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = recipe.title;
            
            modalBody.innerHTML = `
                <div style="margin-bottom: 20px;">
                    <p style="color: #666; font-size: 1.1rem; line-height: 1.6;">
                        ${recipe.description}
                    </p>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 15px; margin-bottom: 25px;">
                    <div style="text-align: center; padding: 15px; background: #f8f9ff; border-radius: 10px;">
                        <i class="fas fa-clock" style="color: #667eea; font-size: 1.2rem; margin-bottom: 8px;"></i>
                        <div style="font-weight: bold; color: #333;">${recipe.time}</div>
                        <div style="font-size: 0.9rem; color: #666;">Waktu</div>
                    </div>
                    <div style="text-align: center; padding: 15px; background: #f8f9ff; border-radius: 10px;">
                        <i class="fas fa-signal" style="color: #667eea; font-size: 1.2rem; margin-bottom: 8px;"></i>
                        <div style="font-weight: bold; color: #333;">${recipe.difficulty}</div>
                        <div style="font-size: 0.9rem; color: #666;">Tingkat</div>
                    </div>
                    <div style="text-align: center; padding: 15px; background: #f8f9ff; border-radius: 10px;">
                        <i class="fas fa-star" style="color: #667eea; font-size: 1.2rem; margin-bottom: 8px;"></i>
                        <div style="font-weight: bold; color: #333;">${recipe.rating}</div>
                        <div style="font-size: 0.9rem; color: #666;">Rating</div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-list-ul" style="color: #667eea;"></i>
                        Bahan-bahan:
                    </h4>
                    <ul class="ingredients-list">
                        ${recipe.ingredients.map(ingredient => `<li>${ingredient}</li>`).join('')}
                    </ul>
                </div>

                <div style="margin-bottom: 20px;">
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-clipboard-list" style="color: #667eea;"></i>
                        Cara Membuat:
                    </h4>
                    <div class="instructions">
                        ${recipe.instructions.split('\n').map((step, index) => 
                            `<div style="margin-bottom: 12px; padding: 10px; background: #f8f9ff; border-radius: 8px;">
                                <strong style="color: #667eea;">Langkah ${index + 1}:</strong> ${step.replace(/^\d+\.\s*/, '')}
                            </div>`
                        ).join('')}
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <h4 style="color: #333; font-size: 1.2rem; margin-bottom: 10px;">Tags:</h4>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        ${recipe.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                    </div>
                </div>

                <div style="text-align: center; margin-top: 25px;">
                    <button class="btn-recipe btn-favorite ${recipe.isFavorite ? 'active' : ''}" 
                            onclick="toggleFavorite(${recipe.id}); closeModal();" 
                            style="margin-right: 10px;">
                        <i class="fas fa-heart"></i> 
                        ${recipe.isFavorite ? 'Hapus dari Favorit' : 'Tambah ke Favorit'}
                    </button>
                    <button class="btn-recipe btn-primary" onclick="shareRecipe(${recipe.id})">
                        <i class="fas fa-share"></i> Bagikan Resep
                    </button>
                </div>
            `;

            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('recipeModal');
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        function updateStats() {
            document.getElementById('totalRecipes').textContent = recipes.length;
            document.getElementById('favoriteRecipes').textContent = favoriteCount;
            document.getElementById('totalCategories').textContent = [...new Set(recipes.map(r => r.category))].length;
            
            // Hitung resep yang ditambahkan dalam 7 hari terakhir (simulasi)
            const recentCount = Math.floor(Math.random() * 5) + 1;
            document.getElementById('recentRecipes').textContent = recentCount;
        }

        function showAddRecipeModal() {
            showNotification('Fitur tambah resep akan segera hadir!', 'info');
        }

        function shareRecipe(recipeId) {
            const recipe = recipes.find(r => r.id === recipeId);
            if (recipe && navigator.share) {
                navigator.share({
                    title: recipe.title,
                    text: recipe.description,
                    url: window.location.href
                });
            } else {
                // Fallback untuk browser yang tidak support Web Share API
                const text = `${recipe.title}\n\n${recipe.description}\n\nLihat resep lengkap di: ${window.location.href}`;
                navigator.clipboard.writeText(text).then(() => {
                    showNotification('Link resep berhasil disalin!', 'success');
                });
            }
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 10px;
                color: white;
                font-weight: 500;
                z-index: 9999;
                transform: translateX(100%);
                transition: transform 0.3s ease;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            `;

            const colors = {
                success: 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)',
                error: 'linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%)',
                info: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)'
            };

            notification.style.background = colors[type] || colors.info;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation' : 'info'}-circle"></i>
                <span style="margin-left: 8px;">${message}</span>
            `;

            document.body.appendChild(notification);

            // Slide in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Slide out and remove
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Close modal when clicking outside
        document.getElementById('recipeModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
            if (e.key === '/' && e.ctrlKey) {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });

        // Smooth scroll untuk floating button
        let lastScrollTop = 0;
        const floatingBtn = document.querySelector('.floating-add-btn');

        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scrolling down
                floatingBtn.style.transform = 'translateY(100px)';
            } else {
                // Scrolling up
                floatingBtn.style.transform = 'translateY(0)';
            }
            
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });

        // Animasi counter untuk statistik
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                if (isNaN(target)) return;
                
                let current = 0;
                const increment = target / 30;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 50);
            });
        }

        // Jalankan animasi counter setelah 1 detik
        setTimeout(animateCounters, 1000);

        // Progressive Web App features
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                // Service worker registration bisa ditambahkan di sini
                console.log('PWA ready');
            });
        }

        // Touch gestures untuk mobile
        let touchStartX = 0;
        let touchStartY = 0;

        document.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        });

        document.addEventListener('touchend', function(e) {
            if (!touchStartX || !touchStartY) return;

            let touchEndX = e.changedTouches[0].clientX;
            let touchEndY = e.changedTouches[0].clientY;

            let diffX = touchStartX - touchEndX;
            let diffY = touchStartY - touchEndY;

            // Swipe right to left untuk next category (minimal swipe distance)
            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                if (diffX > 0) {
                    // Swipe left - next category
                    const activeBtn = document.querySelector('.filter-btn.active');
                    const nextBtn = activeBtn.nextElementSibling;
                    if (nextBtn && nextBtn.classList.contains('filter-btn')) {
                        nextBtn.click();
                    }
                } else {
                    // Swipe right - previous category
                    const activeBtn = document.querySelector('.filter-btn.active');
                    const prevBtn = activeBtn.previousElementSibling;
                    if (prevBtn && prevBtn.classList.contains('filter-btn')) {
                        prevBtn.click();
                    }
                }
            }

            touchStartX = 0;
            touchStartY = 0;
        });
    </script>
</body>
</html>


<!-- 

<html>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
  tiap resep
</div>
<div class="card"> Tambahkan class card untuk styling
  isi resep
</div>

</html> -->