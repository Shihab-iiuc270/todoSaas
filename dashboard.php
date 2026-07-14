<?php

session_start();

include("./config/db.php");
if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$stmt = $conn->prepare(
    "select * FROM tasks where user_id = ? ORDER BY id DESC"
);

$stmt->execute([$userId]);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalTasks = count($tasks);
$completedTasks = 0;

$pendingTasks = 0;

foreach ($tasks as $task) {

    if ($task['status'] === 'completed') {
        $completedTasks++;
    } else {

        $pendingTasks++;
    }
}

?>

<?php include("./partials/header.php"); ?>
<?php include("./partials/navbar.php"); ?>


<div class="container py-5">


    <div class="mb-5">

        <h1 class="fw-bold">
            My Dashboard
        </h1>

        <p class="text-muted">
            Manage your daily tasks
        </p>

    </div>


    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body p-4">

                    <p class="text-muted">
                        Total Tasks
                    </p>

                    <h2 class="fw-bold">

                        <?php echo $totalTasks; ?>

                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body p-4">
                    <p class="text-muted">
                        Completed
                    </p>
                    <h2 class="fw-bold text-success">
                        <?php echo $completedTasks; ?>
                    </h2>
                </div>
            </div>
        </div>


        <div class="col-md-4">

            <div class="card stat-card shadow-sm">

                <div class="card-body p-4">

                    <p class="text-muted">
                        Pending
                    </p>

                    <h2 class="fw-bold text-warning">

                        <?php echo $pendingTasks; ?>

                    </h2>

                </div>

            </div>

        </div>


    </div>


    <div class="card shadow-sm border-0 mb-5">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">
                Add New Task
            </h4>


            <form
                action="add_task.php"
                method="POST"
                class="d-flex gap-2">

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="What do you need to do?">


                <button
                    type="submit"
                    name="add_task"
                    class="btn btn-primary px-4">

                    Add Task

                </button>

            </form>

        </div>

    </div>


    <h3 class="fw-bold mb-4">
        My Tasks
    </h3>


    <?php if (empty($tasks)) { ?>


        <div class="text-center bg-white p-5 rounded-4">

            <h4>No tasks yet</h4>

            <p class="text-muted">

                Add your first task above.

            </p>

        </div>


    <?php } ?>


    <div class="row g-3">


        <?php foreach ($tasks as $task) { ?>


            <div class="col-12">


                <div class="card task-card shadow-sm">


                    <div
                        class="card-body d-flex
                               justify-content-between
                               align-items-center">


                        <div>


                            <h5
                                class="
                                <?php

                                if (
                                    $task['status']
                                    === 'completed'
                                ) {

                                    echo 'text-decoration-line-through text-muted';
                                }

                                ?>
                                ">

                                <?php

                                echo htmlspecialchars(
                                    $task['title']
                                );

                                ?>

                            </h5>


                            <?php if (
                                $task['status']
                                === 'completed'
                            ) { ?>


                                <span class="badge bg-success">

                                    Completed

                                </span>


                            <?php } else { ?>


                                <span class="badge bg-warning text-dark">

                                    Pending

                                </span>


                            <?php } ?>


                        </div>


                        <div class="d-flex gap-2">


                            <a
                                href="update_task.php?id=<?php echo $task['id']; ?>"
                                class="btn btn-success btn-sm">

                                <?php

                                if (
                                    $task['status']
                                    === 'completed'
                                ) {

                                    echo "Pending";
                                } else {

                                    echo "Complete";
                                }

                                ?>

                            </a>


                            <a
                                href="delete_task.php?id=<?php echo $task['id']; ?>"
                                class="btn btn-danger btn-sm">

                                Delete

                            </a>


                        </div>


                    </div>


                </div>


            </div>


        <?php } ?>


    </div>


</div>


</body>

</html>