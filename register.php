<?php
include 'config.php';

$message = "";

if ($_POST) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Cek apakah email sudah ada
    $check_email = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $result = $check_email->get_result();
    
    if ($result->num_rows > 0) {
        $message = "<p style='color: red;'>Email sudah terdaftar!</p>";
    } else {
        // Perbaikan: menggunakan "sss" untuk 3 parameter string
        $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $password);
        
        if ($stmt->execute()) {
            $message = "<p style='color: green;'>Pendaftaran berhasil! <a href='login.php'>Login sekarang</a></p>";
        } else {
            $message = "<p style='color: red;'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
    $check_email->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar User Baru</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 500px; 
            margin: 50px auto; 
            padding: 20px;
            background-color: #f5f5f5;
        }
        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; 
            padding: 12px; 
            margin: 5px 0 15px 0; 
            border: 1px solid #ddd; 
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            border-color: #4CAF50;
            outline: none;
        }
        input[type="submit"] {
            background-color: #4CAF50; 
            color: white; 
            padding: 12px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
        }
        input[type="submit"]:hover { 
            background-color: #45a049; 
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #4CAF50;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Form Pendaftaran</h2>
        
        <?php echo $message; ?>
        
        <form method="POST">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" required placeholder="Masukkan nama lengkap">
            
            <label>Email:</label>
            <input type="email" name="email" required placeholder="Masukkan email">
            
            <label>Password:</label>
            <input type="password" name="password" required placeholder="Masukkan password" minlength="6">
            
            <input type="submit" value="Daftar Sekarang">
        </form>
        
        <div class="login-link">
            <p><a href="login.php">Sudah punya akun? Login disini</a></p>
        </div>
    </div>
</body>
</html>