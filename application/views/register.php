<main class="container">
    <h2>Créer un compte</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= html_escape($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('connexion/register_submit') ?>">
        <label for="login">Email :</label>
        <input type="email" name="login" id="login" required />

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required />

        <button type="submit">S'inscrire</button>
    </form>
</main>
