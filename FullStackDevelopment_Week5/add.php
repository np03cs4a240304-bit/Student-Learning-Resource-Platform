
<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$courses = $pdo->query(
    "SELECT CourseID, CourseName FROM Courses ORDER BY CourseName"
)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseID = filter_input(INPUT_POST, 'CourseID', FILTER_VALIDATE_INT);
    $title = trim($_POST['ResourceTitle'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $url = trim($_POST['ResourceURL'] ?? '');
    $type = trim($_POST['ResourceType'] ?? '');

    $imageName = null;

    if (!$courseID || $title === '') {
        $error = 'Please select a course and enter a resource title.';
    }

    // Validate uploaded image
    if (
        !$error &&
        isset($_FILES['ResourceImage']) &&
        $_FILES['ResourceImage']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES['ResourceImage'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload failed.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Image must be smaller than 2 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mimeType])) {
                $error = 'Only JPG, PNG and WEBP images are allowed.';
            } else {
                $imageName = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$mimeType];

                $uploadPath = __DIR__ . '/uploads/' . $imageName;

                if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $error = 'Unable to save the uploaded image.';
                }
            }
        }
    }

    if (!$error) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO Resources
                (CourseID, ResourceTitle, Description, ResourceURL,
                 ResourceType, ResourceImage)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $courseID,
                $title,
                $description,
                $url,
                $type,
                $imageName
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imageName && file_exists(__DIR__ . '/uploads/' . $imageName)) {
                unlink(__DIR__ . '/uploads/' . $imageName);
            }

            error_log($e->getMessage());
            $error = 'Unable to save the resource. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource | EduSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>EduSphere</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<main>
    <h2>Add a Learning Resource</h2>

    <?php if ($error): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="add.php" enctype="multipart/form-data">

        <label for="CourseID">Select Course:</label>
        <select name="CourseID" id="CourseID" required>
            <option value="">Choose a course</option>

            <?php foreach ($courses as $course): ?>
                <option value="<?php echo htmlspecialchars($course['CourseID']); ?>">
                    <?php echo htmlspecialchars($course['CourseName']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label for="ResourceTitle">Resource Title:</label>
        <input type="text" name="ResourceTitle" id="ResourceTitle"
               maxlength="150" required>

        <br><br>

        <label for="Description">Description:</label>
        <textarea name="Description" id="Description"></textarea>

        <br><br>

        <label for="ResourceURL">Resource URL:</label>
        <input type="url" name="ResourceURL" id="ResourceURL"
               maxlength="500">

        <br><br>

        <label for="ResourceType">Resource Type:</label>
        <select name="ResourceType" id="ResourceType">
            <option value="Tutorial">Tutorial</option>
            <option value="Article">Article</option>
            <option value="Video">Video</option>
            <option value="Book">Book</option>
            <option value="Other">Other</option>
        </select>

        <br><br>

        <label for="ResourceImage">Upload Resource Image:</label>
        <input type="file" name="ResourceImage" id="ResourceImage"
               accept=".jpg,.jpeg,.png,.webp">

        <p>Allowed formats: JPG, PNG and WEBP. Maximum size: 2 MB.</p>

        <br>

        <button type="submit">Add Resource</button>

    </form>

    <p><a href="index.php">Back to Home</a></p>
</main>

</body>
</html>
