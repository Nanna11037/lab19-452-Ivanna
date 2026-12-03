<h1>Створення групи</h1>
<?php if (!empty($error)): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>
<form method="POST" action="<?= e(url('/groups')) ?>">
    <?= $this->csrfField() ?>
    <label for="name">Назва групи:</label>
    <input
        type="text"
        id="name"
        name="name"
        maxlength="80"
        required
        value="<?= e($name ?? '') ?>"
    >
    <button type="submit">Створити</button>
</form>
<a href="<?= e(url('/groups')) ?>">Назад</a>