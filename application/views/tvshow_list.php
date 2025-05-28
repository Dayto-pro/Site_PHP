<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Liste des séries</title>
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets/style.css') ?>">
</head>

<body>
	<h2>Liste des séries</h2>
	<section class="list">
    	<?php foreach ($tvshows as $show): ?>
        	<article>
            	<header class="short-text">
                	<?= anchor("tvshow/detail/{$show->id}", $show->name) ?>
            	</header>

            	<img src="data:image/jpeg;base64,<?= base64_encode($show->jpeg) ?>"
                 	alt="<?= $show->name ?>" />

            	<footer class="short-text">
                	<?= $show->seasons_count ?> saison<?= ($show->seasons_count > 1 ? 's' : '') ?>
            	</footer>
        	</article>
    	<?php endforeach; ?>
	</section>
</body>
</html>

