<?php
date_default_timezone_set("Asia/Jakarta");
$nama = "Azka Najmatusyakura";
$foto = "najma.jpeg"; // Pastikan file fotomu namanya ini
$jam = date("H");
$ucapan = ($jam < 11) ? "Selamat Pagi" : (($jam < 15) ? "Selamat Siang" : (($jam < 18) ? "Selamat Sore" : "Selamat Malam"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Pro - <?php echo $nama; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            color: white;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.8);
            transition: 0.4s;
        }
        .glass-card:hover {
            transform: translateY(-10px);
            border-color: #00d2ff;
        }
        .profile-img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #052931;
            box-shadow: 0 0 20px #00d2ff;
            cursor: pointer;
            transition: 0.5s;
        }
        .profile-img:hover {
            transform: rotate(360deg);
        }
        .btn-custom {
            background: linear-gradient(45deg, #26a5c2, #091b35);
            border: none;
            color: white;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-custom:hover {
            box-shadow: 0 0 20px #00d2ff;
            color: white;
            transform: scale(1.05);
        }
        .text-neon {
            color: #0c0657;
            text-shadow: 0 0 10px #00d2ff;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="glass-card">
                <img src="<?php echo $foto; ?>" alt="Foto Azka" class="profile-img mb-4" onclick="alert('Hallo! Saya <?php echo $nama; ?>. Semangat PPLG!')">
                
                <h4 class="fw-light mb-0"><?php echo $ucapan; ?>!</h4>
                <h1 class="fw-bold text-neon mb-3"><?php echo $nama; ?></h1>
                
                <p class="mb-4">Siswa yang sedang meraih cita-cita menjadi devoloper!</p>
                
                <hr style="border-color: rgba(255,255,255,0.2)">
                
                <div class="row text-start my-4">
                    <div class="col-5 fw-bold">Keahlian:</div>
                    <div class="col-7">Memasang Lego dan Memasak</div>
                    <div class="col-5 fw-bold">Status:</div>
                    <div class="col-7">Pelajar Aktif</div>
                </div>

                <a href="biodata.php" class="btn-custom">Lihat Biodata</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>