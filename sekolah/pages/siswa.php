<?php
require_once 'includes/header.php';
requireRole('admin');
?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>Data Siswa</h1>
        <button class="btn" style="width: auto; padding: 10px 20px; margin-top: 0;">
            <span>+</span> Tambah Siswa
        </button>
    </div>
    
    <div class="table-container">
        <h3>Data Siswa</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $siswaList = getAllSiswa($conn);
                if (count($siswaList) > 0) {
                    foreach ($siswaList as $siswa) {
                        echo "<tr>";
                        echo "<td>{$siswa['id']}</td>";
                        echo "<td>{$siswa['nama']}</td>";
                        echo "<td>{$siswa['username']}</td>";
                        echo "<td>{$siswa['nis']}</td>";
                        echo "<td>{$siswa['kelas']}</td>";
                        echo "<td>" . ($siswa['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
                        echo "<td>
                                <button class='btn-action'>Edit</button>
                                <button class='btn-action btn-danger'>Hapus</button>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>Belum ada data siswa</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>