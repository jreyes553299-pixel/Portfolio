<?php include '../includes/header.php'; ?>

<?php
// Get counts
$project_count = $pdo->query("SELECT count(*) FROM projects")->fetchColumn();
$skill_count = $pdo->query("SELECT count(*) FROM skills")->fetchColumn();
$message_count = $pdo->query("SELECT count(*) FROM messages")->fetchColumn();
?>

<h2>Dashboard Overview</h2>

<div style="display: flex; gap: 20px;">
    <div style="flex: 1; padding: 20px; background: #e3f2fd; border-radius: 5px; text-align: center;">
        <h3>Projects</h3>
        <p style="font-size: 2em; font-weight: bold;">
            <?php echo $project_count; ?>
        </p>
        <a href="projects.php" class="btn btn-primary">Manage</a>
    </div>
    <div style="flex: 1; padding: 20px; background: #e8f5e9; border-radius: 5px; text-align: center;">
        <h3>Skills</h3>
        <p style="font-size: 2em; font-weight: bold;">
            <?php echo $skill_count; ?>
        </p>
        <a href="skills.php" class="btn btn-success">Manage</a>
    </div>
    <div style="flex: 1; padding: 20px; background: #fff3e0; border-radius: 5px; text-align: center;">
        <h3>Messages</h3>
        <p style="font-size: 2em; font-weight: bold;">
            <?php echo $message_count; ?>
        </p>
        <a href="messages.php" class="btn btn-primary" style="background: #ff9800;">View</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>