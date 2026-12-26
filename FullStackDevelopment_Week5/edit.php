
<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

$stmt = $pdo->prepare("SELECT * FROM Resources WHERE ResourceID = ?");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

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

    $imageName = $resource['ResourceImage'];
    $newImage = null;

    if (!$courseID || $title === '') {
        $error = 'Please select a course and enter a resource title.';
    }

    // Check whether a new image was uploaded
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

                $newImage = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$mimeType];

                $uploadPath = __DIR__ . '/uploads/' . $newImage;

                if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $error = 'Unable to save the uploaded image.';
                    $newImage = null;
                } else {
                    $imageName = $newImage;
                }
            }
        }
    }

    if (!$error) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE Resources
                 SET CourseID = ?, ResourceTitle = ?, Description = ?,
                     ResourceURL = ?, ResourceType = ?, ResourceImage = ?
                 WHERE ResourceID = ?"
            );

            $stmt->execute([
                $courseID,
                $title,
                $description,
                $url,
                $type,
                $imageName,
                $id
            ]);

            // Delete the old image after successful update
            if (
                $newImage &&
                !empty($resource['ResourceImage'])
            ) {
                $oldImage = __DIR__ . '/uploads/' .
                    basename($resource['ResourceImage']);

                if (is_file($oldImage)) {
                    unlink($oldImage);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove the new image if database update fails
            if ($newImage) {
                $newImagePath = __DIR__ . '/uploads/' . $newImage;

                if (is_file($newImagePath)) {
                    unlink($newImagePath);
                }
            }

            error_log($e->getMessage());
            $error = 'Unable to update the resource. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource | EduSphere</title>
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

    <h2>Edit Learning Resource</h2>

    <?php if ($error): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST"
          action="edit.php?id=<?php echo $id; ?>"
          enctype="multipart/form-data">

        <label for="CourseID">Select Course:</label>

        <select name="CourseID" id="CourseID" required>

            <?php foreach ($courses as $course): ?>

                <option
                    value="<?php echo htmlspecialchars($course['CourseID']); ?>"
                    <?php echo $course['CourseID'] == $resource['CourseID'] ? 'selected' : ''; ?>>

                    <?php echo htmlspecialchars($course['CourseName']); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="ResourceTitle">Resource Title:</label>

        <input
            type="text"
            name="ResourceTitle"
            id="ResourceTitle"
            maxlength="150"
            value="<?php echo htmlspecialchars($resource['ResourceTitle']); ?>"
            required>

        <br><br>

        <label for="Description">Description:</label>

        <textarea name="Description" id="Description"><?php
            echo htmlspecialchars($resource['Description'] ?? '');
        ?></textarea>

        <br><br>

        <label for="ResourceURL">Resource URL:</label>

        <input
            type="url"
            name="ResourceURL"
            id="ResourceURL"
            maxlength="500"
            value="<?php echo htmlspecialchars($resource['ResourceURL'] ?? ''); ?>">

        <br><br>

        <label for="ResourceType">Resource Type:</label>

        <select name="ResourceType" id="ResourceType">

            <?php
            $types = ['Tutorial', 'Article', 'Video', 'Book', 'Other'];

            foreach ($types as $type):
            ?>

                <option
                    value="<?php echo htmlspecialchars($type); ?>"
                    <?php echo $resource['ResourceType'] === $type ? 'selected' : ''; ?>>

                    <?php echo htmlspecialchars($type); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <?php if (!empty($resource['ResourceImage'])): ?>

            <p>Current Image:</p>

            <img
                src="uploads/<?php echo htmlspecialchars(basename($resource['ResourceImage'])); ?>"
                alt="Current resource image"
                style="max-width: 200px;">

            <br><br>

        <?php endif; ?>

        <label for="ResourceImage">Upload New Image:</label>

        <input
            type="file"
            name="ResourceImage"
            id="ResourceImage"
            accept=".jpg,.jpeg,.png,.webp">

        <p>Allowed formats: JPG, PNG and WEBP. Maximum size: 2 MB.</p>

        <br>

        <button type="submit">Update Resource</button>

    </form>

    <p><a href="index.php">Cancel</a></p>

</main>

</body>
</html>
