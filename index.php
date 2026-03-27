<?php
session_start();
require_once "db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

if ($search !== "") {
    $sql = "SELECT id, name, email, keyprogramming
            FROM cvs
            WHERE name LIKE ? OR keyprogramming LIKE ?
            ORDER BY name ASC";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT id, name, email, keyprogramming
            FROM cvs
            ORDER BY name ASC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>AstonCV - Home</title>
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
                        <a class="nav-link active" href="index.php">Home</a>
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
                <div class="col-12 col-md-8 col-lg-6">
                    <h1 class="infome text-center mb-4">Search CVs</h1>

                    <form method="GET" action="index.php" class="mb-4">
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                maxlength="100"
                                placeholder="Search by name or key programming language"
                                value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-outline-light">Search</button>
                        </div>
                    </form>

                    <?php if ($search !== ""): ?>
                        <div class="text-center mb-3">
                            <a href="index.php" class="btn btn-outline-light">Clear Search</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="section todo container">
            <h2 class="infome text-center mb-4">
                <?php echo $search !== "" ? "Search Results" : "All CVs"; ?>
            </h2>

            <div class="row justify-content-center">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="col-12 col-md-8 col-lg-6 mb-4">
                            <div class="project-card text-center border rounded p-4">
                                <h3 class="infome"><?php echo htmlspecialchars($row["name"]); ?></h3>
                                <p class="infome mb-2">
                                    Email: <?php echo htmlspecialchars($row["email"]); ?>
                                </p>
                                <p class="infome mb-3">
                                    Key Programming:
                                    <?php echo htmlspecialchars($row["keyprogramming"] ?? "Not provided"); ?>
                                </p>
                                <a href="view.php?id=<?php echo (int) $row["id"]; ?>" class="btn btn-outline-light">
                                    View CV
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="infome">No CVs found.</p>
                    </div>
                <?php endif; ?>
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