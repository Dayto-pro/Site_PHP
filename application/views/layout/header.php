<!doctype html>
<html lang="fr">
<head>
	<meta charset="UTF-8" />
	<title>Séries</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<?= link_tag('assets/style.css') ?>
</head>
<body>
<main class="container">
	<nav>
		<ul>
			<li><strong>Séries</strong></li>
			<li><a href="<?= site_url('tvshow') ?>"><i class="fas fa-home"></i></a></li>
			<a href="<?= site_url('connexion') ?>"><i class="fas fa-user"></i></a>
		</ul>
		<ul>
			<li>
				<form method="GET" action="<?= site_url('tvshow') ?>" role="search">
					<select name="type" aria-label="Genre">
						<option value="">Genres</option>
						<?php foreach ($genres as $g): ?>
							<option value="<?= $g->name ?>" <?= ($this->input->get('type') == $g->name) ? 'selected' : '' ?>>
								<?= $g->name ?>
							</option>
						<?php endforeach; ?>
					</select>
					<input name="search" type="search" placeholder="Rechercher..." value="<?= html_escape($this->input->get('search')) ?>" />
					<input type="submit" value="Search" />
				</form>
			</li>
		</ul>
	</nav>



