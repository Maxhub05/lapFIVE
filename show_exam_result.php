<?php
require("connect_db.php");

// ตรวจสอบว่ามีการส่งค่า course_code มาหรือไม่
$course_code = isset($_GET["course_code"]) ? $_GET["course_code"] : null;

if ($course_code) {
    // ดึงข้อมูลรายวิชา
    $sql = "SELECT * FROM course WHERE course_code='$course_code'";
    $result = mysqli_query($conn, $sql);
    $course = mysqli_fetch_assoc($result);

    if ($course) {
        // ดึงข้อมูลผลสอบ
        $sql = "SELECT E.*, S.student_name
                FROM exam_result AS E
                INNER JOIN student AS S ON E.student_code=S.student_code
                WHERE E.course_code='$course_code'";
        $result = mysqli_query($conn, $sql);

        echo "<center>";
        echo "<h1>Exam Result : " . $course["course_name"] . "</h1>";
        echo "<table border=1 width=60%>";
        echo "<tr><th>Student Code</th><th>Student Name</th><th>Point</th><th>Operation</th></tr>";

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . $row["student_code"] . "</td>
                        <td>" . $row["student_name"] . "</td>
                        <td>" . $row["point"] . "</td>
                        <td>
                            <a href='edit_exam_result.php?student_code=" . $row["student_code"] . "&course_code=" . $course_code . "'>Edit</a> | 
                            <a href='delete_exam_result.php?student_code=" . $row["student_code"] . "&course_code=" . $course_code . "' onclick=\"return confirm('คุณต้องการลบคะแนนนักศึกษาคนนี้หรือไม่?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>ยังไม่มีข้อมูลผลสอบ</td></tr>";
        }

        echo "</table>";
        echo "<br><a href='add_exam_result.php?course_code=" . $course_code . "'>Add Exam Result</a>";
        echo "</center>";

    } else {
        echo "ไม่พบรายวิชาในฐานข้อมูล";
    }

} else {
    echo "กรุณาระบุค่า course_code ใน URL เช่น ?course_code=01204113";
}
?>
