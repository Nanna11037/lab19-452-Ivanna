<h1>Список користувачів</h1>
<?php if (empty($users)): ?>
    <p>Користувачів немає.</p>
<?php else: ?>
    <ul>
        <?php foreach ($users as $user): ?>
            <li>
                <a href="<?= e(url('/users/' . $user->id)) ?>">
                    <?= e($user->username) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>