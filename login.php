<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Username & password diset manual (hash password sebaiknya di database)
    if ($username === 'admin' && $password === '12345') {
        $_SESSION['loggedin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Link-Bio</title>
    <link rel="icon" href="https://doku.promo/bl-themes/puleka/img/favicon.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <div class="comtainer py-5">
        <div class="row justify-content-center">
            <div class="col-md-3">
                <div class="card border-0 shadow rounded-4 p-3">
                <div class="card-header bg-transparent"><h3 class="fw-bold">Sign In Link-Bio</h3></div>
                <div class="card-body">
                <form method="post">
                    <input type="text" class="form-control" name="username" placeholder="Username"><br>
                    <input type="password" class="form-control" name="password" placeholder="Password"><br>
                    <button type="submit" class="btn btn-primary mb-3">Login</button>
                </form>
                <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
                </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>