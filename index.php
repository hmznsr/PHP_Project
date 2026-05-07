<?php
session_start();

// Set up the tasks list the first time
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
    $_SESSION['next_id'] = 1;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Add a new task
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        if ($title !== '') {
            $_SESSION['tasks'][] = [
                'id'        => $_SESSION['next_id']++,
                'title'     => htmlspecialchars($title),
                'completed' => false,
            ];
        }
    }

    // Mark as done / not done
    if ($action === 'toggle') {
        $id = (int)$_POST['id'];
        foreach ($_SESSION['tasks'] as &$task) {
            if ($task['id'] === $id) {
                $task['completed'] = !$task['completed'];
                break;
            }
        }
        unset($task);
    }

    // Delete one task
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $_SESSION['tasks'] = array_filter(
            $_SESSION['tasks'],
            fn($t) => $t['id'] !== $id
        );
    }

    // Redirect so refreshing the page doesn't re-submit the form
    header('Location: index.php');
    exit;
}

$tasks = array_values($_SESSION['tasks']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>My To-Do List</h1>

    <!-- Add Task -->
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="text" name="title" placeholder="Add a new task..." required>
        <button type="submit">Add</button>
    </form>

    <!-- Task List -->
    <?php if (empty($tasks)): ?>
        <p class="empty">No tasks yet. Add one above!</p>
    <?php else: ?>
        <ul>
            <?php foreach ($tasks as $task): ?>
            <li class="<?= $task['completed'] ? 'done' : '' ?>">

                <span class="title"><?= $task['title'] ?></span>

                <!-- Toggle done -->
                <form method="POST">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <button type="submit">
                        <?= $task['completed'] ? 'Undo' : 'Done' ?>
                    </button>
                </form>

                <!-- Delete -->
                <form method="POST">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <button type="submit" class="delete">Delete</button>
                </form>

            </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

</body>
</html>
