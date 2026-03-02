<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Record</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #f0ede8;
            --surface: #faf8f5;
            --border: #e2ddd7;
            --text: #1a1714;
            --text-muted: #8c867e;
            --accent: #2d6a4f;
            --accent-light: #d8f3dc;
            --danger: #c1121f;
            --danger-light: #fce4e6;
            --warning-light: #fff8e6;
            --warning: #b45309;
            --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 4px 16px rgba(0,0,0,0.06);
        }

        body {
            background-color: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            padding: 2.5rem 1.5rem;
            background-image: radial-gradient(circle at 20% 80%, rgba(45,106,79,0.06) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(224,123,57,0.05) 0%, transparent 50%);
        }

        .wrapper {
            max-width: 920px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1.5px solid var(--border);
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .page-title span {
            display: block;
            font-size: 0.8rem;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            font-family: 'DM Mono', monospace;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.55rem 1rem;
            border-radius: 8px;
            border: 1.5px solid var(--border);
            background: transparent;
            transition: all 0.12s;
        }
        .btn-back::before { content: '←'; }
        .btn-back:hover { color: var(--text); border-color: #c5bfb8; background: var(--bg); }

        /* Student ID badge in header */
        .student-id-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-family: 'DM Mono', monospace;
            font-size: 0.75rem;
            color: var(--text-muted);
            background: var(--bg);
            border: 1.5px solid var(--border);
            padding: 0.25rem 0.65rem;
            border-radius: 20px;
            margin-top: 0.5rem;
        }
        .student-id-badge::before { content: '#'; opacity: 0.5; }

        /* Card */
        .card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-body { padding: 2rem; }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1.25rem;
        }

        .field { display: flex; flex-direction: column; gap: 0.4rem; }
        .field.col-1 { grid-column: span 1; }
        .field.col-2 { grid-column: span 2; }
        .field.col-3 { grid-column: span 3; }

        label {
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
            font-family: 'DM Mono', monospace;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 0.65rem 0.9rem;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
            background: var(--surface);
        }

        /* Divider */
        .form-divider {
            grid-column: span 3;
            height: 1px;
            background: var(--border);
            margin: 0.25rem 0;
        }

        /* Actions */
        .form-actions {
            grid-column: span 3;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-top: 0.25rem;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-submit:hover { background: #235c41; transform: translateY(-1px); }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            border: 1.5px solid var(--border);
            background: transparent;
            transition: all 0.12s;
        }
        .btn-cancel:hover { color: var(--text); border-color: #c5bfb8; background: var(--bg); }

        /* Alerts */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            border: 1.5px solid;
        }
        .alert-error {
            background: var(--danger-light);
            border-color: #f0c0c3;
            color: var(--danger);
        }
        .alert-warning {
            background: var(--warning-light);
            border-color: #f5d98b;
            color: var(--warning);
        }

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .field.col-1, .field.col-2, .field.col-3 { grid-column: span 1; }
            .form-divider, .form-actions { grid-column: span 1; }
        }
    </style>
</head>
<body>
    <?php
    include "db.php";
    $error = null;
    $row = null;

    if (!isset($_GET['id'])) {
        header("Location: index.php");
        exit();
    }

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Handle POST update first so the fetch below reflects current values on error
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name   = mysqli_real_escape_string($conn, $_POST['StudentName']);
        $email  = mysqli_real_escape_string($conn, $_POST['StudentEmail']);
        $course = mysqli_real_escape_string($conn, $_POST['StudentCourse']);

        $sql = "UPDATE student_info SET StudentName='$name', StudentEmail='$email', StudentCourse='$course' WHERE StudentID='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        } else {
            $error = mysqli_error($conn);
        }
    }

    // Fetch record
    $result = mysqli_query($conn, "SELECT * FROM student_info WHERE StudentID = '$id'");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    }
    ?>

    <div class="wrapper">
        <div class="page-header">
            <div class="page-title">
                <span>Academic System</span>
                Edit Student
                <?php if ($row): ?>
                    <div class="student-id-badge"><?= htmlspecialchars($row['StudentID']) ?></div>
                <?php endif; ?>
            </div>
            <a href="index.php" class="btn-back">All Records</a>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($row): ?>
                <form method="POST" action="student_edit.php?id=<?= htmlspecialchars($id) ?>">
                    <div class="form-grid">
                        <div class="field col-2">
                            <label for="StudentName">Full Name</label>
                            <input type="text" id="StudentName" name="StudentName"
                                   value="<?= htmlspecialchars($row['StudentName']) ?>" required>
                        </div>
                        <div class="field col-1">
                            <label for="StudentCourse">Course</label>
                            <input type="text" id="StudentCourse" name="StudentCourse"
                                   value="<?= htmlspecialchars($row['StudentCourse']) ?>" required>
                        </div>
                        <div class="field col-2">
                            <label for="StudentEmail">Email Address</label>
                            <input type="email" id="StudentEmail" name="StudentEmail"
                                   value="<?= htmlspecialchars($row['StudentEmail']) ?>" required>
                        </div>
                        <div class="form-divider"></div>
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Save Changes</button>
                            <a href="index.php" class="btn-cancel">Cancel</a>
                        </div>
                    </div>
                </form>
                <?php else: ?>
                    <div class="alert alert-warning">⚠ No student record found with ID #<?= htmlspecialchars($id) ?>.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>