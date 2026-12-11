<?php
require_once __DIR__ . "/../model/database.php";

class Book
{
    protected $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllBooks()
    {
        return $this->db->table('books')->get();
    }

    public function getBookById($id)
    {
        return $this->db->table('books')->where(['id' => $id])->get();
    }

    public function addBook($data)
    {
        return $this->db->table('books')->insert($data);
    }

    public function updateBook($id, $data)
    {
        return $this->db->table('books')->where(['id' => $id])->update($data);
    }

    public function deleteBook($id)
    {
        return $this->db->table('books')->where(['id' => $id])->delete();
    }
}
?>
