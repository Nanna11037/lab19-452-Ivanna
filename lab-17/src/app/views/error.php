
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Помилка</title>
</head>
<body>
    <h1>Помилка 404</h1>
    <p><?= e($message ?? 'Сторінку не знайдено') ?></p>
    <a href="<?= e(url('/groups')) ?>">На головну</a>
</body>
</html>