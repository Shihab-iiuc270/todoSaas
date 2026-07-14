<?php

session_start();

require "config/db.php";

$error = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (
        empty($name) ||
        empty($email) ||
        empty($password)
    ) {

        $error = "All fields are required.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        if ($user) {

            $error = "Email already exists.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                $hashedPassword
            ]);

            header("Location: login.php");
            exit;

        }

    }

}

?>

<?php include "partials/header.php"; ?>


<div class="container">

    <div class="card auth-card shadow">

        <div class="card-body p-5">

            <h2 class="fw-bold text-center">
                Create Account
            </h2>

            <p class="text-muted text-center mb-4">
                Start managing your tasks
            </p>


            <?php if ($error) { ?>

                <div class="alert alert-danger">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter your name"
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter password"
                    >

                </div>


                <button
                    type="submit"
                    name="register"
                    class="btn btn-primary w-100"
                >

                    Create Account

                </button>

            </form>


            <p class="text-center mt-4">

                Already have an account?

                <a href="login.php">
                    Login
                </a>

            </p>

        </div>

    </div>

</div>


</body>
</html>