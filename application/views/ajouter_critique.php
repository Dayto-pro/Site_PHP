<main class="container">
    <h2>Ajouter une critique pour : <?= htmlspecialchars($tvshow->name) ?></h2>

    <form method="post">
        <label for="note">Note sur 5 :</label>
        <input type="number" id="note" name="note" min="0" max="5" step="0.5" required>

        <label for="commentaire">Commentaire :</label>
        <textarea id="commentaire" name="commentaire" rows="4"></textarea>

        <button type="submit">Valider</button>
    </form>
</main>
