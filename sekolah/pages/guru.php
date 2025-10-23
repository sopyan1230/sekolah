<?php
require_once 'includes/header.php';
requireRole('admin');
?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>Data Guru</h1>
        <button class="btn" style="width: auto; padding: 10px 20px; margin-top: 0;">
            <span>+</span> Tambah Guru
        </button>
    </div>
    
    <div class="table-container">
        <h3>Data Guru</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $guruList = getAllGuru($conn);
                if (count($guruList) > 0) {
                    foreach ($guruList as $guru) {
                        echo "<tr>";
                        echo "<td>{$guru['id']}</td>";
                        echo "<td>{$guru['nama']}</td>";
                        echo "<td>{$guru['username']}</td>";
                        echo "<td>{$guru['nip']}</td>";
                        echo "<td>{$guru['mapel']}</td>";
                        echo "<td>" . ($guru['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
                        echo "<td>
                                <button class='btn-action'>Edit</button>
                                <button class='btn-action btn-danger'>Hapus</button>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 20px;'>Belum ada data guru</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>