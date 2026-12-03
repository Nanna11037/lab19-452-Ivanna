<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Групи та студенти</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main>
    <h1>Групи та пов'язані студенти</h1>
    <p><a href="?page=students">Переглянути студентів</a></p>
    <?php foreach ($groups as $group): ?>
        <section class="card">
            <h2><?= e($group->name) ?></h2>

            <?php $students = $group->students(); ?>

            <?php if ($students === []): ?>
                <p>У цій групі поки немає студентів</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($students as $student): ?>
                        <li><?= e($student->name) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>
</body>
</html>