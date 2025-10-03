<?php
require("connect_db.php");

$course_code_edit = $_POST["course_code_edit"] ?? '';
$course_code = $_POST["course_code"] ?? '';
$course_name = $_POST["course_name"] ?? '';
$credit = $_POST["credit"] ?? '';

if ($course_code_edit && $course_code && $course_name && $credit) {
    // ใช้ชื่อตารางที่ถูกต้อง: course
    $sql = "UPDATE course 
            SET course_code='$course_code', course_name='$course_name', credit=$credit 
            WHERE course_code='$course_code_edit'";

    if (mysqli_query($conn, $sql)) {
        header("Location: course_list.php");
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

} else {
    echo "❌ ข้อมูลไม่ครบ กรุณากรอกฟอร์มให้ครบทุกช่อง";
}
?>
