<?php include '../includes/header.php'; ?>

<?php
$name = $category = $image_path = "";
$proficiency = 0;
$skill_id = "";
$error = "";

if (isset($_GET['id'])) {
    $skill_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$skill_id]);
    $skill = $stmt->fetch();
    if ($skill) {
        $name = $skill['name'];
        $proficiency = $skill['proficiency'];
        $category = $skill['category'];
        $image_path = $skill['image_path'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $proficiency = (int) $_POST['proficiency'];

    // File Upload Logic
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../public/uploads/";
        $filename = time() . "_skill_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = "public/uploads/" . $filename;
            }
        } else {
            $error = "File is not an image.";
        }
    }

    if (empty($name) || empty($category)) {
        $error = "Name and Category are required.";
    } elseif (empty($error)) {
        if (!empty($skill_id)) {
            // Update
            $sql = "UPDATE skills SET name=?, proficiency=?, category=?";
            $params = [$name, $proficiency, $category];
            if (!empty($image_path)) {
                $sql .= ", image_path=?";
                $params[] = $image_path;
            }
            $sql .= " WHERE id=?";
            $params[] = $skill_id;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO skills (name, proficiency, category, image_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $proficiency, $category, $image_path]);
        }
        echo "<script>window.location.href='skills.php';</script>";
        exit;
    }
}
?>

<div class="form-container">
    <h2>
        <?php echo empty($skill_id) ? 'Add New Skill' : 'Edit Skill'; ?>
    </h2>

    <?php if ($error)
        echo "<p style='color:red'>$error</p>"; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Skill Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="form-group">
            <label>Category (e.g., Frontend, Backend, Database)</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($category); ?>" required>
        </div>
        <div class="form-group">
            <label>Proficiency (0-100)</label>
            <input type="number" name="proficiency" min="0" max="100" value="<?php echo $proficiency; ?>" required>
        </div>
        <div class="form-group">
            <label>Skill Icon/Image</label>
            <?php if (!empty($image_path)): ?>
                <div style="margin-bottom:10px;"><img src="../<?php echo $image_path; ?>" width="50"></div>
            <?php endif; ?>
            <input type="file" name="image">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Save Skill</button>
            <a href="skills.php" class="btn btn-danger">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>