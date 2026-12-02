<?php
function loadData(string $path): array
{
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Файл данных отсутствует или недоступен.');
    }
    $raw = @file_get_contents($path);
    if ($raw === false) {
        throw new RuntimeException('Не удалось прочитать файл данных.');
    }
    $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data) || !array_is_list($data)) {
        throw new RuntimeException('Ожидался список записей JSON.');
    }
    return $data;
}

function saveData(string $path, array $data): void
{
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    $temp = @tempnam(dirname($path), 'notes-');
    if ($temp === false) {
        throw new RuntimeException('Не удалось создать временный файл.');
    }
    try {
        if (@file_put_contents($temp, $json . PHP_EOL) === false || !@rename($temp, $path)) {
            throw new RuntimeException('Не удалось сохранить данные.');
        }
    } finally {
        if (is_file($temp)) { @unlink($temp); }
    }
}

function addNote(string $path, string $title): void
{
    $lock = @fopen($path . '.lock', 'c');
    if ($lock === false) { throw new RuntimeException('Хранилище недоступно для записи.'); }
    try {
        if (!flock($lock, LOCK_EX)) { throw new RuntimeException('Не удалось заблокировать хранилище.'); }
        $notes = loadNotes($path);
        $id = $notes ? max(array_column($notes, 'id')) + 1 : 1;
        $notes[] = ['id' => $id, 'title' => $title, 'done' => false];
        saveData($path, $notes);
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function loadNotes(string $path): array
{
    $notes = loadData($path);
    $ids = [];
    foreach ($notes as $note) {
        if (!is_array($note) || !is_int($note['id'] ?? null) || $note['id'] < 1 || !is_string($note['title'] ?? null) || !is_bool($note['done'] ?? null) || isset($ids[$note['id']])) {
            throw new RuntimeException('Некорректная структура заметок.');
        }
        $ids[$note['id']] = true;
    }
    return $notes;
}
