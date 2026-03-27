<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$userId = (int) $_SESSION["user_id"];
$error = "";
$success = "";

// Load current user data
$sql = "SELECT id, name, email, keyprogramming, profile, education, URLlinks FROM cvs WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

$name = $user["name"];
$email = $user["email"];
$keyprogramming = $user["keyprogramming"];
$profile = $user["profile"];
$education = $user["education"];
$URLlinks = $user["URLlinks"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid form submission.";
    } else {
        $name = trim($_POST["name"] ?? "");
        $email = strtolower(trim($_POST["email"] ?? ""));
        $keyprogramming = trim($_POST["keyprogramming"] ?? "");
        $profile = trim($_POST["profile"] ?? "");
        $education = trim($_POST["education"] ?? "");
        $URLlinks = trim($_POST["URLlinks"] ?? "");

        if ($name === "" || $email === "" || $keyprogramming === "" || $profile === "" || $education === "") {
            $error = "Please fill in all required fields.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($name) > 100) {
            $error = "Name must be 100 characters or fewer.";
        } elseif (strlen($email) > 100) {
            $error = "Email must be 100 characters or fewer.";
        } elseif (strlen($keyprogramming) > 255) {
            $error = "Key programming language must be 255 characters or fewer.";
        } elseif (strlen($profile) > 500) {
            $error = "Profile must be 500 characters or fewer.";
        } elseif (strlen($education) > 500) {
            $error = "Education must be 500 characters or fewer.";
        } elseif (strlen($URLlinks) > 500) {
            $error = "Links must be 500 characters or fewer.";
        } else {
            // Check if the new email is already used by another account
            $checkSql = "SELECT id FROM cvs WHERE email = ? AND id != ?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("si", $email, $userId);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {
                $error = "That email is already being used by another account.";
            } else {
                $updateSql = "UPDATE cvs
                              SET name = ?, email = ?, keyprogramming = ?, profile = ?, education = ?, URLlinks = ?
                              WHERE id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param(
                    "ssssssi",
                    $name,
                    $email,
                    $keyprogramming,
                    $profile,
                    $education,
                    $URLlinks,
                    $userId
                );

                if ($updateStmt->execute()) {
                    $_SESSION["user_name"] = $name;
                    $_SESSION["user_email"] = $email;
                    $success = "Your CV has been updated successfully.";
                } else {
                    $error = "Update failed. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit CV - AstonCV</title>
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
                    <li class="nav-item">
                        <a class="nav-link active" href="edit.php">Edit CV</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="home todo container-fluid">
            <div class="row align-items-center justify-content-center text-center">
                <div class="col-12">
                    <p class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></p>
                </div>
            </div>
        </section>

        <section class="section todo container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="project-card p-4">
                        <h1 class="infome text-center mb-4">Update Your CV</h1>

                        <?php if ($success !== ""): ?>
                            <div class="alert alert-success text-center">
                                <?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($error !== ""): ?>
                            <div class="alert alert-danger text-center">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="edit.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label infome">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    maxlength="100"
                                    value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label infome">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    maxlength="100"
                                    value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="keyprogramming" class="form-label infome">Key Programming Language</label>
                                <input type="text" class="form-control" id="keyprogramming" name="keyprogramming"
                                    maxlength="255"
                                    value="<?php echo htmlspecialchars($keyprogramming); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="profile" class="form-label infome">Profile</label>
                                <textarea class="form-control" id="profile" name="profile" rows="4" maxlength="500" required><?php echo htmlspecialchars($profile); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="education" class="form-label infome">Education</label>
                                <textarea class="form-control" id="education" name="education" rows="4" maxlength="500" required><?php echo htmlspecialchars($education); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="URLlinks" class="form-label infome">Links</label>
                                <textarea class="form-control" id="URLlinks" name="URLlinks" rows="3" maxlength="500"><?php echo htmlspecialchars($URLlinks); ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-outline-light w-100">Save Changes</button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="view.php?id=<?php echo $userId; ?>" class="btn btn-outline-light">
                                View My CV
                            </a>
                        </div>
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