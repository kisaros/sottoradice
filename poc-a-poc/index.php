<?php
$progetti = [
        ['titolo' => 'Tombola Matematica', 'tag' => 'Gioco e logica', 'icona' => '🎲', 'url' => '../progetti/tombola-matematica', 'colore' => '#ffcf66', 'descrizione' => 'La matematica diventa una sfida da giocare insieme.'],
        ['titolo' => 'La scuola pitagorica e √2', 'tag' => 'Storia e matematica', 'icona' => '√2', 'url' => '#pitagorica', 'colore' => '#b9e9df', 'descrizione' => 'Ricerca sulla nascita di √2 e la scuola pitagorica. I migliori PowerPoint realizzati dalla classe.'],
        ['titolo' => 'Super Mario e i vettori', 'tag' => 'Matematica e videogiochi', 'icona' => '↗', 'url' => '../progetti/super-mario-e-i-vettori', 'colore' => '#ffc0ce', 'descrizione' => 'Direzione, verso e modulo in un’avventura interattiva.'],
        ['titolo' => 'Pac-Man 3D', 'tag' => 'Grafica e programmazione', 'icona' => '◉', 'url' => '../progetti/pac-man-3d', 'colore' => '#c9c5ff', 'descrizione' => 'Un classico reinventato in tre dimensioni.'],
];
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="POC-a-POC: il laboratorio di orientamento al lavoro in reti e sistemi ICT.">
    <title>POC-a-POC | Il nostro laboratorio ICT</title>
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
          integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/partials/navbar.php'; ?>
<main id="inizio">
    <?php require __DIR__ . '/partials/hero.php'; ?>
    <?php require __DIR__ . '/partials/percorso.php'; ?>
    <?php require __DIR__ . '/partials/agenzie.php'; ?>
    <?php require __DIR__ . '/partials/professioni.php'; ?>
    <?php require __DIR__ . '/partials/oltre-codice.php'; ?>
    <?php require __DIR__ . '/partials/commesse.php'; ?>
    <?php require __DIR__ . '/partials/diario.php'; ?>
    <?php require __DIR__ . '/partials/studenti.php'; ?>
    <?php require __DIR__ . '/partials/closing.php'; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
        crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
        crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6orUQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
        crossorigin="anonymous"></script>
<script src="assets/js/diario.js" defer></script>
<script src="assets/js/poc.js" defer></script>
</body>
</html>
