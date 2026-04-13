<?php

declare(strict_types=1);
function groupUsersByRole(array $users): array {
    $g = [];

    foreach ($users as $user) {
        $role = $user['role'];
        $name = $user['name'];
        if (!isset($g[$role])) {
            $g[$role] = [];
        }
        $g[$role][] = $name;
    }

    return $g;
}

$users = [
    ['name' => 'Kira', 'role' => 'user'],
    ['name' => 'Grisha', 'role' => 'user'],
    ['name' => 'Andrey', 'role' => 'admin'],
];

$result = groupUsersByRole($users);

print_r($result);