<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand fw-bold">ToDoSaas</a>
        <div>
            <span class="text-white me-3">
                hello,
                <?php echo htmlspecialchars($_SESSION['user_name'])?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">LogOut</a>
        </div>
    </div>
</nav>