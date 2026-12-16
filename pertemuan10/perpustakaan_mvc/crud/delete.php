<?php
require_once __DIR__ . '/../controller/book.php';

$book = new Book();

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $book->deleteBook($id);
    echo "<script>alert('Data buku berhasil dihapus'); window.location.href='../index.php';</script>";
} else {
    echo "<script>alert('ID buku tidak ditemukan'); window.location.href='../index.php';</script>";
}
?>
