<?php
/**
 * PromptForge Installer
 * WordPress-style installation wizard for cPanel hosting
 */

// Start session
session_start();

// Configuration
define('BASE_PATH', dirname(__DIR__));
define('MIN_PHP_VERSION', '8.3.0');

// Check if already installed
if (file_exists(BASE_PATH . '/.env') && !isset($_GET['force'])) {
    $envContent = file_get_contents(BASE_PATH . '/.env');
    if (strpos($envContent, 'APP_INSTALLED=true') !== false) {
        die('PromptForge sudah terinstal! Hapus file install.php atau tambahkan ?force=1 untuk install ulang.');
    }
}

// Helper functions
function checkRequirement($name, $current, $required, $passed) {
    $status = $passed ? '✓' : '✗';
    $color = $passed ? 'green' : 'red';
    return "<tr><td>{$name}</td><td>{$current}</td><td>{$required}</td><td style='color:{$color};font-weight:bold'>{$status}</td></tr>";
}

function testDatabaseConnection($host, $user, $pass, $dbname) {
    try {
        $conn = new mysqli($host, $user, $pass, $dbname);
        if ($conn->connect_error) {
            return ['success' => false, 'error' => $conn->connect_error];
        }
        $conn->close();
        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

function createEnvFile($data) {
    $envContent = file_get_contents(BASE_PATH . '/.env.example');

    $replacements = [
        'DB_HOST=127.0.0.1' => 'DB_HOST=' . $data['db_host'],
        'DB_PORT=3306' => 'DB_PORT=' . $data['db_port'],
        'DB_DATABASE=promptforge' => 'DB_DATABASE=' . $data['db_name'],
        'DB_USERNAME=root' => 'DB_USERNAME=' . $data['db_user'],
        'DB_PASSWORD=' => 'DB_PASSWORD=' . $data['db_pass'],
        'APP_URL=https://yourdomain.com' => 'APP_URL=' . $data['app_url'],
        'APP_INSTALLED=false' => 'APP_INSTALLED=false',
    ];

    foreach ($replacements as $search => $replace) {
        $envContent = str_replace($search, $replace, $envContent);
    }

    // Generate APP_KEY
    $key = 'base64:' . base64_encode(random_bytes(32));
    $envContent = preg_replace('/APP_KEY=.*/', 'APP_KEY=' . $key, $envContent);

    return file_put_contents(BASE_PATH . '/.env', $envContent);
}

function executeCommand($command) {
    $output = [];
    $returnCode = 0;

    chdir(BASE_PATH);
    exec($command . ' 2>&1', $output, $returnCode);

    return [
        'success' => $returnCode === 0,
        'output' => implode("\n", $output),
        'code' => $returnCode
    ];
}

// Get current step
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 2) {
        // Validate database connection
        $dbHost = $_POST['db_host'] ?? 'localhost';
        $dbPort = $_POST['db_port'] ?? '3306';
        $dbName = $_POST['db_name'] ?? '';
        $dbUser = $_POST['db_user'] ?? '';
        $dbPass = $_POST['db_pass'] ?? '';
        $appUrl = $_POST['app_url'] ?? '';

        $testResult = testDatabaseConnection($dbHost, $dbUser, $dbPass, $dbName);

        if ($testResult['success']) {
            $_SESSION['db_config'] = [
                'db_host' => $dbHost,
                'db_port' => $dbPort,
                'db_name' => $dbName,
                'db_user' => $dbUser,
                'db_pass' => $dbPass,
                'app_url' => $appUrl,
            ];
            header('Location: install.php?step=3');
            exit;
        } else {
            $error = 'Koneksi database gagal: ' . $testResult['error'];
        }
    } elseif ($step === 3) {
        // Create admin user
        $_SESSION['admin_config'] = [
            'name' => $_POST['admin_name'] ?? 'Admin',
            'email' => $_POST['admin_email'] ?? '',
            'password' => $_POST['admin_password'] ?? '',
        ];
        header('Location: install.php?step=4');
        exit;
    }
}

// Auto-installation (Step 4)
if ($step === 4 && isset($_SESSION['db_config']) && isset($_SESSION['admin_config'])) {
    $logs = [];

    // Create .env file
    $logs[] = ['action' => 'Membuat file .env...', 'status' => 'processing'];
    flush();

    $dbConfig = $_SESSION['db_config'];
    $adminConfig = $_SESSION['admin_config'];

    if (createEnvFile($dbConfig)) {
        $logs[count($logs) - 1]['status'] = 'success';
    } else {
        $logs[count($logs) - 1]['status'] = 'error';
        $logs[count($logs) - 1]['message'] = 'Gagal membuat .env';
    }

    // Run migrations
    $logs[] = ['action' => 'Menjalankan migrasi database...', 'status' => 'processing'];
    flush();

    $result = executeCommand('php artisan migrate --force');
    if ($result['success']) {
        $logs[count($logs) - 1]['status'] = 'success';
    } else {
        $logs[count($logs) - 1]['status'] = 'error';
        $logs[count($logs) - 1]['message'] = $result['output'];
    }

    // Storage link
    $logs[] = ['action' => 'Membuat symbolic link storage...', 'status' => 'processing'];
    flush();

    $result = executeCommand('php artisan storage:link');
    $logs[count($logs) - 1]['status'] = $result['success'] ? 'success' : 'warning';

    // Create admin user
    $logs[] = ['action' => 'Membuat user admin...', 'status' => 'processing'];
    flush();

    $createUserCommand = sprintf(
        'php artisan tinker --execute="\\$user = \\App\\Models\\User::create([\'name\' => \'%s\', \'email\' => \'%s\', \'password\' => bcrypt(\'%s\')]); \\$user->assignRole(\'admin\');"',
        addslashes($adminConfig['name']),
        addslashes($adminConfig['email']),
        addslashes($adminConfig['password'])
    );

    $result = executeCommand($createUserCommand);
    $logs[count($logs) - 1]['status'] = $result['success'] ? 'success' : 'error';

    // Mark as installed
    $envPath = BASE_PATH . '/.env';
    $envContent = file_get_contents($envPath);
    $envContent = str_replace('APP_INSTALLED=false', 'APP_INSTALLED=true', $envContent);
    file_put_contents($envPath, $envContent);

    $_SESSION['installation_complete'] = true;
    $_SESSION['installation_logs'] = $logs;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install PromptForge - Langkah <?php echo $step; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 700px;
            width: 100%;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .header p {
            opacity: 0.9;
            font-size: 16px;
        }
        .progress {
            display: flex;
            justify-content: space-between;
            padding: 20px 40px;
            background: #f7fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }
        .progress-step::before {
            content: attr(data-step);
            display: block;
            width: 40px;
            height: 40px;
            background: #cbd5e0;
            border-radius: 50%;
            margin: 0 auto 10px;
            line-height: 40px;
            font-weight: bold;
            color: white;
        }
        .progress-step.active::before {
            background: #667eea;
        }
        .progress-step.completed::before {
            background: #48bb78;
            content: '✓';
        }
        .content {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn-full {
            width: 100%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        table th {
            background: #f7fafc;
            font-weight: 600;
        }
        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
        }
        .log-entry {
            padding: 12px;
            margin: 8px 0;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }
        .log-entry.success {
            background: #c6f6d5;
        }
        .log-entry.error {
            background: #fed7d7;
        }
        .log-entry.processing {
            background: #bee3f8;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin-right: 12px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        small {
            color: #718096;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 PromptForge</h1>
            <p>Platform Manajemen Prompt AI Terbaik untuk cPanel</p>
        </div>

        <div class="progress">
            <div class="progress-step <?php echo $step >= 1 ? 'active' : ''; ?> <?php echo $step > 1 ? 'completed' : ''; ?>" data-step="1">
                <span>Persyaratan</span>
            </div>
            <div class="progress-step <?php echo $step >= 2 ? 'active' : ''; ?> <?php echo $step > 2 ? 'completed' : ''; ?>" data-step="2">
                <span>Database</span>
            </div>
            <div class="progress-step <?php echo $step >= 3 ? 'active' : ''; ?> <?php echo $step > 3 ? 'completed' : ''; ?>" data-step="3">
                <span>Admin</span>
            </div>
            <div class="progress-step <?php echo $step >= 4 ? 'active' : ''; ?> <?php echo $step > 4 ? 'completed' : ''; ?>" data-step="4">
                <span>Selesai</span>
            </div>
        </div>

        <div class="content">
            <?php if ($step === 1): ?>
                <h2 style="margin-bottom: 24px;">Pemeriksaan Persyaratan Sistem</h2>

                <table>
                    <thead>
                        <tr>
                            <th>Komponen</th>
                            <th>Saat Ini</th>
                            <th>Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $phpVersion = PHP_VERSION;
                        $phpOk = version_compare($phpVersion, MIN_PHP_VERSION, '>=');
                        echo checkRequirement('PHP Version', $phpVersion, MIN_PHP_VERSION . '+', $phpOk);

                        $extensions = ['pdo', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo'];
                        foreach ($extensions as $ext) {
                            $loaded = extension_loaded($ext);
                            echo checkRequirement("PHP Extension: {$ext}", $loaded ? 'Installed' : 'Missing', 'Required', $loaded);
                        }

                        $writablePaths = [
                            'storage/framework' => is_writable(BASE_PATH . '/storage/framework'),
                            'storage/logs' => is_writable(BASE_PATH . '/storage/logs'),
                            'bootstrap/cache' => is_writable(BASE_PATH . '/bootstrap/cache'),
                        ];

                        foreach ($writablePaths as $path => $writable) {
                            echo checkRequirement("Writable: {$path}", $writable ? 'Writable' : 'Not Writable', 'Writable', $writable);
                        }
                        ?>
                    </tbody>
                </table>

                <div style="margin-top: 32px;">
                    <a href="install.php?step=2" class="btn btn-full">Lanjutkan ke Konfigurasi Database →</a>
                </div>

            <?php elseif ($step === 2): ?>
                <h2 style="margin-bottom: 24px;">Konfigurasi Database</h2>

                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Host Database</label>
                        <input type="text" name="db_host" value="localhost" required>
                        <small>Biasanya 'localhost' untuk cPanel hosting</small>
                    </div>

                    <div class="form-group">
                        <label>Port Database</label>
                        <input type="number" name="db_port" value="3306" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Database</label>
                        <input type="text" name="db_name" required>
                        <small>Buat database terlebih dahulu di cPanel MySQL Databases</small>
                    </div>

                    <div class="form-group">
                        <label>Username Database</label>
                        <input type="text" name="db_user" required>
                    </div>

                    <div class="form-group">
                        <label>Password Database</label>
                        <input type="password" name="db_pass">
                    </div>

                    <div class="form-group">
                        <label>URL Aplikasi</label>
                        <input type="text" name="app_url" value="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>" required>
                        <small>URL lengkap website Anda</small>
                    </div>

                    <button type="submit" class="btn btn-full">Test Koneksi & Lanjutkan →</button>
                </form>

            <?php elseif ($step === 3): ?>
                <h2 style="margin-bottom: 24px;">Buat Akun Administrator</h2>

                <form method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="admin_name" value="Admin" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="admin_email" required>
                        <small>Email ini akan digunakan untuk login</small>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="admin_password" required minlength="8">
                        <small>Minimal 8 karakter</small>
                    </div>

                    <button type="submit" class="btn btn-full">Mulai Instalasi →</button>
                </form>

            <?php elseif ($step === 4): ?>
                <h2 style="margin-bottom: 24px;">Proses Instalasi</h2>

                <?php if (isset($_SESSION['installation_logs'])): ?>
                    <?php foreach ($_SESSION['installation_logs'] as $log): ?>
                        <div class="log-entry <?php echo $log['status']; ?>">
                            <?php if ($log['status'] === 'processing'): ?>
                                <div class="spinner"></div>
                            <?php endif; ?>
                            <div>
                                <?php echo htmlspecialchars($log['action']); ?>
                                <?php if (isset($log['message'])): ?>
                                    <br><small><?php echo htmlspecialchars($log['message']); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['installation_complete'])): ?>
                    <div class="alert alert-success" style="margin-top: 24px;">
                        <strong>🎉 Instalasi Berhasil!</strong><br>
                        PromptForge berhasil diinstal. Silakan hapus file install.php untuk keamanan.
                    </div>

                    <div style="margin-top: 24px;">
                        <a href="/login" class="btn btn-full">Masuk ke Dashboard →</a>
                    </div>

                    <div style="margin-top: 16px; padding: 16px; background: #fff5f5; border-radius: 8px; border-left: 4px solid #f56565;">
                        <strong>⚠️ Penting untuk Keamanan:</strong><br>
                        Hapus file <code>public/install.php</code> sekarang juga!<br>
                        <small>Jalankan: <code>rm public/install.php</code> via SSH atau File Manager</small>
                    </div>

                    <?php
                    // Clear session
                    session_destroy();
                    ?>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>

    <?php if ($step === 4 && !isset($_SESSION['installation_complete'])): ?>
        <script>
            // Auto-refresh every 2 seconds during installation
            setTimeout(() => window.location.reload(), 2000);
        </script>
    <?php endif; ?>
</body>
</html>
