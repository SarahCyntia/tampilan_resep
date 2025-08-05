<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php';

$message = "";
$user_data = null;

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Ambil data user berdasarkan ID
    $stmt = $conn->prepare("SELECT id, nama, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
    } else {
        $message = "<p style='color: red;'>User tidak ditemukan!</p>";
    }
    $stmt->close();
}

// Proses update data
if ($_POST && $user_data) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $id = (int)$_POST['id'];
    
    // Cek apakah email sudah digunakan user lain
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $check_email->bind_param("si", $email, $id);
    $check_email->execute();
    $email_result = $check_email->get_result();
    
    if ($email_result->num_rows > 0) {
        $message = "<div class='alert alert-error'><i class='fas fa-exclamation-triangle'></i> Email sudah digunakan user lain!</div>";
    } else {
        // Update password jika diisi
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET nama = ?, email = ?, password = ? WHERE id = ?");
            $update_stmt->bind_param("sssi", $nama, $email, $password, $id);
        } else {
            $update_stmt = $conn->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?");
            $update_stmt->bind_param("ssi", $nama, $email, $id);
        }
        
        if ($update_stmt->execute()) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Data berhasil diupdate!</div>";
            // Refresh data user
            $user_data['nama'] = $nama;
            $user_data['email'] = $email;
        } else {
            $message = "<div class='alert alert-error'><i class='fas fa-times-circle'></i> Error: " . $update_stmt->error . "</div>";
        }
        $update_stmt->close();
    }
    $check_email->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .header h2 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .form-container {
            padding: 40px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
            color: white;
        }

        .alert-error {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }

        .form-group label i {
            margin-right: 8px;
            color: #667eea;
        }

        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }

        .form-control:hover {
            border-color: #4facfe;
        }

        .password-note {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        }

        .user-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
        }

        .user-info h4 {
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info p {
            color: #666;
            margin: 5px 0;
        }

        .error-message {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .error-message i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #ff6b6b;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }

            .header h2 {
                font-size: 2rem;
            }

            .form-container {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
            }
        }

        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .form-animation {
            opacity: 0;
            transform: translateY(20px);
            animation: slideUp 0.6s ease forwards;
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-user-edit"></i> Edit User</h2>
            <p>Ubah informasi pengguna sistem</p>
        </div>

        <div class="form-container">
            <?php if ($user_data): ?>
                <div class="user-info form-animation">
                    <h4><i class="fas fa-info-circle"></i> Informasi User</h4>
                    <p><strong>ID:</strong> #<?php echo $user_data['id']; ?></p>
                    <p><strong>Nama Saat Ini:</strong> <?php echo htmlspecialchars($user_data['nama']); ?></p>
                    <p><strong>Email Saat Ini:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p>
                </div>

                <?php echo $message; ?>

                <form method="POST" class="form-animation" style="animation-delay: 0.2s;">
                    <input type="hidden" name="id" value="<?php echo $user_data['id']; ?>">
                    
                    <div class="form-group">
                        <label for="nama">
                            <i class="fas fa-user"></i> Nama Lengkap
                        </label>
                        <input type="text" 
                               id="nama" 
                               name="nama" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($user_data['nama']); ?>" 
                               required
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($user_data['email']); ?>" 
                               required
                               placeholder="Masukkan email">
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password Baru
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control" 
                               placeholder="Kosongkan jika tidak ingin mengubah password"
                               minlength="6">
                        <div class="password-note">
                            <i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah password
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                        <a href="view_users.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>

            <?php else: ?>
                <div class="error-message">
                    <i class="fas fa-user-slash"></i>
                    <h3>User Tidak Ditemukan</h3>
                    <p>User yang Anda cari tidak ditemukan atau sudah dihapus.</p>
                    <div style="margin-top: 20px;">
                        <a href="view_users.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Data Users
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (nama.length < 2) {
                alert('Nama harus minimal 2 karakter!');
                e.preventDefault();
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Format email tidak valid!');
                e.preventDefault();
                return;
            }

            // Show loading
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;
        });

        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }, 5000);
        });
    </script>
</body>
</html>