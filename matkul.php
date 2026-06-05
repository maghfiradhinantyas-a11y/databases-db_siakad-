<?php

class Matkul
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
        return $this->conn->query("SELECT * FROM matkul");
    }
}

$matkul = new Matkul();
$data = $matkul->tampilData();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <style>
        body{
            font-family: Times New Roman;
        }

        h1{
            margin-left: 10px;
        }

        table{
            border-collapse: collapse;
            width: 95%;
            margin-left: 10px;
        }

        th, td{
            border: 1px solid black;
            padding: 10px;
        }

        th{
            text-align: center;
        }
    </style>
</head>
<body>

<h1>Data Mata Kuliah</h1>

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