<?php

require_once __DIR__ . "/model/auth.php";
requireLogin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Katalog Buku - Sistem Perpustakaan</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f4f8;
      color: #1e293b;
      margin: 0;
      padding: 40px 20px;
    }
    .container { max-width: 1120px; margin: auto; }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 24px;
      background: #ffffff;
      padding: 24px 28px;
      border-radius: 10px;
      border-left: 5px solid #1d4ed8;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    h1 { margin: 0 0 6px 0; font-size: 24px; color: #0f172a; }
    .header p { margin: 0; color: #64748b; font-size: 14px; }
    .btn-tambah {
      background-color: #1d4ed8;
      color: #fff;
      text-decoration: none;
      padding: 11px 18px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
    }
    .btn-tambah:hover { background-color: #1e40af; }
    .account { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .btn-logout { background:#fee2e2; color:#b91c1c; text-decoration:none; padding:10px 14px; border-radius:6px; font-size:13px; font-weight:700; }
    .table-box {
      background: #fff;
      border-radius: 10px;
      overflow-x: auto;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    table { width: 100%; border-collapse: collapse; min-width: 820px; }
    th {
      background-color: #1e293b;
      color: #f8fafc;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    th, td {
      padding: 14px 16px;
      border-bottom: 1px solid #e2e8f0;
      text-align: center;
    }
    td.text-left { text-align: left; }
    tr:hover td { background-color: #f8fafc; }
    img.cover-thumb {
      width: 55px;
      height: 75px;
      object-fit: cover;
      border-radius: 4px;
      border: 1px solid #cbd5e1;
    }
    .badge {
      padding: 4px 10px;
      border-radius: 99px;
      font-size: 12px;
      font-weight: 600;
    }
    .badge-stok-ok { background: #dcfce7; color: #166534; }
    .badge-stok-low { background: #fef9c3; color: #854d0e; }
    .badge-stok-empty { background: #fee2e2; color: #991b1b; }
    .aksi { white-space: nowrap; }
    button {
      padding: 7px 12px;
      border: none;
      border-radius: 5px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-edit { background-color: #e0f2fe; color: #0369a1; }
    .btn-edit:hover { background-color: #bae6fd; }
    .btn-hapus { background-color: #fee2e2; color: #b91c1c; }
    .btn-hapus:hover { background-color: #fecaca; }
    form { display: inline; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div>
        <h1>Manajemen Koleksi Perpustakaan</h1>
        <p>Kelola daftar buku, perbarui edisi maupun jumlah stok, atau hapus koleksi yang sudah tidak tersedia.</p>
      </div>
      <div class="account">
        <span>Login sebagai <strong><?= htmlspecialchars(currentUser()) ?></strong></span>
        <a href="crud/form.php" class="btn-tambah">+ Tambah Buku Baru</a>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">Logout</a>
      </div>
    </div>

    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Sampul</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Edisi</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          require_once "controller/book.php";
          $book = new Book();
          $datas = $book->getAllBooks();
          $no = 1;
          foreach ($datas as $data) {
              $stok = (int)$data['stock'];
              if ($stok === 0) {
                  $badgeClass = 'badge-stok-empty';
                  $stokLabel = 'Habis (0)';
              } elseif ($stok < 3) {
                  $badgeClass = 'badge-stok-low';
                  $stokLabel = 'Menipis (' . $stok . ')';
              } else {
                  $badgeClass = 'badge-stok-ok';
                  $stokLabel = $stok . ' eks';
              }
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <img src="covers/<?= htmlspecialchars($data['cover']) ?>" alt="Sampul Buku" class="cover-thumb">
              </td>
              <td class="text-left"><strong><?= htmlspecialchars($data['title']) ?></strong></td>
              <td class="text-left"><?= htmlspecialchars($data['author']) ?></td>
              <td><?= htmlspecialchars($data['category']) ?></td>
              <td><?= htmlspecialchars($data['edition']) ?></td>
              <td><span class="badge <?= $badgeClass ?>"><?= $stokLabel ?></span></td>
              <td class="aksi">
                <a href="crud/form.php?id=<?= $data['id'] ?>">
                  <button type="button" class="btn-edit">Edit Stok/Edisi</button>
                </a>
                <form action="crud/delete.php" method="post" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                  <input type="hidden" name="id" value="<?= $data['id'] ?>">
                  <button type="submit" class="btn-hapus">Hapus</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
