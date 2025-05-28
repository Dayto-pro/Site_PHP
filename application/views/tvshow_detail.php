<h2><?= $tvshow->name ?></h2>
<head>
	<title>Détail de la série</title>
</head>


<!-- Poster -->
<p>
	<img src="data:image/jpeg;base64,<?= base64_encode($tvshow->jpeg) ?>"
     	alt="<?= $tvshow->name ?>" style="max-width:200px;">
</p>

<?php if (empty($episodes)): ?>
	<p>Aucun épisode trouvé pour cette série.</p>
<?php else: ?>
	<?php
	// Regrouper les épisodes par saison
	$bySeason = [];
	$specials = [];

	foreach ($episodes as $ep) {
    	if ($ep->season_number == 2147483647) {
        	$specials[] = $ep;
    	} else {
        	$bySeason[$ep->season_number][] = $ep;
    	}
	}

	ksort($bySeason); // trier les saisons dans l'ordre
	?>

	<?php foreach ($bySeason as $sNumber => $eps): ?>
    	<h3>Saison <?= $sNumber ?></h3>
    	<ul>
    	<?php foreach ($eps as $e): ?>
        	<li>Épisode <?= $e->episode_number ?> – <?= $e->episode_name ?></li>
    	<?php endforeach; ?>
    	</ul>
	<?php endforeach; ?>

	<?php if (!empty($specials)): ?>
    	<h3>Épisodes spéciaux</h3>
    	<ul>
    	<?php foreach ($specials as $e): ?>
        	<li><?= $e->episode_name ?></li>
    	<?php endforeach; ?>
    	</ul>
	<?php endif; ?>
<?php endif; ?>
