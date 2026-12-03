<h1>Інформація про студента</h1>
<p>ID: <?= e($student->id) ?></p>
<p>Ім'я: <?= e($student->name) ?></p>
<p>
    Група:
    <?php if ($group !== null): ?>
        <a href="<?= e(url('/groups/' . $group->id)) ?>">
            <?= e($group->name) ?>
        </a>
    <?php else: ?>
        Немає групи
    <?php endif; ?>
</p>
<a href="<?= e(url('/students')) ?>">Назад до студентів</a>