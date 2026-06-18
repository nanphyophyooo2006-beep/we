<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php include('navbar.php'); ?>

    <?php if(isset($_POST['submit'])){
        $username = $_POST['username'];
        $passwoard = $_POST['password'];

        $stmt = $conn-> prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

    }

    ?>
    <div class="container mt-5">
        <form style="max-width: 500px;" class="mx-auto"method="post">
            <h2 class="text-center">Login</h2>
            <div class="mb-2">
                <label class="form-label">Username</label>
                <input class="form-control" type="text"name="username">
            </div>
            <div class="mb-2">
                <label class="form-label">Password</label>
                <input class="form-control" type="password"name="password">
            </div>
            <button class="btn btn-outline-success" type="submit"name="submit">Login</button>
            <p>Don't have account? <a href="register.php">Register</a></p>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>