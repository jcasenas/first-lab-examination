<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container py-5">
    <?php include "db.php"; ?>
    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM student_info WHERE StudentID = '$id'";
        
        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success'>Record deleted successfully</div>";
            header("Location: index.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error deleting record: " . mysqli_error($conn) . "</div>";
        }
    }
    ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>