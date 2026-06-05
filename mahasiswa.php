<?php
$conn = mysqli_connect("localhost", "root", "", "db_siakad");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM mahasiswa");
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
        while($field = mysqli_fetch_field($result)){
            echo "<th>$field->name</th>";
        }
        ?>
    </tr>

    <?php
    mysqli_data_seek($result, 0);

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        foreach($row as $data){
            echo "<td>$data</td>";
        }
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>