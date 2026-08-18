<?php
session_start();

// ============================================
// SISTEM CRUD DATA SISWA — ALL IN ONE (NO DATABASE)
// Penyimpanan: session PHP (data hilang saat session berakhir)
// ============================================

// Inisialisasi storage di session
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = []; // [id => ['nama'=>, 'email'=>, 'password'=>]]
}
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = []; // [id => ['nis'=>, 'nama'=>, 'kelas'=>, 'jenis_kelamin'=>, 'alamat'=>, 'no_telepon'=>]]
}
if (!isset($_SESSION['next_user_id'])) $_SESSION['next_user_id'] = 1;
if (!isset($_SESSION['next_siswa_id'])) $_SESSION['next_siswa_id'] = 1;

$action = $_GET['action'] ?? 'login';
$error = '';
$success = $_GET['success'] ?? '';

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function redirect($action, $params = []) {
    $query = http_build_query(array_merge(['action' => $action], $params));
    header("Location: index.php?$query");
    exit;
}

// ============================================
// HANDLE ACTIONS
// ============================================

// --- REGISTER ---
if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($nama) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $email_exists = false;
        foreach ($_SESSION['users'] as $u) {
            if ($u['email'] === $email) { $email_exists = true; break; }
        }

        if ($email_exists) {
            $error = 'Email sudah terdaftar.';
        } else {
            $id = $_SESSION['next_user_id']++;
            $_SESSION['users'][$id] = [
                'nama' => $nama,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            redirect('login', ['success' => 'Registrasi berhasil! Silakan login.']);
        }
    }
}

// --- LOGIN ---
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $found_id = null;
    $found_user = null;
    foreach ($_SESSION['users'] as $id => $u) {
        if ($u['email'] === $email) {
            $found_id = $id;
            $found_user = $u;
            break;
        }
    }

    if ($found_user && password_verify($password, $found_user['password'])) {
        $_SESSION['user_id'] = $found_id;
        $_SESSION['user_nama'] = $found_user['nama'];
        redirect('list');
    } else {
        $error = 'Email atau password salah.';
    }
}

// --- LOGOUT ---
if ($action === 'logout') {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_nama']);
    redirect('login', ['success' => 'Berhasil logout.']);
}

// --- CREATE SISWA ---
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) redirect('login');

    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);

    if (empty($nis) || empty($nama) || empty($kelas)) {
        $error = 'NIS, Nama, dan Kelas wajib diisi.';
    } else {
        $nis_exists = false;
        foreach ($_SESSION['siswa'] as $s) {
            if ($s['nis'] === $nis) { $nis_exists = true; break; }
        }

        if ($nis_exists) {
            $error = 'NIS sudah terdaftar.';
        } else {
            $id = $_SESSION['next_siswa_id']++;
            $_SESSION['siswa'][$id] = compact('nis', 'nama', 'kelas', 'jenis_kelamin', 'alamat', 'no_telepon');
            redirect('list', ['success' => 'Data siswa berhasil ditambahkan.']);
        }
    }
}

// --- UPDATE SISWA ---
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) redirect('login');

    $id = (int)$_POST['id'];
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);

    if (empty($nis) || empty($nama) || empty($kelas)) {
        $error = 'NIS, Nama, dan Kelas wajib diisi.';
    } else {
        $nis_exists = false;
        foreach ($_SESSION['siswa'] as $sid => $s) {
            if ($s['nis'] === $nis && $sid != $id) { $nis_exists = true; break; }
        }

        if ($nis_exists) {
            $error = 'NIS sudah dipakai siswa lain.';
        } elseif (isset($_SESSION['siswa'][$id])) {
            $_SESSION['siswa'][$id] = compact('nis', 'nama', 'kelas', 'jenis_kelamin', 'alamat', 'no_telepon');
            redirect('list', ['success' => 'Data siswa berhasil diupdate.']);
        }
    }
}

// --- DELETE SISWA ---
if ($action === 'delete') {
    if (!is_logged_in()) redirect('login');
    $id = (int)($_GET['id'] ?? 0);
    if (isset($_SESSION['siswa'][$id])) {
        unset($_SESSION['siswa'][$id]);
    }
    redirect('list', ['success' => 'Data siswa berhasil dihapus.']);
}

// Ambil data siswa yang mau diedit (untuk render form edit)
$edit_data = null;
if ($action === 'edit_form') {
    if (!is_logged_in()) redirect('login');
    $id = (int)($_GET['id'] ?? 0);
    if (isset($_SESSION['siswa'][$id])) {
        $edit_data = $_SESSION['siswa'][$id];
        $edit_data['id'] = $id;
    } else {
        redirect('list');
    }
}

// Guard: halaman siswa butuh login
if (in_array($action, ['list', 'create_form', 'edit_form']) && !is_logged_in()) {
    redirect('login');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Data Siswa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f4f6f8; color: #1a1a1a; }
        .auth-container { max-width: 400px; margin: 80px auto; background: #fff; padding: 32px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .auth-container h2 { margin-bottom: 20px; color: #2c3e50; }
        .auth-container p { margin-top: 16px; font-size: 14px; color: #555; }
        .auth-container a { color: #2563eb; text-decoration: none; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #2563eb; }
        .data-form { background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); max-width: 600px; }
        .btn { display: inline-block; background: #2563eb; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #1d4ed8; }
        .btn-cancel { display: inline-block; margin-left: 8px; padding: 10px 20px; color: #6b7280; text-decoration: none; font-size: 14px; }
        .btn-edit, .btn-delete { padding: 6px 12px; border-radius: 4px; font-size: 13px; text-decoration: none; margin-right: 6px; }
        .btn-edit { background: #fef3c7; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .navbar { background: #1e293b; color: #fff; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-weight: 700; font-size: 18px; }
        .navbar-menu { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .btn-logout { background: #ef4444; color: #fff; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; }
        .container { max-width: 1000px; margin: 32px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .data-table th { background: #f1f5f9; text-align: left; padding: 12px 16px; font-size: 13px; text-transform: uppercase; color: #475569; }
        .data-table td { padding: 12px 16px; border-top: 1px solid #eee; font-size: 14px; }
        .actions { white-space: nowrap; }
        .notice { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; padding: 10px 16px; border-radius: 6px; font-size: 13px; max-width: 1000px; margin: 16px auto 0; }
    </style>
</head>
<body>

<?php if ($action === 'register'): ?>

    <div class="auth-container">
        <h2>Register</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="index.php?action=register">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="confirm_password" required></div>
            <button type="submit" class="btn">Register</button>
        </form>
        <p>Sudah punya akun? <a href="index.php?action=login">Login di sini</a></p>
    </div>

<?php elseif ($action === 'login'): ?>

    <div class="auth-container">
        <h2>Login</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <form method="POST" action="index.php?action=login">
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p>Belum punya akun? <a href="index.php?action=register">Register di sini</a></p>
    </div>

<?php elseif ($action === 'list'): ?>

    <nav class="navbar">
        <div class="navbar-brand">Sistem Data Siswa</div>
        <div class="navbar-menu">
            <span>Halo, <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
            <a href="index.php?action=logout" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Data Siswa</h2>
            <a href="index.php?action=create_form" class="btn">+ Tambah Siswa</a>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <table class="data-table">
            <thead>
                <tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jenis Kelamin</th><th>No. Telepon</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (empty($_SESSION['siswa'])): ?>
                    <tr><td colspan="6" style="text-align:center;">Belum ada data siswa.</td></tr>
                <?php else: ?>
                    <?php foreach ($_SESSION['siswa'] as $id => $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['nis']) ?></td>
                            <td><?= htmlspecialchars($s['nama']) ?></td>
                            <td><?= htmlspecialchars($s['kelas']) ?></td>
                            <td><?= $s['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td><?= htmlspecialchars($s['no_telepon']) ?></td>
                            <td class="actions">
                                <a href="index.php?action=edit_form&id=<?= $id ?>" class="btn-edit">Edit</a>
                                <a href="index.php?action=delete&id=<?= $id ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="notice">
        Catatan: data disimpan di session PHP (tanpa database), jadi akan hilang saat session berakhir atau server restart.
    </div>

<?php elseif ($action === 'create_form'): ?>

    <nav class="navbar">
        <div class="navbar-brand">Sistem Data Siswa</div>
        <div class="navbar-menu">
            <span>Halo, <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
            <a href="index.php?action=logout" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2>Tambah Data Siswa</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="index.php?action=create" class="data-form">
            <div class="form-group"><label>NIS</label><input type="text" name="nis" required></div>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>Kelas</label><input type="text" name="kelas" placeholder="Contoh: 9A" required></div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="form-group"><label>Alamat</label><textarea name="alamat" rows="3"></textarea></div>
            <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telepon"></div>
            <button type="submit" class="btn">Simpan</button>
            <a href="index.php?action=list" class="btn-cancel">Batal</a>
        </form>
    </div>

<?php elseif ($action === 'edit_form' && $edit_data): ?>

    <nav class="navbar">
        <div class="navbar-brand">Sistem Data Siswa</div>
        <div class="navbar-menu">
            <span>Halo, <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
            <a href="index.php?action=logout" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2>Edit Data Siswa</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="index.php?action=edit" class="data-form">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <div class="form-group"><label>NIS</label><input type="text" name="nis" value="<?= htmlspecialchars($edit_data['nis']) ?>" required></div>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" value="<?= htmlspecialchars($edit_data['nama']) ?>" required></div>
            <div class="form-group"><label>Kelas</label><input type="text" name="kelas" value="<?= htmlspecialchars($edit_data['kelas']) ?>" required></div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="L" <?= $edit_data['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $edit_data['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group"><label>Alamat</label><textarea name="alamat" rows="3"><?= htmlspecialchars($edit_data['alamat']) ?></textarea></div>
            <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telepon" value="<?= htmlspecialchars($edit_data['no_telepon']) ?>"></div>
            <button type="submit" class="btn">Update</button>
            <a href="index.php?action=list" class="btn-cancel">Batal</a>
        </form>
    </div>

<?php endif; ?>

</body>
</html>
