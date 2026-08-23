<?php
require_once 'functions.php';

$tasks = loadTasks();
$totalCount = count($tasks);
$doneCount = count(array_filter($tasks, fn($t) => $t['done']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do | Core PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>My Tasks</h1>
        <p class="stats"><?= $doneCount ?> of <?= $totalCount ?> completed</p>

        <form action="add.php" method="POST" class="add-form">
            <input type="text" name="title" placeholder="What needs to be done?" required autofocus>
            <button type="submit">Add</button>
        </form>

        <ul class="task-list">
            <?php if (empty($tasks)): ?>
                <li class="empty">No tasks yet. Add one above.</li>
            <?php endif; ?>

            <?php foreach ($tasks as $task): ?>
                <li class="<?= $task['done'] ? 'done' : '' ?>">
                    <form action="toggle.php" method="POST" class="inline-form">
                        <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                        <button type="submit" class="toggle-btn">
                            <?= $task['done'] ? '✔' : '○' ?>
                        </button>
                    </form>

                    <span class="title"><?= htmlspecialchars($task['title']) ?></span>

                    <form action="delete.php" method="POST" class="inline-form">
                        <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                        <button type="submit" class="delete-btn">✕</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
