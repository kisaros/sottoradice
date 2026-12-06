<?php
$id = $project['id'];
$color = $project['category_color'] ?: 'primary';
$hasImage = !empty($project['card_image']) && !empty($project['show_card_image']);
$featured = !empty($project['featured']);
$tags = $cardContext === 'home' ? (isset($homeProjectTags[$id]) ? [$homeProjectTags[$id]] : []) : ($projectTags[$id] ?? []);
$students = $projectStudents[$id] ?? [];
$classes = $projectClasses[$id] ?? [];
$teachers = $projectTeachers[$id] ?? [];
$shownStudents = array_slice($students, 0, 3);
$remainingStudents = max(count($students) - count($shownStudents), 0);
?>
<a class="box-link project-card border rounded-lg<?= $featured ? ' project-card--featured' : '' ?><?= $hasImage ? ' project-card--image' : '' ?>"
   href="<?= $dominio ?>progetti/<?= htmlspecialchars($project['slug']) ?>"
   title="<?= htmlspecialchars($project['title']) ?> | Sottoradice">
    <?php if ($hasImage): ?>
        <picture class="project-card__picture bg-<?= htmlspecialchars($color) ?>-25">
            <img class="object-cover" src="<?= $dominio . htmlspecialchars($project['card_image']) ?>"
                 alt="<?= htmlspecialchars($project['title']) ?>">
        </picture>
    <?php endif; ?>
    <div class="project-card__body p-4">
        <small class="text-<?= htmlspecialchars($color) ?>
                      font-weight-500
                      d-flex align-items-center justify-content-start mb-2">

            <span class="rounded-xsmall
                         bg-<?= htmlspecialchars($color) ?>
                         mr-3"></span>

            <span>
                <?= htmlspecialchars($project['category_name']) ?>
            </span>

        </small>


        <h3>
            <?= htmlspecialchars($project['title']) ?>
        </h3>


        <p class="text-secondary">
            <?= htmlspecialchars($project['subtitle']) ?>
        </p>


        <div class="d-flex align-items-center justify-content-between mt-auto pt-3">

            <div>

                <?php foreach ($tags as $tag): ?>

                    <small class="bg-<?= htmlspecialchars($color) ?>-25
                                  text-<?= htmlspecialchars($color) ?>
                                  px-2 rounded-pill mb-0 mr-1">

                        <?= htmlspecialchars($tag['label']) ?>

                    </small>

                <?php endforeach; ?>

            </div>


            <?php if ($cardContext === 'archive' && !empty($project['school_year'])): ?>

                <small class="text-secondary">
                    a.s. <?= htmlspecialchars($project['school_year']) ?>
                </small>

            <?php endif; ?>

            <?php if ($cardContext === 'home'): ?>
                <span class="icon icon-arrow-right"></span>
            <?php endif; ?>

        </div>

        <?php if ($cardContext === 'archive'): ?>
            <div class="d-flex align-items-center justify-content-between mt-3">


                <?php if ($cardContext === 'archive' && !empty($students)): ?>

                    <!-- STUDENTI -->

                    <div class="team-foto d-flex align-items-center justify-content-start">

                        <?php foreach ($shownStudents as $student): ?>

                            <img class="profile-img"
                                 src="<?= $dominio . htmlspecialchars($student['image']) ?>"
                                 alt="<?= htmlspecialchars(
                                         $student['first_name'] . ' ' . $student['last_name']
                                 ) ?>">

                        <?php endforeach; ?>


                        <?php if ($remainingStudents > 0): ?>

                            <div class="link-plus profile-img bg-white-50 rounded-circle d-flex align-items-center justify-content-center">

                                <small class="text-secondary font-weight-300">
                                    +<?= $remainingStudents ?>
                                </small>

                            </div>

                        <?php endif; ?>


                        <?php if (!empty($classes)): ?>

                            <small class="text-secondary mb-0 ml-2">

                                <?php

                                $classLabels = [];

                                foreach ($classes as $class) {
                                    $classLabels[] = $class['name'];
                                }

                                echo htmlspecialchars(
                                        implode(' · ', $classLabels)
                                );

                                ?>

                            </small>

                        <?php endif; ?>

                    </div>


                <?php elseif ($cardContext === 'archive' && !empty($teachers)): ?>

                    <!-- DOCENTI -->

                    <div class="team-foto d-flex align-items-center justify-content-start">

                        <?php foreach ($teachers as $teacher): ?>

                            <?php if (!empty($teacher['image'])): ?>

                                <img class="profile-img"
                                     src="<?= $dominio . htmlspecialchars($teacher['image']) ?>"
                                     alt="<?= htmlspecialchars(
                                             trim(
                                                     ($teacher['title'] ?? '') . ' ' .
                                                     ($teacher['first_name'] ?? '') . ' ' .
                                                     ($teacher['last_name'] ?? '')
                                             )
                                     ) ?>">

                            <?php endif; ?>

                        <?php endforeach; ?>


                        <small class="text-secondary mb-0 ml-2">

                            <?php

                            $teacherNames = [];

                            foreach ($teachers as $teacher) {

                                $teacherNames[] = trim(
                                        ($teacher['title'] ?? '') . ' ' .
                                        ($teacher['first_name'] ?? '') . ' ' .
                                        ($teacher['last_name'] ?? '')
                                );

                            }

                            echo htmlspecialchars(
                                    implode(' · ', $teacherNames)
                            );

                            ?>

                        </small>

                    </div>


                <?php else: ?>

                    <div></div>

                <?php endif; ?>


                <span class="icon icon-arrow-right"></span>

            </div>
        <?php endif; ?>

    </div>
</a>
