<html>
<head>
<title>How to Create PHP Crud using OOPS and MySQLi</title>
<link href="web/css/style.css" type="text/css" rel="stylesheet" />
</head>
<body>
   <?php
$current_page = basename($_SERVER['PHP_SELF']); // اسم الصفحة الحالي
$action = isset($_GET['action']) ? $_GET['action'] : ''; // قيمة action لو موجودة

if ($current_page == "studemt2.php" || ($current_page == "index.php" && $action == "attendance")) {
?>
    <div>
        <ul class="menu-list">
            <li><a href="studemt2.php">Student</a></li>
            <li><a href="index.php?action=attendance">Attendance</a></li>
        </ul>
    </div>
<?php
}
?>

