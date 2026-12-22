<?php

require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT resource_id, title, resource_url, category_id, ResourceImage
     FROM resources
     WHERE resource_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}

$title = $record['title'];
$resourceUrl = $record['resource_url'];
$categoryId = (string) $record['category_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');
    $categoryId = trim($_POST['category_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Title is required and must fit the title column (maximum 255 characters).';
    }

    if (
        $resourceUrl === '' ||
        !filter_var($resourceUrl, FILTER_VALIDATE_URL) ||
        !in_array(strtolower((string) parse_url($resourceUrl, PHP_URL_SCHEME)), ['http', 'https'], true)
    ) {
        $errors[] = 'Enter a valid resource URL beginning with http:// or https://.';
    }

    if (filter_var($categoryId, FILTER_VALIDATE_INT) === false || (int) $categoryId < 1) {
        $errors[] = 'Category ID must be a positive whole number.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE resources
                 SET title = :title,
                     resource_url = :resource_url,
                     category_id = :category_id,
                     ResourceImage = COALESCE(:image, ResourceImage)
                 WHERE resource_id = :id'
            );

            $stmt->execute([
                'title' => $title,
                'resource_url' => $resourceUrl,
                'category_id' => (int) $categoryId,
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['ResourceImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['ResourceImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $mysqlCode = (int) ($e->errorInfo[1] ?? 0);
            if ($mysqlCode === 1452) {
                $errors[] = 'That Category ID does not exist. Please use an existing Category ID.';
            } elseif ($mysqlCode === 1364) {
                $errors[] = 'A required database column is missing a value (error 1364).';
            } elseif ($mysqlCode === 1406) {
                $errors[] = 'One of the entered values is too long for the database column.';
            } elseif ($mysqlCode === 1062) {
                $errors[] = 'A resource with that unique value already exists.';
            } elseif ($mysqlCode === 1142) {
                $errors[] = 'Database permission denied for updating records.';
            } else {
                $errors[] = 'The record could not be saved. Please try again. (DB code: ' . $mysqlCode . ')';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource | StudyNest</title>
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
            <h1>Edit Resource</h1>
            <p>Update the selected learning resource.</p>
        </header>

        <?php if ($errors): ?>
            <ul class="errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="card crud-form" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="255"
                    required
                    value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="resource_url">Resource URL</label>
                <input
                    type="url"
                    id="resource_url"
                    name="resource_url"
                    required
                    value="<?= htmlspecialchars($resourceUrl, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="category_id">Category ID</label>
                <input
                    type="number"
                    id="category_id"
                    name="category_id"
                    min="1"
                    step="1"
                    required
                    value="<?= htmlspecialchars($categoryId, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <?php if (!empty($record['ResourceImage'])): ?>
                <div class="form-group">
                    <span class="field-label">Current image</span>
                    <img
                        class="current-image"
                        src="uploads/<?= rawurlencode($record['ResourceImage']) ?>"
                        alt="<?= htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input
                    type="file"
                    id="file"
                    name="file"
                    accept="image/jpeg,image/png,image/webp"
                >
                <small class="helper-text">Leave empty to keep the current image.</small>
            </div>

            <div class="button-row">
                <button class="btn btn-primary" type="submit">Save changes</button>
                <a class="btn btn-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </main>
</body>

</html>
