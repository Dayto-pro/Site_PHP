<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Inscription</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
<main class="container">

    <h2>Inscription</h2>
    <p><a href="<?= base_url('index.php/tvshow') ?>">Revenir a l'accueil</a></p>
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= html_escape($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= base_url('index.php/auth/do_register') ?>">

        <label for="firstname">Prénom :</label>
        <input type="text" name="firstname" id="firstname" required>

        <label for="lastname">Nom :</label>
        <input type="text" name="lastname" id="lastname" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required>

        <label for="password_confirm">Confirmez le mot de passe :</label>
        <input type="password" name="password_confirm" id="password_confirm" required>

        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà inscrit ? <a href="<?= base_url('index.php/auth/login') ?>">Connexion</a></p>

</main>
</body>
</html>
