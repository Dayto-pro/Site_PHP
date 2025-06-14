<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Connexion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
<main class="container">

    <h2>Connexion</h2>
    <p><a href="<?= base_url('index.php/tvshow') ?>">Revenir a l'accueil</a></p>
    <?php if ($this->session->flashdata('error')): ?>
        <p style="color: red;"><?= html_escape($this->session->flashdata('error')) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= base_url('index.php/auth/do_login') ?>">
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore inscrit ? <a href="<?= base_url('index.php/auth/register') ?>">S'inscrire</a></p>

</main>
</body>
</html>
