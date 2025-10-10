<?php
require("connect_db.php");
$course_code = isset($_GET["course_code"]) ? $_GET["course_code"] : null;
$selected_student_code = isset($_POST["student_code"]) ? $_POST["student_code"] : null;
// ตรวจสอบว่ามีค่า course_code มั้ย
if (!$course_code) {
    die("กรุณาระบุค่า course_code ใน URL เช่น ?course_code=01204113");
}
if (!$course_code) {
    die("กรุณาระบุค่า course_code ใน URL เช่น ?course_code=01204271");
}

// ดึงรายชื่อนักศึกษาทั้งหมด
$sql = "SELECT student_code, student_name FROM student";
$result = mysqli_query($conn, $sql);

echo "<center>";
echo "<form action='save_add_exam_result.php' method='post'>";
echo "<table border=1 width=40%>";
echo "<tr><td>Course Code:</td><td><input type='text' name='course_code' readonly value='$course_code' /></td></tr>";

// Dropdown for Student Code
echo "<tr><td>Student Code:</td><td>";
echo "<select name='student_code'>";
while($row = mysqli_fetch_assoc($result)) {
    $student_code = $row['student_code'];
    $student_name = $row['student_name'];
    $selected_attr = ($student_code == $selected_student_code) ? " selected" : "";
    
    echo "<option value='$student_code'$selected_attr>$student_code - $student_name</option>";
}
echo "</select>";
echo "</td></tr>";

echo "<tr><td>Point:</td><td><input type='text' name='point' /></td></tr>";
echo "<tr><td colspan=2><center><input type='submit' value='Submit' /></center></td></tr>";
echo "</table>";
echo "</form>";
echo "</center>";
?>
