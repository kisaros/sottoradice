<?php
$groupedProjects = [];
foreach ($cardProjects as $project) {
    $groupedProjects[$project['project_group']][] = $project;
}
$firstGroup = true;
foreach ($groupedProjects as $group => $items):
    $groupLabel = $group === 'teacher_proposal' ? 'Proposta docente' : 'Esperienza di classe';
?>
    <div class="d-flex justify-content-center mb-4 <?= $firstGroup ? 'mt-3 mt-md-2' : 'mt-5' ?> position-relative">
        <hr class="border-top-dark position-center-center w-100 z-index-0 m-0">
        <div class="text-uppercase bg-white px-4 d-flex justify-content-center align-items-center position-relative mb-0" style="height: 30px; z-index:1;">
            <?= htmlspecialchars($groupLabel) ?>
        </div>
    </div>
    <div class="project-card-grid">
        <?php foreach ($items as $project): ?>
            <?php include __DIR__ . '/project-card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php $firstGroup = false; endforeach; ?>
