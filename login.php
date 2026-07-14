<?php

session_start();

require "config/db.php";
if (isset($_SESSION['user_id'])) {

    header("Location: dashboard.php");
    exit;

}

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (
        empty($email) ||
        empty($password)
    ) {

        $error = "All fields are required.";

    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);


        if (
            $user &&
            password_verify(
                $password,
                $user['password']
            )
        ) {

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");

            exit;

        } else {

            $error = "Invalid email or password.";

        }

    }

}

?>

<?php include "partials/header.php"; ?>


<div class="container">

    <div class="card auth-card shadow">

        <div class="card-body p-5">

            <h2 class="fw-bold text-center">
                Welcome Back
            </h2>

            <p class="text-muted text-center mb-4">
                Login to TaskFlow
            </p>


            <?php if ($error) { ?>

                <div class="alert alert-danger">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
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
                    >

                </div>


                <button
                    type="submit"
                    name="login"
                    class="btn btn-primary w-100"
                >

                    Login

                </button>

            </form>


            <p class="text-center mt-4">

                Don't have an account?

                <a href="register.php">
                    Register
                </a>

            </p>

        </div>

    </div>

</div>


</body>
</html>