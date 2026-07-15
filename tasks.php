<?php
// api/tasks.php — REST API for Task CRUD
// Endpoints:
//   GET    /api/tasks.php           -> list all tasks
//   GET    /api/tasks.php?id=1      -> get single task
//   POST   /api/tasks.php           -> create task { title, description }
//   PUT    /api/tasks.php?id=1      -> update task { title, description, completed }
//   DELETE /api/tasks.php?id=1      -> delete task

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {

    case 'GET':
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
            $stmt->execute([$id]);
            $task = $stmt->fetch();
            if (!$task) {
                http_response_code(404);
                echo json_encode(['error' => 'Task not found']);
                exit;
            }
            echo json_encode($task);
        } else {
            $stmt = $pdo->query('SELECT * FROM tasks ORDER BY created_at DESC');
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['title'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Title is required']);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO tasks (title, description, completed) VALUES (?, ?, ?)');
        $stmt->execute([
            $data['title'],
            $data['description'] ?? null,
            !empty($data['completed']) ? 1 : 0,
        ]);

        $newId = $pdo->lastInsertId();
        $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$newId]);

        http_response_code(201);
        echo json_encode($stmt->fetch());
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Task id is required']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        $existing = $stmt->fetch();

        if (!$existing) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            exit;
        }

        $title = $data['title'] ?? $existing['title'];
        $description = array_key_exists('description', $data) ? $data['description'] : $existing['description'];
        $completed = array_key_exists('completed', $data) ? (int)!!$data['completed'] : $existing['completed'];

        $stmt = $pdo->prepare('UPDATE tasks SET title = ?, description = ?, completed = ? WHERE id = ?');
        $stmt->execute([$title, $description, $completed, $id]);

        $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Task id is required']);
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ?');
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            exit;
        }

        echo json_encode(['message' => 'Task deleted successfully']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
