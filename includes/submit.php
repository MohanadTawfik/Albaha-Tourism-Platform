<?php
include "config.php";

if (isset($_POST["username"]) && isset($_POST["comment"]) && isset($_POST["section"])) {
    $username = $_POST["username"];
    $comment = $_POST["comment"];
    $section = $_POST["section"];

    $stmt = $con->prepare("INSERT INTO comments(username,comment,section) VALUES(:username,:comment,:section)");
    $stmt->execute(array("username" => $username, "comment" => $comment, "section" => $section));



    $stmt = $con->prepare(" SELECT * FROM comments WHERE section=? ORDER BY id DESC ");
    $stmt->execute(array($section));
    $comments = $stmt->fetchAll();

    if (!empty($comments)) {
        foreach ($comments as $comment) { ?>
            <div class="comment-box">
                <div class="profile-photo">
                    <i class="fa fa-user" aria-hidden="true"></i>
                </div>
                <div class="member-c">
                    <h6 class="member"><?php echo $comment["username"] ?></h5>
                        <p><?php echo $comment["comment"] ?></p>
                </div>
            </div>
        <?php }
    } else { ?>
        <div class="comment-box">
            <div class="profile-photo">
                <i class="fa fa-info-circle" aria-hidden="true"></i>
            </div>
            <div class="member-c">
                <p>لا يوجد تعليقات</p>
            </div>
        </div>
<?php
    }
}
