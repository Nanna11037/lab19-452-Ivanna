<h1>Інформація про групу</h1>
<p>ID: <?= e($group->id) ?></p>
<p>Назва: <?= e($group->name) ?></p>
<h2>Студенти групи</h2>
<?php if (empty($students)): ?>
    <p>У групі немає студентів.</p>
<?php else: ?>
    <ul>
        <?php foreach ($students as $student): ?>
            <li>
                <a href="<?= e(url('/students/' . $student->id)) ?>">
                    <?= e($student->name) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<p>
    <a href="<?= e(url('/groups')) ?>">Назад до груп</a>
</p>
<p>
    <a href="<?= e(url('/groups/' . $group->id . '/edit')) ?>">
        Редагувати
    </a>
</p>
<form method="POST"
      action="<?= e(url('/groups/' . $group->id . '/delete')) ?>">
    <?= $this->csrfField() ?>
    <button type="submit">Видалити групу</button>
</form>