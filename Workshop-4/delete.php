<?php

require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT resource_id, title, ResourceImage FROM resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM resources WHERE resource_id = :id');
        $del->execute(['id' => $id]);

        if ($del->rowCount() > 0 && !empty($record['ResourceImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ResourceImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $mysqlCode = (int) ($e->errorInfo[1] ?? 0);
        if ($mysqlCode === 1451) {
            $error = 'This record cannot be deleted because another table references it (foreign key constraint).';
        } elseif ($mysqlCode === 1142) {
            $error = 'Database permission denied for deleting records.';
        } else {
            $error = 'This record could not be deleted. (DB code: ' . $mysqlCode . ')';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource | StudyNest</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="index.php" aria-label="StudyNest home">
                <span class="brand-logo" aria-hidden="true">S</span>
                <span class="brand-text">
                    <span class="brand-name">StudyNest</span>
                    <span class="brand-tagline">Learn. Practice. Grow.</span>
                </span>
            </a>

            <nav aria-label="Main navigation">
                <ul class="nav-list">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#database-resources">My Resources</a></li>
                    <li><a href="add.php">Add Resource</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container section form-page">
        <header class="section-header">
            <p class="eyebrow">Resource management</p>
            <h1>Delete Resource</h1>
        </header>

        <section class="card crud-form">
            <?php if ($error): ?>
                <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete <strong><?= htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8') ?></strong>?</p>

            <form method="post">
                <div class="button-row">
                    <button class="btn btn-danger" type="submit">Yes, delete</button>
                    <a class="btn btn-secondary" href="index.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>
