<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Студенти та групи</title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>
<main>
    <h1>Студенти та їхні групи</h1>

    <p><a href="?page=groups">Переглянути групи</a></p>

    <?php foreach ($students as $student): ?>
        <section class="card">
            <h2><?= e($student->name) ?></h2>

            <?php $group = $student->group(); ?>

            <?php if ($group === null): ?>
                <p>Студент ще не має групи</p>
            <?php else: ?>
                <p>Група: <?= e($group->name) ?></p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>
</body>
</html>