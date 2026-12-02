<?php
function currentName(array $session): string
{
    return $session['display_name'] ?? 'Гость';
}

function setName(array &$session, string $name, array $users): void
{
    if (!in_array($name, array_column($users, 'name'), true)) {
        throw new InvalidArgumentException('Выберите пользователя из списка.');
    }
    $session['display_name'] = $name;
}

function clearName(array &$session): void
{
    unset($session['display_name']);
}
