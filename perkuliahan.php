<?php

class Perkuliahan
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
        return $this->conn->query("SELECT * FROM perkuliahan");
    }
}

$perkuliahan = new Perkuliahan();
$data = $perkuliahan->tampilData();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Perkuliahan</title>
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
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>Data Perkuliahan</h1>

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