<?php include '../includes/header.php'; ?>

<?php
// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='skills.php';</script>";
    exit;
}
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Manage Skills</h2>
    <a href="skill_form.php" class="btn btn-primary">Add New Skill</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Proficiency (%)</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM skills ORDER BY category, proficiency DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>";
            if (!empty($row['image_path'])) {
                echo "<img src='../" . htmlspecialchars($row['image_path']) . "' width='40' style='border-radius: 4px;'>";
            } else {
                echo "-";
            }
            echo "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>" . $row['proficiency'] . "%</td>";
            echo "<td>
                    <a href='skill_form.php?id=" . $row['id'] . "' class='btn btn-success'>Edit</a>
                    <a href='skills.php?delete=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>