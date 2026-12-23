<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Portal Guru' ?> - SMAN 1 Semarang</title>
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden text-gray-800 font-sans">

    <!-- Sidebar Guru -->
    <?= $this->include('partials/sidebar') ?>

    <!-- Kontainer Utama -->
    <div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
        
        <!-- Topbar Guru -->
        <?= $this->include('partials/topbar') ?>

        <!-- Area Konten Utama -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            <?= $this->renderSection('content') ?>
        </main>

    </div>
</body>
</html>