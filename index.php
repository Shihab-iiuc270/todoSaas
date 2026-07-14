<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>

<?php include "./partials/header.php"; ?>


<div class="container">

    <div class="row align-items-center min-vh-100">

        <div class="col-lg-6">

            <h1 class="display-3 fw-bold">

                Manage your tasks
                <span class="text-primary">
                    easily.
                </span>

            </h1>

            <p class="lead text-muted my-4">

                TaskFlow is a simple task management
                application to organize your daily work.

            </p>

            <a href="register.php"
               class="btn btn-primary btn-lg me-2">

                Get Started

            </a>

            <a href="login.php"
               class="btn btn-outline-dark btn-lg">

                Login

            </a>

        </div>


        <div class="col-lg-6 text-center">

            <div class="bg-white shadow p-5 rounded-4">

                <h2>✓ Learn PHP</h2>

                <hr>

                <h2>✓ Learn PDO</h2>

                <hr>

                <h2>○ Build SaaS</h2>

            </div>

        </div>

    </div>

</div>


</body>
</html>