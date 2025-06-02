<main class="container">
    <h2>Connexion</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= html_escape($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('connexion/login') ?>">
        <label for="login">Identifiant :</label>
        <input type="text" name="login" id="login" required />

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required />

        <button type="submit">Se connecter</button>
    </form>

    <p style="margin-top: 1rem;">
        Pas encore de compte ?
        <a href="<?= site_url('connexion/register') ?>">Inscrivez-vous ici</a>.
    </p>
</main>
