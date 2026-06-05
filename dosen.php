<?php

class Dosen
{
    public $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "db_siakad");

        if ($this->conn->connect_error) {
            die("Koneksi Gagal : " . $this->conn->connect_error);
        }
    }

    public function tampilData()
    {
        return $this->conn->query("SELECT * FROM dosen");
    }
}

$dosen = new Dosen();
$data = $dosen->tampilData();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <style>
        body{
            font-family: Times New Roman;
        }

        table{
            border-collapse: collapse;
            width: 100%;
        }

        th, td{
            border: 1px solid black;
            padding: 8px;
        }

        th{
            text-align: center;
        }
    </style>
</head>
<body>

<h1>Data Dosen</h1>

<table>
    <tr>
        <?php
        while($field = $data->fetch_field()){
            echo "<th>".$field->name."</th>";
        }
        ?>
    </tr>

    <?php
    $data->data_seek(0);

    while($row = $data->fetch_assoc()){
        echo "<tr>";

        foreach($row as $value){
            echo "<td>".$value."</td>";
        }

        echo "</tr>";
    }
    ?>
</table>

</body>
</html>