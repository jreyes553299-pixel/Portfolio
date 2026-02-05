<?php
require_once 'config/db.php';

$message_sent = false;
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $message_sent = true;
        } catch (PDOException $e) {
            $error_msg = "Error sending message.";
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
</head>

<body>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <nav>
                <div class="logo">PORTFOLIO.</div>
                <ul class="nav-links">
                    <li><a href="#projects">Work</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="login.php" class="btn btn-sm">Admin</a></li>
                </ul>
            </nav>
            <div class="hero-content">
                <h1>Crafting <span style="color:var(--primary-color)">Digital</span> Experiences</h1>
                <p>A Full Stack Developer specializing in building exceptional dynamic web applications with PHP &
                    MySQL.</p>
                <a href="#projects" class="btn btn-primary">Make It Happen</a>
            </div>
        </div>
    </header>

    <!-- Projects Section -->
    <section id="projects" class="section">
        <div class="container">
            <h2 class="section-title">My Projects</h2>
            <div class="projects-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
                while ($row = $stmt->fetch()) {
                    ?>
                    <div class="project-card">
                        <?php if (!empty($row['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($row['image_path']); ?>"
                                alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <?php else: ?>
                            <div class="placeholder-img">No Image</div>
                        <?php endif; ?>
                        <div class="project-info">
                            <h3>
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h3>
                            <p>
                                <?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?>
                            </p>
                            <?php if (!empty($row['link'])): ?>
                                <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank" class="btn btn-sm">View
                                    Project</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section bg-light">
        <div class="container">
            <h2 class="section-title">Technical Skills</h2>
            <div class="skills-container">
                <?php
                // Group skills by category
                $skills_query = $pdo->query("SELECT * FROM skills ORDER BY category, proficiency DESC");
                $current_category = null;

                while ($skill = $skills_query->fetch()) {
                    if ($current_category != $skill['category']) {
                        if ($current_category !== null)
                            echo '</div>'; // Close previous category
                        $current_category = $skill['category'];
                        echo '<div class="skill-category"><h3>' . htmlspecialchars($current_category) . '</h3>';
                    }
                    ?>
                    <div class="skill-item">
                        <div class="skill-info" style="align-items: center;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <?php if (!empty($skill['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($skill['image_path']); ?>"
                                        alt="<?php echo htmlspecialchars($skill['name']); ?>"
                                        style="width: 24px; height: 24px; object-fit: contain;">
                                <?php endif; ?>
                                <span><?php echo htmlspecialchars($skill['name']); ?></span>
                            </div>
                            <span><?php echo $skill['proficiency']; ?>%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress" style="width: <?php echo $skill['proficiency']; ?>%;"></div>
                        </div>
                    </div>
                    <?php
                }
                if ($current_category !== null)
                    echo '</div>';
                ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>

            <?php if ($message_sent): ?>
                <div class="alert success">Message sent successfully!</div>
            <?php elseif ($error_msg): ?>
                <div class="alert error">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form action="#contact" method="post" class="contact-form">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <input type="text" name="subject" placeholder="Subject">
                </div>
                <div class="form-group">
                    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                </div>
                <button type="submit" name="contact_submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Portfolio System. Built with PHP & MySQL.</p>
        </div>
    </footer>

    <script>
        // Simple Intersection Observer for Skill Bars
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.width = entry.target.getAttribute('data-width') + '%';
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.progress').forEach(bar => {
            bar.setAttribute('data-width', bar.style.width.replace('%', ''));
            bar.style.width = '0'; // Reset to 0
            observer.observe(bar);
        });
    </script>

</body>

</html>