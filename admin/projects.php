<?php include '../includes/header.php'; ?>

<?php
// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Get image path to delete file
    $stmt = $pdo->prepare("SELECT image_path FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();

    if ($project) {
        // Delete record
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$id]);

        // Delete image file if exists
        if (!empty($project['image_path']) && file_exists("../" . $project['image_path'])) {
            unlink("../" . $project['image_path']);
        }

        echo "<script>window.location.href='projects.php';</script>";
        exit;
    }
}
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Manage Projects</h2>
    <a href="project_form.php" class="btn btn-primary">Add New Project</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>";
            if (!empty($row['image_path'])) {
                echo "<img src='../" . htmlspecialchars($row['image_path']) . "' width='50' style='border-radius: 4px;'>";
            } else {
                echo "No Image";
            }
            echo "</td>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . htmlspecialchars(substr($row['description'], 0, 50)) . "...</td>";
            echo "<td>
                    <a href='project_form.php?id=" . $row['id'] . "' class='btn btn-success'>Edit</a>
                    <a href='projects.php?delete=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>