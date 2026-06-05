<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Koneksi
{
    public $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "db_siakad");

        if ($this->conn->connect_error) {
            die("Koneksi Gagal: " . $this->conn->connect_error);
        }

        echo "<p style='color:green;'>✓ Berhasil terkoneksi ke database db_siakad</p>";
    }
}

$koneksi = new Koneksi();

$query = $koneksi->conn->query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <?php
        while ($field = $query->fetch_field()) {
            echo "<th>" . $field->name . "</th>";
        }
        ?>
    </tr>

    <?php
    $query->data_seek(0);

    while ($row = $query->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $data) {
            echo "<td>" . $data . "</td>";
        }
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>