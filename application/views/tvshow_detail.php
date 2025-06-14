<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail de la série – <?= $tvshow->name ?></title>
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/detail.css') ?>">
</head>
<body>

<h2><?= $tvshow->name ?></h2>
<?php $CI =& get_instance(); ?>
<?php if ($CI->session->userdata('user_id')): ?>
    <p><a href="<?= base_url('index.php/critique/ajouter/'.$tvshow->id) ?>">Ajouter une critique</a></p>
<?php else: ?>
    <p><a href="<?= base_url('index.php/auth/login') ?>">Connectez-vous pour ajouter une critique</a></p>
<?php endif; ?>


<div class="poster">
    <img src="data:image/jpeg;base64,<?= base64_encode($tvshow->jpeg) ?>"
         alt="Affiche de <?= $tvshow->name ?>" style="max-width:200px;">
</div>
<br>
<br>
<br>
<br>
<?php
$bySeason = [];
$specials = [];

foreach ($episodes as $ep) {
    if ($ep->season_number == 2147483647) {
        $specials[] = $ep;
    } else {
        $bySeason[$ep->season_number][] = $ep;
    }
}

ksort($bySeason);
?>

<?php foreach ($bySeason as $seasonNumber => $seasonEpisodes): ?>
    <details>
        <summary><strong>Saison <?= $seasonNumber ?></strong></summary>
        <ul>
            <?php foreach ($seasonEpisodes as $ep): ?>
                <li>Épisode <?= $ep->episode_number ?> – <?= $ep->episode_name ?></li>
            <?php endforeach; ?>
        </ul>
    </details>
<?php endforeach; ?>

<?php if (!empty($specials)): ?>
    <details>
        <summary><strong>Épisodes spéciaux</strong></summary>
        <ul>
            <?php foreach ($specials as $ep): ?>
                <li><?= $ep->episode_name ?></li>
            <?php endforeach; ?>
        </ul>
    </details>
<?php endif; ?>
<hr>

<h3>Critiques</h3>

<?php if ($moyenne !== null): ?>
    <p>Note moyenne : <?= number_format($moyenne, 1) ?>/5</p>
<?php else: ?>
    <p>Aucune note pour l'instant.</p>
<?php endif; ?>

<?php if (!empty($critiques)): ?>
    <ul>
        <?php foreach ($critiques as $critique): ?>
            <li>
                <strong><?= htmlspecialchars($critique->firstname . ' ' . $critique->lastname) ?></strong>
                (<?= $critique->note ?>/5) :<br>
                <?= nl2br(htmlspecialchars($critique->commentaire)) ?><br>
                <small>Le <?= date('d/m/Y H:i', strtotime($critique->created_at)) ?></small>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune critique pour le moment.</p>
<?php endif; ?>

</body>
</html>
