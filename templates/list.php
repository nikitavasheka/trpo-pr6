<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Менеджер заметок</title><link rel="stylesheet" href="/style.css"></head>
<body>
<header><div class="wrap"><strong>Практическая работа №6</strong><span>Пользователь: <?= e($name) ?></span></div></header>
<main>
<h1>Менеджер заметок</h1>
<p class="muted">Файловое хранилище JSON и сессия пользователя</p>
<?php if ($error !== ''): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if ($message !== ''): ?><p class="success" role="status"><?= e($message) ?></p><?php endif; ?>
<section><h2>Пользователь</h2><form method="post" action="/?page=notes" class="inline">
<input type="hidden" name="token" value="<?= e($token) ?>"><input type="hidden" name="action" value="set_name">
<label>Имя <select name="name"><option value="">Выберите пользователя</option><?php foreach ($users as $user): ?><option value="<?= e($user['name']) ?>" <?= $name === $user['name'] ? 'selected' : '' ?>><?= e($user['name']) ?></option><?php endforeach; ?></select></label><button>Выбрать</button></form>
<form method="post" action="/?page=notes"><input type="hidden" name="token" value="<?= e($token) ?>"><input type="hidden" name="action" value="clear"><button class="secondary">Сбросить имя</button></form></section>
<section><h2>Новая заметка</h2><form method="post" action="/?page=notes" class="inline"><input type="hidden" name="token" value="<?= e($token) ?>"><input type="hidden" name="action" value="add"><label>Название <input name="title" maxlength="120" value="<?= e($title) ?>" placeholder="Введите название"></label><button>Добавить</button></form></section>
<section><h2>Список заметок (<?= count($notes) ?>)</h2><?php if (!$notes): ?><p>Нет заметок для отображения.</p><?php else: ?><table><thead><tr><th>ID</th><th>Название</th><th>Статус</th></tr></thead><tbody><?php foreach ($notes as $note): ?><tr><td><?= $note['id'] ?></td><td><?= e($note['title']) ?></td><td><span class="<?= $note['done'] ? 'done' : 'pending' ?>"><?= $note['done'] ? 'Выполнено' : 'Не выполнено' ?></span></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section>
</main></body></html>
