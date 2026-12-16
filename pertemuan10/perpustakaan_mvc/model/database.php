<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_perpustakaan_mvc');

class Database
{
    protected $mysqli;
    protected $query;

    public function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            die("Koneksi Gagal: " . $this->mysqli->connect_error);
        }
    }

    public function connection()
    {
        return $this->mysqli;
    }

    public function table($table)
    {
        $this->query = "SELECT * FROM $table";
        return $this;
    }


    public function where($arr = array())
    {
        $sql = ' WHERE ';
        if (count($arr) == 1) {
            foreach ($arr as $key => $value) {
                $val = $this->mysqli->real_escape_string((string)$value);
                $sql .= $key . " = '" . $val . "'";
            }
        } else {
            foreach ($arr as $key => $value) {
                $val = $this->mysqli->real_escape_string((string)$value);
                $sql .= $key . " = '" . $val . "' AND ";
            }
            $sql = substr($sql, 0, -5);
        }
        $this->query .= $sql;
        return $this;
    }

    public function get()
    {
        $result = $this->mysqli->query($this->query);
        if (!$result) {
            die("Query gagal: " . $this->mysqli->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);
        $columns = '';
        $vals = '';

        foreach ($arr as $key => $value) {
            $columns .= $key . ", ";
            $val = $this->mysqli->real_escape_string((string)$value);
            $vals .= "'" . $val . "', ";
        }

        $this->query .= " (" . substr($columns, 0, -2) . ") VALUES (" . substr($vals, 0, -2) . ")";
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        return $q->execute();
    }

    public function update($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);
        $part = explode(' WHERE ', $this->query);

        $val = '';
        foreach ($arr as $key => $value) {
            $escaped = $this->mysqli->real_escape_string((string)$value);
            $val .= $key . " = '" . $escaped . "', ";
        }

        $this->query = $part[0] . " SET " . substr($val, 0, -2) . " WHERE " . $part[1];
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        return $q->execute();
    }

    public function delete()
    {
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);
        return $q->execute();
    }
}
?>
