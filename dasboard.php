<?php

class Dashboard
{
    public $conn;

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "db_siakad");

        if ($this->conn->connect_error) {
            die("Koneksi Gagal : " . $this->conn->connect_error);
        }
    }

    public function hitungData($tabel)
    {
        $query = $this->conn->query("SELECT * FROM $tabel");
        return $query->num_rows;
    }
}

$dashboard = new Dashboard();

$dosen = $dashboard->hitungData("dosen");
$mahasiswa = $dashboard->hitungData("mahasiswa");
$matkul = $dashboard->hitungData("matkul");
$perkuliahan = $dashboard->hitungData("perkuliahan");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard SIAKAD</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        .wrapper{
            display:flex;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#1e293b;
            position:fixed;
            left:0;
            top:0;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            padding:25px 0;
            border-bottom:1px solid #334155;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 20px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#334155;
        }

        .main{
            margin-left:250px;
            width:100%;
            padding:20px;
        }

        .header{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }

        .header h1{
            color:#1e293b;
        }

        .container{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
        }

        .card{
            border-radius:15px;
            padding:30px;
            color:white;
            text-align:center;
            box-shadow:0 4px 10px rgba(0,0,0,0.15);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-8px);
        }

        .card h3{
            margin-bottom:15px;
            font-size:22px;
        }

        .jumlah{
            font-size:45px;
            font-weight:bold;
        }

        .dosen{
            background:#0d6efd;
        }

        .mahasiswa{
            background:#198754;
        }

        .matkul{
            background:#fd7e14;
        }

        .perkuliahan{
            background:#dc3545;
        }

    </style>

</head>
<body>

<div class="wrapper">

    <div class="sidebar">

        <h2>SIAKAD</h2>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="dosen.php">👨‍🏫 Data Dosen</a>
        <a href="mahasiswa.php">🎓 Data Mahasiswa</a>
        <a href="matkul.php">📚 Data Mata Kuliah</a>
        <a href="perkuliahan.php">📝 Data Perkuliahan</a>

    </div>

    <div class="main">

        <div class="header">
            <h1>Dashboard Sistem Informasi Akademik</h1>
        </div>

        <div class="container">

            <div class="card dosen">
                <h3>Total Dosen</h3>
                <div class="jumlah">
                    <?php echo $dosen; ?>
                </div>
            </div>

            <div class="card mahasiswa">
                <h3>Total Mahasiswa</h3>
                <div class="jumlah">
                    <?php echo $mahasiswa; ?>
                </div>
            </div>

            <div class="card matkul">
                <h3>Total Mata Kuliah</h3>
                <div class="jumlah">
                    <?php echo $matkul; ?>
                </div>
            </div>

            <div class="card perkuliahan">
                <h3>Total Perkuliahan</h3>
                <div class="jumlah">
                    <?php echo $perkuliahan; ?>
                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>