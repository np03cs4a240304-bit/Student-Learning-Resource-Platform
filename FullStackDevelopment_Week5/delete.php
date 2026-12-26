
<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

// Find the resource and its image
$stmt = $pdo->prepare(
    "SELECT ResourceImage FROM Resources WHERE ResourceID = ?"
);

$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

try {

    // Delete resource from database
    $stmt = $pdo->prepare(
        "DELETE FROM Resources WHERE ResourceID = ?"
    );

    $stmt->execute([$id]);

    // Delete associated image from uploads folder
    if (!empty($resource['ResourceImage'])) {

        $imagePath = __DIR__ . '/uploads/' .
            basename($resource['ResourceImage']);

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit('Unable to delete the resource. Please try again.');

}
