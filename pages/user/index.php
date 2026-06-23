<?php
// pages/user/index.php
require_once '../../includes/auth.php';

// Keamanan: Hanya Admin yang boleh mengakses halaman ini
if ($current_user['role'] !== 'Admin') {
    header("Location: ../dashboard.php");
    exit;
}

 $page_title = "Manajemen User";

 $error = '';

// Logika Tambah / Edit User
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nama = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    try {
        if ($id) {
            // ================= EDIT USER =================
            if (!empty($password)) {
                // Jika password diisi, update password juga
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET nama_lengkap=?, email=?, password=?, role=?, status=? WHERE id=?");
                $stmt->execute([$nama, $email, $hash, $role, $status, $id]);
            } else {
                // Jika password dikosongkan, pertahankan password lama
                $stmt = $pdo->prepare("UPDATE users SET nama_lengkap=?, email=?, role=?, status=? WHERE id=?");
                $stmt->execute([$nama, $email, $role, $status, $id]);
            }
        } else {
            // ================= TAMBAH USER BARU =================
            if (empty($password)) {
                throw new Exception("Password wajib diisi untuk user baru!");
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama_lengkap, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nama, $email, $hash, $role, $status]);
        }
        if ($id) {
            // ... kode update ...
            header("Location: index.php?msg=updated");
            exit;
        } else {
            // ... kode insert ...
            header("Location: index.php?msg=added");
            exit;
        }
    } catch (Exception $e) {
        $error = "Gagal menyimpan: " . (strpos($e->getMessage(), 'Duplicate') !== false ? "Email sudah digunakan!" : $e->getMessage());
    }
}

// Logika Hapus User
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    // Admin tidak bisa menghapus dirinya sendiri
    if ($del_id == $current_user['id']) {
        $error = "Anda tidak bisa menghapus akun yang sedang digunakan!";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$del_id]);
        header("Location: index.php?msg=deleted");
        exit;
    }
}

// Ambil semua data user
 $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
<?php include '../../includes/topbar.php'; ?>

<main class="flex-1 overflow-auto p-6 bg-abbasy-bg">
    
<?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'added'): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span class="text-sm">User berhasil ditambahkan!</span>
            </div>
        <?php elseif ($_GET['msg'] == 'updated'): ?>
            <div class="bg-blue-500/10 border border-blue-500/50 text-blue-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3">
                <i class="fas fa-edit"></i>
                <span class="text-sm">Data user berhasil diperbarui!</span>
            </div>
        <?php elseif ($_GET['msg'] == 'deleted'): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-3">
                <i class="fas fa-trash"></i>
                <span class="text-sm">Data user berhasil dihapus!</span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Form Tambah/Edit User -->
    <div class="bg-abbasy-card p-6 rounded-xl border border-slate-700 mb-6">
        <h3 class="text-lg font-semibold text-white mb-4"><i class="fas fa-user-plus mr-2 text-abbasy-blue"></i><span id="form-title">Tambah User Baru</span></h3>
        <form action="" method="POST">
            <input type="hidden" name="id" id="edit_id">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <input type="text" name="nama_lengkap" id="edit_nama" required placeholder="Nama Lengkap" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                <input type="email" name="email" id="edit_email" required placeholder="Email (sebagai username login)" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                <input type="password" name="password" id="edit_password" placeholder="Password (Kosongkan jika tidak ubah)" class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                
                <select name="role" id="edit_role" required class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                    <option value="Admin">Admin</option>
                    <option value="Operator">Operator</option>
                    <option value="Pemimpin">Pemimpin</option>
                </select>

                <select name="status" id="edit_status" required class="bg-slate-800 border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-abbasy-blue">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-abbasy-blue hover:bg-abbasy-blue-hover text-white px-4 rounded-lg text-sm font-semibold transition-colors"><i class="fas fa-save mr-1"></i> Simpan</button>
                    <button type="button" onclick="resetForm()" class="bg-slate-700 hover:bg-slate-600 text-slate-300 px-4 rounded-lg text-sm font-semibold transition-colors"><i class="fas fa-times"></i></button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data User -->
    <div class="overflow-x-auto">
    <table class="w-full text-left text-sm min-w-[700px]">
            <thead class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php foreach ($users as $u): ?>
                <tr class="hover:bg-slate-700/30 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-white">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-abbasy-blue/20 rounded-full flex items-center justify-center text-abbasy-blue font-bold text-xs">
                                <?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?>
                            </div>
                            <?= htmlspecialchars($u['nama_lengkap']) ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-300"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php
                            $role_color = $u['role'] == 'Admin' ? 'bg-purple-500/10 text-purple-400 border-purple-500/30' : ($u['role'] == 'Operator' ? 'bg-blue-500/10 text-blue-400 border-blue-500/30' : 'bg-slate-500/10 text-slate-400 border-slate-500/30');
                        ?>
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full border <?= $role_color ?>"><?= $u['role'] ?></span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <?php if ($u['status'] == 'Aktif'): ?>
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full border bg-green-500/10 text-green-400 border-green-500/30">Aktif</span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full border bg-red-500/10 text-red-400 border-red-500/30">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)" class="text-abbasy-blue hover:text-blue-400 mx-1" title="Edit"><i class="fas fa-edit"></i></button>
                        <?php if ($u['id'] != $current_user['id']): // Tidak bisa hapus diri sendiri ?>
                            <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Yakin ingin menghapus user ini?')" class="text-red-500 hover:text-red-400 mx-1" title="Hapus"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include '../../includes/footer.php'; ?>

<script>
function editUser(data) {
    document.getElementById('form-title').innerText = "Edit User: " + data.nama_lengkap;
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_nama').value = data.nama_lengkap;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_role').value = data.role;
    document.getElementById('edit_status').value = data.status;
    document.getElementById('edit_password').value = ''; // Kosongkan password saat edit
    document.getElementById('edit_nama').focus();
}

function resetForm() {
    document.getElementById('form-title').innerText = "Tambah User Baru";
    document.getElementById('edit_id').value = '';
    document.querySelector('form').reset();
}
</script>