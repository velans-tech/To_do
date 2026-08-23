<?php

define('TASKS_FILE', __DIR__ . '/tasks.json');

function loadTasks(): array {
    if (!file_exists(TASKS_FILE)) {
        return [];
    }
    $json = file_get_contents(TASKS_FILE);
    $tasks = json_decode($json, true);
    return is_array($tasks) ? $tasks : [];
}

function saveTasks(array $tasks): void {
    file_put_contents(TASKS_FILE, json_encode($tasks, JSON_PRETTY_PRINT));
}

function addTask(string $title): void {
    $tasks = loadTasks();

    $newId = 1;
    if (count($tasks) > 0) {
        $ids = array_column($tasks, 'id');
        $newId = max($ids) + 1;
    }

    $tasks[] = [
        'id'    => $newId,
        'title' => trim($title),
        'done'  => false,
    ];

    saveTasks($tasks);
}


function toggleTask(int $id): void {
    $tasks = loadTasks();
    foreach ($tasks as &$task) {
        if ($task['id'] === $id) {
            $task['done'] = !$task['done'];
            break;
        }
    }
    unset($task);
    saveTasks($tasks);
}


function deleteTask(int $id): void {
    $tasks = loadTasks();
    $tasks = array_values(array_filter($tasks, fn($task) => $task['id'] !== $id));
    saveTasks($tasks);
}
