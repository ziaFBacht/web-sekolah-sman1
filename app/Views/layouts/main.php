<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> | SMA Negeri 1 Semarang</title>
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex flex-col min-h-screen">

    <!-- Memanggil Navbar -->
    <?= $this->include('partials/navbar') ?>

    <!-- Area Konten Dinamis -->
    <main class="flex-grow">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Memanggil Footer -->
    <?= $this->include('partials/footer') ?>

</body>
</html>