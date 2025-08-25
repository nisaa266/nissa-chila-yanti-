<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Toko Cake Manis</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fdf6f9;
        }

        /* Navigasi */
        

        /* Header */
        header {
            background-color: #fff5f8;
            padding: 3rem;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        header h1 {
            color: #cc3366;
            margin-bottom: 1rem;
        }

        header p {
            font-size: 1.1rem;
        }

        /* Konten */
        .content {
            padding: 2rem;
            text-align: center;
        }

        .content h2 {
            color: #cc3366;
            margin-bottom: 1rem;
        }

        .content p {
            max-width: 600px;
            margin: 0 auto;
        }

        /* Footer */
        
    </style>
</head>
<body>

    <!-- Navigasi -->
    <?php include "navbar.php"; ?>

    <!-- Header -->
    <header>
        <h1>Selamat Datang di Toko Cake Manis</h1>
        <p>Kue enak dengan harga terjangkau untuk semua acara spesial Anda</p>
    </header>

    <!-- Konten -->
    <div class="content">
        <h2>Kenapa Pilih Kami?</h2>
        <p>
            Kami menyediakan berbagai macam kue lezat dengan bahan berkualitas tinggi.
            Cocok untuk ulang tahun, pernikahan, acara keluarga, dan berbagai momen spesial Anda.
        </p>
    </div>

    <!-- Footer -->
            <?php include "footer.php"; ?>

</body>
</html>
