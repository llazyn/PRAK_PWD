<?php
require_once __DIR__ . "/../controller/book.php";

$book = new Book();
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$isEdit = !empty($id);
$buku = null;

if ($isEdit) {
    $result = $book->getBookById($id);
    $buku = $result[0] ?? null;
}

// Proses Simpan Data Baru (CREATE)
if (isset($_POST['submit'])) {
    $title    = $_POST['title'];
    $author   = $_POST['author'];
    $category = $_POST['category'];
    $edition  = $_POST['edition'];
    $stock    = (int)$_POST['stock'];

    $coverName = 'default_book.png';
    if (!empty($_FILES['cover']['name'])) {
        $coverName = time() . '_' . basename($_FILES['cover']['name']);
        move_uploaded_file($_FILES['cover']['tmp_name'], "../covers/" . $coverName);
    }

    $data = [
        'title'    => $title,
        'author'   => $author,
        'category' => $category,
        'edition'  => $edition,
        'stock'    => $stock,
        'cover'    => $coverName
    ];

    if ($book->addBook($data)) {
        echo "<script>alert('Buku baru berhasil ditambahkan!'); window.location.href='../index.php';</script>";
        exit;
    }
}

// Proses Update Data (UPDATE Stok & Edisi)
if (isset($_POST['update']) && $isEdit) {
    $title    = $_POST['title'];
    $author   = $_POST['author'];
    $category = $_POST['category'];
    $edition  = $_POST['edition'];
    $stock    = (int)$_POST['stock'];

    // Pertahankan sampul lama jika user tidak mengunggah gambar baru
    $coverName = $buku['cover'] ?? 'default_book.png';
    if (!empty($_FILES['cover']['name'])) {
        $coverName = time() . '_' . basename($_FILES['cover']['name']);
        move_uploaded_file($_FILES['cover']['tmp_name'], "../covers/" . $coverName);
    }

    $data = [
        'title'    => $title,
        'author'   => $author,
        'category' => $category,
        'edition'  => $edition,
        'stock'    => $stock,
        'cover'    => $coverName
    ];

    if ($book->updateBook($id, $data)) {
        echo "<script>alert('Data stok/edisi buku berhasil diperbarui!'); window.location.href='../index.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> - Sistem Perpustakaan</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f4f8;
      color: #1e293b;
      margin: 0;
      padding: 40px 20px;
    }
    .container {
      max-width: 620px;
      margin: auto;
      background: #fff;
      padding: 32px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    h1 { margin: 0 0 8px 0; font-size: 24px; }
    .subtitle { color: #64748b; font-size: 14px; margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #334155; }
    input[type="text"], input[type="number"], input[type="file"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 14px;
    }
    input:focus { outline: none; border-color: #1d4ed8; }
    .highlight-field { border-color: #93c5fd !important; background-color: #f8fafc; }
    .cover-preview { width: 90px; border-radius: 5px; margin-bottom: 8px; border: 1px solid #cbd5e1; }
    .btn-group { display: flex; gap: 10px; margin-top: 24px; }
    button, .btn-back {
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-save { background-color: #1d4ed8; color: #fff; }
    .btn-save:hover { background-color: #1e40af; }
    .btn-back { background-color: #e2e8f0; color: #334155; }
    .btn-back:hover { background-color: #cbd5e1; }
  </style>
</head>
<body>
  <div class="container">
    <h1><?= $isEdit ? 'Edit Stok & Edisi Buku' : 'Tambah Buku Baru' ?></h1>
    <p class="subtitle">
      <?= $isEdit
          ? 'Perbarui jumlah stok, edisi cetakan, atau informasi buku yang sudah terdaftar.'
          : 'Lengkapi formulir berikut untuk menambahkan buku baru ke katalog perpustakaan.' ?>
    </p>

    <form method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label for="title">Judul Buku</label>
        <input type="text" id="title" name="title" placeholder="Contoh: Bumi Manusia"
               value="<?= htmlspecialchars($buku['title'] ?? '') ?>" required>
      </div>

      <div class="row-2">
        <div class="form-group">
          <label for="author">Penulis</label>
          <input type="text" id="author" name="author" placeholder="Contoh: Pramoedya Ananta Toer"
                 value="<?= htmlspecialchars($buku['author'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="category">Kategori</label>
          <input type="text" id="category" name="category" placeholder="Contoh: Sastra, Teknologi"
                 value="<?= htmlspecialchars($buku['category'] ?? '') ?>" required>
        </div>
      </div>

      <div class="row-2">
        <div class="form-group">
          <label for="edition">Edisi Buku</label>
          <input type="text" id="edition" name="edition" class="highlight-field"
                 placeholder="Contoh: Edisi ke-1 / Edisi Revisi"
                 value="<?= htmlspecialchars($buku['edition'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="stock">Jumlah Stok</label>
          <input type="number" id="stock" name="stock" class="highlight-field" min="0"
                 value="<?= htmlspecialchars($buku['stock'] ?? 1) ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label for="cover">Sampul Buku (Opsional)</label>
        <?php if ($isEdit && !empty($buku['cover'])): ?>
          <div>
            <img src="../covers/<?= htmlspecialchars($buku['cover']) ?>" alt="Sampul saat ini" class="cover-preview">
          </div>
        <?php endif; ?>
        <input type="file" id="cover" name="cover" accept="image/*">
      </div>

      <div class="btn-group">
        <button type="submit" name="<?= $isEdit ? 'update' : 'submit' ?>" class="btn-save">
          <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' ?>
        </button>
        <a href="../index.php" class="btn-back">Kembali</a>
      </div>
    </form>
  </div>
</body>
</html>
