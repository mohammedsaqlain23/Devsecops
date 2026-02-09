<?php
// Session is already started in config.php
require_once('config.php');

// Get POST values safely
$login    = $_POST['f_username'] ?? '';
$password = $_POST['f_password'] ?? '';
$fcm      = $_POST['fcm'] ?? '';

// ================= SUPER ADMIN LOGIN =================
if ($login === "mdmaaz2127@gmail.com") {

    $qry1 = mysqli_query(
        $con,
        "SELECT * FROM admin_users_mmp 
         WHERE au_email='$login' 
         AND au_password='$password' 
         AND au_status='1'"
    );

    if (mysqli_num_rows($qry1) === 1) {

        if (!headers_sent()) {
            session_regenerate_id(true);
        }

        $member1 = mysqli_fetch_assoc($qry1);

        $_SESSION['SESS_MEMBER_ID'] = $member1['au_id'];
        $_SESSION['SESS_NAME']      = $member1['au_name'];
        $_SESSION['SESS_EMAIL']     = $member1['au_email'];
        $_SESSION['SESS_WHO']       = "SUPER_ADMIN";

        header("Location: dashboard.php?first_time=1");
        exit();
    } else {
        header("Location: index.php?status=0");
        exit();
    }
}

// ================= EMPLOYEE LOGIN =================
else {

    $qry1 = mysqli_query(
        $con,
        "SELECT * FROM employees_mmp 
         WHERE emp_email='$login' 
         AND emp_password='$password' 
         AND emp_status='1'"
    );

    if (mysqli_num_rows($qry1) === 1) {

        if (!headers_sent()) {
            session_regenerate_id(true);
        }

        $member1 = mysqli_fetch_assoc($qry1);

        $_SESSION['SESS_MEMBER_ID'] = $member1['emp_id'];
        $_SESSION['SESS_NAME']      = $member1['emp_name'];
        $_SESSION['SESS_EMAIL']     = $member1['emp_email'];
        $_SESSION['SESS_WHO']       = "EMP";

        header("Location: dashboard.php?first_time=1");
        exit();
    } else {
        ?>
        <script>
            alert('Oops..! Account is In-Active Contact Admin..');
            window.location.href = 'index.php';
        </script>
        <?php
        exit();
    }
}
?>

