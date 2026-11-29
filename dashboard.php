<?php
ob_start();
session_start();

if ((!isset($_SESSION["admin"]))) {
  header("location:index.html");
  exit();
}

include './includes/config.php';

$stmt = $con->prepare(" SELECT * FROM comments ORDER BY id DESC ");
$stmt->execute();
$comments = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
  <meta charset="UTF-8" />

  <link rel="stylesheet" href="./assets/css/fontawesome.min.css" />
  <link rel="stylesheet" href="./assets/css/all.min.css" />

  <link rel="stylesheet" href="./assets/css/style.css" />

  <title>لوحة التحكم</title>
</head>

<body>
  <input type="checkbox" hidden name="menu" id="menu-toggler" />

  <header class="header" id="header">
    <nav class="nav">
      <div class="nav__data">
        <a href="#" class="nav__logo"> الـبـــاحــة </a>
      </div>

      <div class="nav__function">
        <label for="menu-toggler" class="nav__hamburger" id="nav-toggle">
          <svg viewBox="0 0 32 32">
            <path class="line line-top-bottom" d="M27 10 13 10C10.8 10 9 8.2 9 6 9 3.5 10.8 2 13 2 15.2 2 17 3.8 17 6L17 26C17 28.2 18.8 30 21 30 23.2 30 25 28.2 25 26 25 23.8 23.2 22 21 22L7 22"></path>
            <path class="line" d="M7 16 27 16"></path>
          </svg>
        </label>
      </div>

      <!--=============== NAV MENU ===============-->
      <div class="nav__menu" id="nav-menu">
        <ul class="nav__list">
          <li>
            <a href="index.html" class="nav__link"> الرئيسية </a>
          </li>
          <li class="dropdown">
            <a class="nav__link dropdown__toggle" data-bs-toggle="dropdown" data-bs-auto-close="false" data-bs-display="static" href="#" role="button" aria-expanded="true">
              المحطات السياحية
              <i class="fas fa-angle-down arrow"></i>
            </a>
            <ul class="dropdown__menu" data-bs-popper="static">
              <li>
                <a class="nav__link" href="forest.html"> الغابات والحدائق</a>
              </li>
              <li>
                <a class="nav__link" href="villages.html"> القرى الأثرية</a>
              </li>
              <li>
                <a class="nav__link" href="farmer.html"> المزارع</a>
              </li>
              <li>
                <a class="nav__link" href="hotels.html"> الفنادق</a>
              </li>
              <li>
                <a class="nav__link" href="cofee.html">المقاهي </a>
              </li>
              <li>
                <a class="nav__link" href="chalets.html">الشاليهات</a>
              </li>
              <li>
                <a class="nav__link" href="proFamilies.html">الأسر المنتجة
                </a>
              </li>
              <li>
                <a class="nav__link" href="popularMarkets.html">الأسواق الشعبية
                </a>
              </li>
              <li>
                <a class="nav__link" href="TouristTrails.html">
                  مسارات سياحية
                </a>
              </li>
            </ul>
          </li>
          <li>
            <a href="/includes/logout.php" class="nav__link"> تسجيل الخروج </a>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="hero-section" id="hero-section">
    <div class="hero-section-content" data-aos="fade-up">
      <h1 class="hero-section-title"> لوحة التحكم</h1>
    </div>
    <div class="background">
      <img src="./assets/images/bg.webp" class="background-image" alt="hero-section image" />
    </div>
  </main>
  <section class="container" id="location">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>اسم المستخدم</th>
          <th>التعليق</th>
          <th>المنصة السياحية</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($comments)) {
          $count = 1;
          foreach ($comments as $comment) { ?>
            <tr>
              <td><?php echo $count ?></td>
              <td><?php echo $comment["username"] ?></td>
              <td><?php echo $comment["comment"] ?></td>
              <td><?php echo $comment["section"] ?></td>
              <td>
                <span class="control d-flex gap-2">
                  <a href='?do=delete&comment_id=<?php echo $comment["id"] ?>' class='show-tittle round ' my_tittle="حذف التعليق"><i class='fa fa-trash danger'></i></a>
                </span>
              </td>
            </tr>

          <?php
            $count++;
          }
        } else { ?>
          <tr>
            <td colspan="4"> لا توجد تعليقات</td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>

  </section>



  <footer class="footer">
    <img src="./assets/images/pin.webp" class="footer-logo" alt="" />
    <div class="footer-text">
      <p>سافر حول السعودية في هذه العطلة</p>
      <p>Email - @travel360.com</p>
      <p>Phone - 53 360 3905, 50 163 9790</p>
    </div>
    <p class="copyright-line">جميع الحقوق محفوظة</p>
  </footer>

  <script src="/assets/js/main.js"></script>

</body>

</html>

<?php
if (isset($_GET['do']) == "delete") { // delete page
  // check if get request id is numeric & get the integer value of it
  $id = (isset($_GET["comment_id"]) && is_numeric($_GET["comment_id"])) ? intval($_GET['comment_id']) : 0;

  $statement = $con->prepare("SELECT id FROM comments WHERE id = ?");
  $statement->execute(array($id));
  $check =  $statement->rowCount();

  if ($check > 0) {
    $stmt = $con->prepare("DELETE FROM comments WHERE id  = :id");
    $stmt->bindParam("id", $id);
    $stmt->execute();
    $count = $stmt->rowCount();
    header("refresh:0;url=dashboard.php");
  }
}


ob_end_flush();
?>