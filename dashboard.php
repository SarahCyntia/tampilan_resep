<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php';

// Ambil statistik
$total_users_query = "SELECT COUNT(*) as total FROM users";
$total_users_result = $conn->query($total_users_query);
$total_users = $total_users_result->fetch_assoc()['total'];

$recent_users_query = "SELECT COUNT(*) as recent FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
$recent_users_result = $conn->query($recent_users_query);
$recent_users = $recent_users_result->fetch_assoc()['recent'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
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
            padding: 20px;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            gap: 25px;
            grid-template-columns: 1fr;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        }

        .welcome-card h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 300;
        }

        .user-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin: 20px 0;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%);
            border-radius: 15px;
            border-left: 5px solid #667eea;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .user-details h3 {
            color: #333;
            margin-bottom: 5px;
            font-size: 1.2rem;
        }

        .user-details p {
            color: #666;
            font-size: 0.9rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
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
            background: var(--card-color, linear-gradient(90deg, #4facfe 0%, #00f2fe 100%));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card.users-card::before {
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card.recent-card::before {
            background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
        }

        .stat-card.active-card::before {
            background: linear-gradient(90deg, #fa709a 0%, #fee140 100%);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }

        .users-card .stat-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .recent-card .stat-icon {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .active-card .stat-icon {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
            font-weight: 500;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--menu-color, linear-gradient(90deg, #667eea 0%, #764ba2 100%));
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: inherit;
        }

        .menu-card.view-users::before {
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        }

        .menu-card.add-user::before {
            background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
        }

        .menu-card.edit-profile::before {
            background: linear-gradient(90deg, #fa709a 0%, #fee140 100%);
        }

        .menu-card.logout::before {
            background: linear-gradient(90deg, #ff6b6b 0%, #ee5a24 100%);
        }

        .menu-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: white;
        }

        .view-users .menu-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .add-user .menu-icon {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .edit-profile .menu-icon {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .logout .menu-icon {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        }

        .menu-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .menu-description {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .time-display {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin-top: 20px;
        }

        .time-display h4 {
            color: #333;
            margin-bottom: 10px;
        }

        .current-time {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }

            .welcome-card {
                padding: 25px;
            }

            .welcome-card h2 {
                font-size: 2rem;
            }

            .user-info {
                flex-direction: column;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stat-card, .menu-card {
                padding: 20px;
            }
        }

        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) { width: 10px; height: 10px; left: 10%; animation-delay: -0.5s; }
        .particle:nth-child(2) { width: 8px; height: 8px; left: 20%; animation-delay: -1s; }
        .particle:nth-child(3) { width: 12px; height: 12px; left: 30%; animation-delay: -1.5s; }
        .particle:nth-child(4) { width: 6px; height: 6px; left: 40%; animation-delay: -2s; }
        .particle:nth-child(5) { width: 14px; height: 14px; left: 50%; animation-delay: -2.5s; }
        .particle:nth-child(6) { width: 8px; height: 8px; left: 60%; animation-delay: -3s; }
        .particle:nth-child(7) { width: 10px; height: 10px; left: 70%; animation-delay: -3.5s; }
        .particle:nth-child(8) { width: 12px; height: 12px; left: 80%; animation-delay: -4s; }
        .particle:nth-child(9) { width: 6px; height: 6px; left: 90%; animation-delay: -4.5s; }

        @keyframes float {
            0%, 100% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10%, 90% { opacity: 1; }
            50% { transform: translateY(-10vh) rotate(180deg); }
        }

        .welcome-animation {
            opacity: 0;
            transform: translateY(30px);
            animation: slideInUp 0.8s ease forwards;
        }

        .stats-animation {
            opacity: 0;
            transform: translateY(30px);
            animation: slideInUp 0.8s ease forwards 0.2s;
        }

        .menu-animation {
            opacity: 0;
            transform: translateY(30px);
            animation: slideInUp 0.8s ease forwards 0.4s;
        }

        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="floating-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="dashboard-container">
        <div class="welcome-card welcome-animation">
            <h2><i class="fas fa-crown"></i> Selamat Datang!</h2>
            
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h3><?php echo htmlspecialchars($_SESSION['nama']); ?></h3>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                </div>
            </div>

            <div class="time-display">
                <h4><i class="fas fa-clock"></i> Waktu Saat Ini</h4>
                <div class="current-time" id="currentTime"></div>
            </div>
        </div>

        <div class="stats-grid stats-animation">
            <div class="stat-card users-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div class="stat-label">Total Pengguna</div>
            </div>

            <div class="stat-card recent-card">
                <div class="stat-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stat-number"><?php echo $recent_users; ?></div>
                <div class="stat-label">Pengguna Baru (7 hari)</div>
            </div>

            <div class="stat-card active-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number">Online</div>
                <div class="stat-label">Status Sistem</div>
            </div>
        </div>

        <div class="menu-grid menu-animation">
            <a href="view_users.php" class="menu-card view-users">
                <div class="menu-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="menu-title">Lihat Semua User</div>
                <div class="menu-description">Kelola dan pantau semua pengguna yang terdaftar dalam sistem</div>
            </a>

            <a href="add_user.php" class="menu-card add-user">
                <div class="menu-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="menu-title">Tambah User Baru</div>
                <div class="menu-description">Daftarkan pengguna baru ke dalam sistem dengan mudah</div>
            </a>

            <a href="edit_user.php" class="menu-card edit-profile">
                <div class="menu-icon">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="menu-title">Edit Profile</div>
                <div class="menu-description">Ubah informasi profil dan pengaturan akun Anda</div>
            </a>

            <a href="logout.php" class="menu-card logout" onclick="return confirmLogout()">
                <div class="menu-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div class="menu-title">Logout</div>
                <div class="menu-description">Keluar dari sistem dan akhiri sesi Anda dengan aman</div>
            </a>
        </div>
    </div>

    <script>
        // Update waktu real-time
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: 'Asia/Jakarta'
            };
            document.getElementById('currentTime').textContent = now.toLocaleDateString('id-ID', options);
        }

        // Update setiap detik
        setInterval(updateTime, 1000);
        updateTime(); // Panggil langsung saat load

        // Konfirmasi logout
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin keluar dari sistem?');
        }

        // Animasi counter untuk statistik
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                if (isNaN(target)) return;
                
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 30);
            });
        }

        // Jalankan animasi setelah halaman load
        window.addEventListener('load', () => {
            setTimeout(animateCounters, 1000);
        });

        // Efek parallax sederhana untuk kartu
        document.addEventListener('mousemove', (e) => {
            const cards = document.querySelectorAll('.menu-card, .stat-card');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const cardX = rect.left + rect.width / 2;
                const cardY = rect.top + rect.height / 2;
                
                const rotateX = (y - cardY / window.innerHeight) * 5;
                const rotateY = (x - cardX / window.innerWidth) * 5;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });
        });

        // Reset transform saat mouse leave
        document.addEventListener('mouseleave', () => {
            const cards = document.querySelectorAll('.menu-card, .stat-card');
            cards.forEach(card => {
                card.style.transform = '';
            });
        });
    </script>
</body>
</html>