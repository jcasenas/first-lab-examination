<?php
include "db.php";
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = mysqli_real_escape_string($conn, $_POST['StudentID']);
    $name   = mysqli_real_escape_string($conn, $_POST['StudentName']);
    $email  = mysqli_real_escape_string($conn, $_POST['StudentEmail']);
    $course = mysqli_real_escape_string($conn, $_POST['StudentCourse']);

    $sql = "INSERT INTO student_info (StudentID, StudentName, StudentEmail, StudentCourse) VALUES ('$id', '$name', '$email', '$course')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        $error = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student Record</title>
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
        input[type="email"],
        input[type="number"] {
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
            -moz-appearance: textfield;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
            background: var(--surface);
        }

        input::placeholder { color: #c4bfb8; }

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
            gap: 0.4rem;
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

        /* Error / Success messages */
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

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .field.col-1, .field.col-2, .field.col-3 { grid-column: span 1; }
            .form-divider, .form-actions { grid-column: span 1; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="page-header">
            <div class="page-title">
                <span>Academic System</span>
                New Student
            </div>
            <a href="index.php" class="btn-back">All Records</a>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="student_create.php">
                    <div class="form-grid">
                        <div class="field col-1">
                            <label for="StudentID">Student ID</label>
                            <input type="number" id="StudentID" name="StudentID" placeholder="e.g. 1001" required>
                        </div>
                        <div class="field col-2">
                            <label for="StudentName">Full Name</label>
                            <input type="text" id="StudentName" name="StudentName" placeholder="e.g. Jane Doe" required>
                        </div>
                        <div class="field col-2">
                            <label for="StudentEmail">Email Address</label>
                            <input type="email" id="StudentEmail" name="StudentEmail" placeholder="e.g. jane@university.edu" required>
                        </div>
                        <div class="field col-1">
                            <label for="StudentCourse">Course</label>
                            <input type="text" id="StudentCourse" name="StudentCourse" placeholder="e.g. BSCS" required>
                        </div>
                        <div class="form-divider"></div>
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Create Record</button>
                            <a href="index.php" class="btn-cancel">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>