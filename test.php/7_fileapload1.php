<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Directory where files will be uploaded
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // create folder if not exists
    }

    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;

    // Check file size (limit: 50 KB)
    if ($_FILES["image"]["size"] > 50 * 1024) {
        echo "Error: File is too large. Must be less than 50 KB.<br>";
        $uploadOk = 0;
    }

    // Allow only JPG and PNG
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    if ($fileType != "jpg" && $fileType != "jpeg" && $fileType != "png") {
        echo "Error: Only JPG, JPEG, and PNG files are allowed.<br>";
        $uploadOk = 0;
    }

    // Check if image is real
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        echo "Error: Uploaded file is not a valid image.<br>";
        $uploadOk = 0;
    }

    // Upload if everything is fine
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            echo "Success: The file " . htmlspecialchars(basename($_FILES["image"]["name"])) . " has been uploaded.";
        } else {
            echo "Error: Sorry, there was a problem uploading your file.";
        }
    }
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Upload Image</title>
</head>
<body>
    <h2>Upload JPG/PNG Image (Max 50 KB)</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="image" required>
        <input type="submit" value="Upload Image">
    </form>
</body>
</html>
