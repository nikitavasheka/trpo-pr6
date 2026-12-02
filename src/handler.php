<?php
require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/session.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render(string $template, array $data): void
{
    extract($data, EXTR_SKIP);
    require $template;
}

function field(array $input, string $key): string
{
    $value = $input[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function handleRequest(string $directory): void
{
    $page = $_GET['page'] ?? 'notes';
    if ($page !== 'notes') {
        http_response_code(404);
        render(__DIR__ . '/../templates/404.php', ['name' => currentName($_SESSION)]);
        return;
    }
    $notes = [];
    $users = [];
    $error = '';
    $title = '';
    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);
    try {
        $users = loadData($directory . '/users.json');
        $notes = loadNotes($directory . '/notes.json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = field($_POST, 'action');
            if (!hash_equals($_SESSION['token'], field($_POST, 'token'))) {
                throw new InvalidArgumentException('Обновите страницу и повторите действие.');
            }
            if ($action === 'add') {
                $title = field($_POST, 'title');
                if ($title === '' || preg_match('/^.{1,120}$/us', $title) !== 1) {
                    throw new InvalidArgumentException('Введите название заметки от 1 до 120 символов.');
                }
                addNote($directory . '/notes.json', $title);
                $_SESSION['message'] = 'Заметка добавлена.';
            } elseif ($action === 'set_name') {
                setName($_SESSION, field($_POST, 'name'), $users);
                $_SESSION['message'] = 'Пользователь выбран.';
            } elseif ($action === 'clear') {
                clearName($_SESSION);
                $_SESSION['message'] = 'Имя сброшено.';
            } else {
                throw new InvalidArgumentException('Неизвестное действие.');
            }
            header('Location: /?page=notes', true, 303);
            exit;
        }
    } catch (JsonException $exception) {
        $error = 'Файл JSON повреждён. Восстановите исходные данные.';
        http_response_code(500);
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
        http_response_code(500);
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
        http_response_code(400);
    }
    $name = currentName($_SESSION);
    $token = $_SESSION['token'];
    render(__DIR__ . '/../templates/list.php', compact('notes', 'users', 'error', 'title', 'message', 'name', 'token'));
}
