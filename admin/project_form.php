<?php include '../includes/header.php'; ?>

<?php
$title = $description = $link = $image_path = "";
$project_id = "";
$error = "";

// Check if editing
if (isset($_GET['id'])) {
    $project_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();

    if ($project) {
        $title = $project['title'];
        $description = $project['description'];
        $link = $project['link'];
        $image_path = $project['image_path'];
    }
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $link = trim($_POST['link']);

    // File Upload Logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../public/uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $new_image_path = "public/uploads/" . $filename;
                // If updating and had old image, maybe delete old? For now, we keep logic simple.
                // Ideally we delete the old image if we are replacing it.
                if (!empty($project_id) && !empty($image_path) && file_exists("../" . $image_path)) {
                    // unlink("../" . $image_path); // Optional: delete old image
                }
                $image_path = $new_image_path;
            }
        } else {
            $error = "File is not an image.";
        }
    }

    if (empty($error)) {
        if (!empty($project_id)) {
            // Update
            $sql = "UPDATE projects SET title=?, description=?, link=?";
            $params = [$title, $description, $link];
            if (!empty($image_path)) { // Only update image path if a new one was uploaded or preserved
                $sql .= ", image_path=?";
                $params[] = $image_path;
            }
            $sql .= " WHERE id=?";
            $params[] = $project_id;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, link, image_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $link, $image_path]);
        }

        echo "<script>window.location.href='projects.php';</script>";
        exit;
    }
}
?>

<div class="form-container">
    <h2>
        <?php echo empty($project_id) ? 'Add New Project' : 'Edit Project'; ?>
    </h2>

    <?php if ($error)
        echo "<p style='color:red'>$error</p>"; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($description); ?></textarea>
        </div>
        <div class="form-group">
            <label>Project Link (URL)</label>
            <input type="text" name="link" value="<?php echo htmlspecialchars($link); ?>">
        </div>
        <div class="form-group">
            <label>Project Image</label>
            <?php if (!empty($image_path)): ?>
                <div style="margin-bottom:10px;"><img src="../<?php echo $image_path; ?>" width="100"></div>
            <?php endif; ?>
            <input type="file" name="image">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Save Project</button>
            <a href="projects.php" class="btn btn-danger">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>