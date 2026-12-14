<?php
/** @var array $summary */
/** @var array $users */
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="container-fluid px-0" style="max-width: 1280px;">
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-ns-primary-soft text-ns-primary p-3 rounded-4">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Warga Puri Indah</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Akun Warga</div>
                    <div class="h2 font-black-title text-dark mb-0"><?= $summary['total_warga'] ?></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-primary-subtle text-primary p-3 rounded-4">
                        <i class="bi bi-person-badge-fill fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">Operasional</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Pengelola &amp; Kurir</div>
                    <div class="h2 font-black-title text-dark mb-0">
                        <?= $summary['total_pengelola'] + $summary['total_kurir'] ?>
                        <span class="fs-6 fw-normal text-secondary">(<?= $summary['total_pengelola'] ?>P / <?= $summary['total_kurir'] ?>K)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-success-subtle text-success p-3 rounded-4">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2"><?= $summary['total_setoran'] ?> Setoran</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Total Nilai Transaksi</div>
                    <div class="h3 font-black-title text-dark mb-0">
                        Rp <?= number_format($summary['total_nominal_bersih'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-danger-subtle text-danger p-3 rounded-4">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">Keamanan 5x Login</span>
                </div>
                <div>
                    <div class="text-secondary fw-semibold small mb-1">Akun Diblokir</div>
                    <div class="h2 font-black-title text-danger mb-0"><?= $summary['total_diblokir'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="p-4 border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h2 class="h5 font-black-title text-ns-primary mb-1">Kelola Data Warga, Pengelola, &amp; Kurir</h2>
                <p class="text-secondary small mb-0">Tambah akun baru, ubah profil/peran, hapus pengguna, atau buka blokir akun setelah 5x gagal login.</p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="adminRoleFilter" class="form-select rounded-pill px-3" style="width: auto;">
                    <option value="all">Semua Peran</option>
                    <option value="warga">Warga</option>
                    <option value="pengelola">Pengelola</option>
                    <option value="kurir">Kurir</option>
                </select>

                <button type="button" class="btn btn-ns-primary rounded-pill px-4 py-2"
                        data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bento mb-0" id="adminUsersTable">
                <thead>
                    <tr>
                        <th>Nama &amp; Email</th>
                        <th>Peran (Role)</th>
                        <th>No. HP &amp; Alamat</th>
                        <th>Status Akun</th>
                        <th class="text-end">Aksi Pengelolaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Belum ada data pengguna terdaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <tr data-user-role="<?= htmlspecialchars($u['role']) ?>">
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($u['nama']) ?></div>
                                    <div class="small text-secondary"><?= htmlspecialchars($u['email']) ?></div>
                                </td>
                                <td>
                                    <?php
                                    $roleBadge = match ($u['role']) {
                                        'pengelola' => 'bg-primary-subtle text-primary',
                                        'kurir'     => 'bg-info-subtle text-info-emphasis',
                                        default     => 'bg-ns-primary-soft text-ns-primary',
                                    };
                                    ?>
                                    <span class="badge rounded-pill <?= $roleBadge ?> px-3 py-2 text-uppercase">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark"><?= htmlspecialchars($u['no_hp']) ?></div>
                                    <div class="small text-secondary"><?= htmlspecialchars($u['alamat']) ?></div>
                                </td>
                                <td>
                                    <?php if ($u['status'] === 'diblokir'): ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">
                                            <i class="bi bi-lock-fill me-1"></i> Diblokir (<?= (int)$u['failed_attempts'] ?>x gagal)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                            <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <?php if ($u['status'] === 'diblokir' || (int)$u['failed_attempts'] > 0): ?>
                                            <form action="<?= BASE_URL ?>/index.php?page=admin-user-unblock" method="POST" class="d-inline">
                                                <input type="hidden" name="id_users" value="<?= (int)$u['id_users'] ?>">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3" title="Reset Failed Attempts & Aktifkan">
                                                    <i class="bi bi-unlock-fill me-1"></i> Buka Blokir
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <button type="button"
                                                class="btn btn-sm btn-ns-outline rounded-pill px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editUserModal<?= (int)$u['id_users'] ?>">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>

                                        <form action="<?= BASE_URL ?>/index.php?page=admin-user-delete" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus akun <?= htmlspecialchars(addslashes($u['nama'])) ?>?');">
                                            <input type="hidden" name="id_users" value="<?= (int)$u['id_users'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengguna Baru -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <form action="<?= BASE_URL ?>/index.php?page=admin-user-store" method="POST" class="admin-user-form" novalidate>
                <div class="modal-header border-bottom px-4 pt-4">
                    <h5 class="modal-title font-black-title text-ns-primary">Tambah Akun Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Peran Akun (Role)</label>
                        <select name="role" class="form-select rounded-3" required>
                            <option value="warga">Warga Komplek Puri Indah</option>
                            <option value="pengelola">Pengelola Bank Sampah</option>
                            <option value="kurir">Kurir Penjemputan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control rounded-3" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Alamat Email</label>
                        <input type="email" name="email" class="form-control rounded-3" required placeholder="nama@puriindah.id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Password Awal</label>
                        <input type="password" name="password" class="form-control rounded-3" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control rounded-3" required placeholder="0812xxxxxxxx">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-secondary">Alamat</label>
                        <textarea name="alamat" class="form-control rounded-3" rows="2" required placeholder="Alamat lengkap di Komplek Puri Indah"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ns-primary rounded-pill px-4">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pengguna -->
<?php foreach ($users as $u): ?>
<div class="modal fade" id="editUserModal<?= (int)$u['id_users'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.75rem;">
            <form action="<?= BASE_URL ?>/index.php?page=admin-user-update" method="POST" class="admin-user-form" novalidate>
                <input type="hidden" name="id_users" value="<?= (int)$u['id_users'] ?>">
                <div class="modal-header border-bottom px-4 pt-4">
                    <h5 class="modal-title font-black-title text-ns-primary">Edit Pengguna &mdash; <?= htmlspecialchars($u['nama']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Peran (Role)</label>
                            <select name="role" class="form-select rounded-3" required>
                                <option value="warga" <?= $u['role'] === 'warga' ? 'selected' : '' ?>>Warga</option>
                                <option value="pengelola" <?= $u['role'] === 'pengelola' ? 'selected' : '' ?>>Pengelola</option>
                                <option value="kurir" <?= $u['role'] === 'kurir' ? 'selected' : '' ?>>Kurir</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Status Akun</label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="aktif" <?= $u['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="diblokir" <?= $u['status'] === 'diblokir' ? 'selected' : '' ?>>Diblokir</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control rounded-3" value="<?= htmlspecialchars($u['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" value="<?= htmlspecialchars($u['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Password Baru <span class="fw-normal">(Kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="••••••••">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">No. HP</label>
                        <input type="text" name="no_hp" class="form-control rounded-3" value="<?= htmlspecialchars($u['no_hp']) ?>" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-secondary">Alamat</label>
                        <textarea name="alamat" class="form-control rounded-3" rows="2" required><?= htmlspecialchars($u['alamat']) ?></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ns-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>