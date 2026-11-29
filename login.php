<?php
ob_start();
session_start();

if (isset($_SESSION['admin'])) {
    header('location: dashboard.php');
    exit(0);
}
include "./includes/config.php";
?>
<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8" />

    <link rel="stylesheet" href="/assets/css/fontawesome.min.css" />
    <link rel="stylesheet" href="/assets/css/all.min.css" />

    <link rel="stylesheet" href="/assets/css/style.css" />

    <style>
        .container {
            flex: 1 1 auto;
        }

        /*-------------------- END Login ------------------- */
    </style>
    <title>تسجيل الدخول</title>
</head>

<body>
    <!-- login area start -->
    <div class="login-area login-s2">
        <div class="container">
            <div class="login-box ptb--100">
                <form id="login" name="login" action="login.php" autocomplete="off" method="POST">
                    <div class="login-form-head">
                        <h4>لوحة تسجيل الدخول </h4>
                        <p> المنصة السياحية </p>
                    </div>

                    <div class="login-form-body">
                        <div class="form-gp">
                            <input type="text" id="username" name="username" placeholder="إسم المستخدم" autocomplete="off" required>
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <div class="text-danger"></div>
                        </div>
                        <div class="form-gp">
                            <input type="password" id="password" name="password" placeholder="كلمة المرور" autocomplete="off" required>
                            <i class="fa fa-lock" aria-hidden="true"></i>
                            <div class="text-danger"></div>
                        </div>
                        <div class="submit-btn-area">
                            <button id="form_submit" type="submit" name="signin">
                                تسجيل الدخول
                                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>


    <script src="/assets/js/includes/fontawesome.min.js"></script>
    <script src="/assets/js/includes/all.min.js"></script>
    <script src="/assets/js/main.js"></script>
</body>

</html>

<?php
/// check if user coming from HTTP request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashPass = sha1($password);


    // check if user exist in database
    $stmt = $con->prepare("SELECT * FROM users WHERE username = ? AND `password` = ?");
    $stmt->execute(array($username, $hashPass));
    $row = $stmt->fetch();
    $count = $stmt->rowCount();


    // if count > 0 this mean the database contain the record about this username
    if ($count > 0) {
        $_SESSION['admin'] = $row['id']; // register session ID
        header('location: dashboard.php');
    } else {
        header('location: login.php');
    }
}

ob_end_flush();
