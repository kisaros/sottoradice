<?php
$stmtStudents = $pdo->query("
    SELECT id, first_name, last_name, image, math_superpower, sort_order
    FROM students
    ORDER BY COALESCE(sort_order, id), id
");
$students = $stmtStudents->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <h2 class="text-left text-primary">Il team</h2>

    <h6 class="text-uppercase">La Docente</h6>

    <div class="row card-img-large align-items-center mx-0 mt-4 mb-2">
        <div class="col-12 col-md-8 px-0 mb-4 mb-md-0">
            <div class="d-flex align-items-center justify-content-start mb-4">
                <img class="profile-img"
                     src="<?php echo $dominio ?>assets/images/ol.jpg"
                     alt="Prof.ssa Ornella Leanza">
                <div class="ml-3">
                    <p class="text-h3 text-left font-weight-400 mb-0">Prof.ssa Ornella Leanza</p>
                    <p class="text-secondary text-left mb-0">Docente di Matematica – Web
                        Designer</p>
                </div>
            </div>
            <quote class="sans-serif-italic text-center text-md-left">
                “La matematica appare come un riflesso o una sintesi della bellezza dell’universo: è armonia
                come l’universo è armonia”.
            </quote>
        </div>

        <div class="col-12 col-md-4 px-0">
            <div class="bg-secondary-15 rounded-lg p-3 mb-2">
                <p class="text-h4 font-weight-600 text-pink mb-0">Matematica</p>
                <small class="">Disciplina insegnata all'IIS "Benedetto Radice"</small>
            </div>

            <div class="bg-secondary-15 rounded-lg p-3">
                <p class="text-h4 font-weight-600 text-teal mb-0">2025/26 <span
                            class="text-teal fa fa-arrow-right"></span></p>
                <small class="">Anno di avvio e realizzazione progetto</small>
            </div>
        </div>

    </div>


    <h6 class="text-uppercase mt-5">La classe</h6>


    <p>La classe 2A IT è la classe apripista di Sottoradice. Ogni studente ha contribuito ad almeno un progetto.
        Ogni studente ha fortemente voluto la realizzazione di Sottoradice.</p>

    <div class="d-flex flex-wrap align-items-center w-100 mt-4 mb-3">
        <small class="bg-warning-25 text-warning-plus text-uppercase py-1 px-3 mr-3 rounded-pill mb-3 mb-md-0"><span
                    class="fa fa-star mr-2"></span>classe fondatrice</small>
        <small class="text-secondary mr-3">Classe 2AIT – a.s. 2025/26</small>
        <small class="d-block bg-secondary-50" style="flex: 1; height: 1px;"> </small>
    </div>

    <div class="student-grid">
        <?php foreach ($students as $student): ?>
            <?php $name = trim($student['first_name'] . ' ' . $student['last_name']); ?>
            <article class="student-card">
                <img class="student-photo"
                     src="<?= htmlspecialchars($dominio . $student['image'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                     loading="lazy">
                <p class="student-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
                <small class="student-superpower"><?= htmlspecialchars($student['math_superpower'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
            </article>
        <?php endforeach; ?>
    </div>
</div>
