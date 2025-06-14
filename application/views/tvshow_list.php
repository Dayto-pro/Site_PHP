<h6>Liste des séries</h6>

<section class="list">
    <?php foreach ($tvshow as $show): ?>
        <article>
            <header class="short-text">
                <?= anchor("index.php/tvshow/detail/{$show->id}", $show->name) ?>
            </header>
            <img src="data:image/jpeg;base64,<?= base64_encode($show->jpeg) ?>" alt="<?= $show->name ?>" />
            <footer class="short-text">
                <?= $show->nb ?> saison(s)
            </footer>
        </article>
    <?php endforeach; ?>
</section>