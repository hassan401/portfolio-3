<?php
session_start();
require_once "db.php";

$error = "";
$row = null;

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    $error = "Invalid CV ID.";
} else {
    $id = (int) $_GET["id"];

    $sql = "SELECT id, name, email, keyprogramming, profile, education, URLlinks FROM cvs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $error = "CV not found.";
    } else {
        $row = $result->fetch_assoc();
    }
}

function makeLinksClickable($text)
{
    $text = trim($text);

    if ($text === "") {
        return "Not provided";
    }

    $lines = preg_split("/\r\n|\r|\n/", $text);
    $output = [];

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === "") {
            continue;
        }

        if (filter_var($line, FILTER_VALIDATE_URL)) {
            $safeUrl = htmlspecialchars($line);
            $output[] = '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer">' . $safeUrl . '</a>';
        } else {
            $output[] = htmlspecialchars($line);
        }
    }

    return !empty($output) ? implode("<br>", $output) : "Not provided";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>View CV - AstonCV</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Poppins:wght@400;500;600&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <script defer src="script.js"></script>
</head>

<body>
    <header id="main-header">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>

                    <?php if (isset($_SESSION["user_id"])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="edit.php">Edit CV</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="section todo container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <div class="project-card p-4">

                        <?php if ($error !== ""): ?>
                            <div class="alert alert-danger text-center">
                                <?php echo htmlspecialchars($error); ?>
                            </div>

                            <div class="text-center mt-4">
                                <a href="index.php" class="btn btn-outline-light">Back to All CVs</a>
                            </div>
                        <?php else: ?>
                            <h1 class="infome text-center mb-4">
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </h1>

                            <p class="infome">
                                <strong>Email:</strong>
                                <?php echo htmlspecialchars($row["email"]); ?>
                            </p>

                            <p class="infome">
                                <strong>Key Programming Language:</strong>
                                <?php echo htmlspecialchars($row["keyprogramming"] ?: "Not provided"); ?>
                            </p>

                            <p class="infome">
                                <strong>Profile:</strong><br>
                                <?php echo nl2br(htmlspecialchars($row["profile"] ?: "Not provided")); ?>
                            </p>

                            <p class="infome">
                                <strong>Education:</strong><br>
                                <?php echo nl2br(htmlspecialchars($row["education"] ?: "Not provided")); ?>
                            </p>

                            <p class="infome">
                                <strong>Links:</strong><br>
                                <?php echo makeLinksClickable($row["URLlinks"] ?? ""); ?>
                            </p>

                            <div class="text-center mt-4">
                                <a href="index.php" class="btn btn-outline-light">Back to All CVs</a>

                                <?php if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $row["id"]): ?>
                                    <a href="edit.php" class="btn btn-outline-light ms-2">Edit My CV</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <blockquote>
            <p class="infome text-center">
                AstonCV Portfolio Project
            </p>
        </blockquote>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>