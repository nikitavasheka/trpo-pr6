<?php
require_once __DIR__ . '/../src/storage.php';
require_once __DIR__ . '/../src/session.php';
function check(bool $result, string $name): void
{
    if (!$result) { throw new RuntimeException('Ошибка: ' . $name); }
    echo "OK: $name\n";
}
$data = __DIR__ . '/../data';
$users = loadData($data . '/users.json');
$scenarios = loadData($data . '/session_scenarios.json');
$session = [];
foreach ($scenarios as $case) {
    switch ($case['scenario']) {
        case 'new_session':
            $session = [];
            $result = currentName($session) === 'Гость' ? 'guest_or_default' : 'error';
            break;
        case 'set_name':
            setName($session, $case['value'], $users);
            $result = currentName($session) === $case['value'] ? 'stored' : 'error';
            break;
        case 'clear':
            clearName($session);
            $result = currentName($session) === 'Гость' ? 'default' : 'error';
            break;
        default: throw new RuntimeException('Неизвестный сценарий');
    }
    check($result === $case['expected'], $case['scenario']);
}
$notes = loadNotes($data . '/notes.json');
check(count($notes) >= 2, 'Исходные заметки');
$path = tempnam(sys_get_temp_dir(), 'pr06-');
try {
    saveData($path, $notes);
    addNote($path, 'Тестовая заметка');
    $updated = loadNotes($path);
    check(count($updated) === count($notes) + 1, 'Добавление и чтение');
    check(count(array_unique(array_column($updated, 'id'))) === count($updated), 'Уникальные ID');
    file_put_contents($path, '{broken');
    try { loadNotes($path); $caught = false; } catch (JsonException $e) { $caught = true; }
    check($caught, 'Повреждённый JSON');
    unlink($path);
    try { loadNotes($path); $caught = false; } catch (RuntimeException $e) { $caught = true; }
    check($caught, 'Отсутствующий JSON');
} finally {
    if (is_file($path)) { unlink($path); }
    if (is_file($path . '.lock')) { unlink($path . '.lock'); }
}
echo "Все проверки пройдены\n";
