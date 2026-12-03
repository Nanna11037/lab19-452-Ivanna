<h1>Інформація про користувача</h1>
<p>ID: <?= e($user->id) ?></p>
<p>Ім'я користувача: <?= e($user->username) ?></p>
<p>Email: <?= e($user->email) ?></p>
<a href="<?= e(url('/users')) ?>">Назад до користувачів</a>