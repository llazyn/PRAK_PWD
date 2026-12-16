
<?php
require_once __DIR__ . '/model/auth.php';

// Jika sudah login, arahkan ke halaman utama
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter.';

    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';

    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';

    } else {

        try {
            $db = new Database();

            // Periksa username
            $check = $db->connection()->prepare(
                'SELECT id FROM users WHERE username = ? LIMIT 1'
            );

            $check->bind_param('s', $username);
            $check->execute();

            $exists = $check->get_result()->num_rows > 0;

            $check->close();

            if ($exists) {
                $error = 'Username sudah digunakan. Gunakan username lain.';

            } else {

                // Enkripsi password
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // Simpan akun baru
                $stmt = $db->connection()->prepare(
                    'INSERT INTO users (username, password) VALUES (?, ?)'
                );

                $stmt->bind_param('ss', $username, $hash);

                if ($stmt->execute()) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Registrasi gagal. Silakan coba lagi.';
                }

                $stmt->close();
            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $error = 'Username sudah digunakan.';
            } else {
                $error = 'Terjadi kesalahan database. Periksa koneksi database.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Perpustakaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            color: #1e293b;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 410px;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
        }

        .register-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .register-header h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .register-header p {
            font-size: 14px;
            color: #64748b;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: none;
            border-radius: 7px;
            background: #1d4ed8;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #1e40af;
        }

        .error,
        .success {
            padding: 11px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .login-link {
            text-align: center;
            margin-top: 23px;
            font-size: 14px;
            color: #64748b;
        }

        .login-link a {
            color: #1d4ed8;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="register-header">
            <h1>Register Akun</h1>
            <p>Buat akun untuk menggunakan sistem perpustakaan.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    minlength="3"
                    autocomplete="username"
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    minlength="6"
                    autocomplete="new-password"
                    required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Masukkan ulang password"
                    minlength="6"
                    autocomplete="new-password"
                    required>
            </div>

            <button type="submit">Daftar</button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="login.php">Login sekarang</a>
        </div>

    </div>

</body>
</html>
