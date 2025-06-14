<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>SERIES</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>

<body>
<main class='container'>

    <?php $CI =& get_instance(); ?>
    <?php if ($CI->session->userdata('firstname')): ?>
        <p><?= htmlspecialchars($CI->session->userdata('firstname')) ?> est connecté -
           <a href="<?= base_url('index.php/auth/logout') ?>">Déconnexion</a></p>
    <?php endif; ?>

    <nav>
        <ul>
            <li><strong>Séries</strong></li>
            <li><a href="<?= base_url('index.php/tvshow') ?>"><i class="fas fa-home"></i></a></li>

            <?php if (!$CI->session->userdata('firstname')): ?>
                <li><a href="<?= base_url('index.php/auth/login') ?>"><i class="fas fa-user"></i></a></li>
            <?php endif; ?>
        </ul>

        <ul>
            <li>
                <form method="GET" action="<?= base_url('index.php/tvshow') ?>" role="search">
                    <select name="type" aria-label="Type">
                        <option selected disabled value="">Genre</option>
                        <?php if (isset($genres)): ?>
                            <?php foreach ($genres as $genre): ?>
                                <option value="<?= htmlspecialchars($genre->name) ?>"><?= htmlspecialchars($genre->name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <input name="search" type="search" placeholder="Search" />
                    <input type="submit" value="Search" />
                </form>
            </li>
        </ul>
    </nav>
