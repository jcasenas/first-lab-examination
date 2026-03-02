<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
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
            --warning: #e07b39;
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

        .btn-create {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            padding: 0.55rem 1.1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.01em;
            transition: background 0.15s, transform 0.1s;
        }

        .btn-create:hover { background: #235c41; transform: translateY(-1px); }
        .btn-create::before { content: '+'; font-size: 1.1rem; font-weight: 300; }

        /* Card */
        .card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        thead th {
            background: var(--bg);
            padding: 0.8rem 1.2rem;
            text-align: left;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            font-family: 'DM Mono', monospace;
            border-bottom: 1.5px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.12s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(45,106,79,0.03); }

        tbody td {
            padding: 0.9rem 1.2rem;
            vertical-align: middle;
            color: var(--text);
        }

        .id-cell {
            font-family: 'DM Mono', monospace;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .name-cell { font-weight: 500; }

        .email-cell {
            color: var(--text-muted);
            font-size: 0.82rem;
        }

        .course-badge {
            display: inline-block;
            background: var(--accent-light);
            color: var(--accent);
            padding: 0.2rem 0.65rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Action Buttons */
        .actions { display: flex; gap: 0.4rem; }

        .btn-action {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.75rem;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.12s;
            border: 1.5px solid;
        }

        .btn-edit {
            color: var(--text-muted);
            border-color: var(--border);
            background: transparent;
        }
        .btn-edit:hover {
            color: var(--text);
            border-color: #c5bfb8;
            background: var(--bg);
        }

        .btn-delete {
            color: var(--danger);
            border-color: #f0c0c3;
            background: transparent;
        }
        .btn-delete:hover {
            background: var(--danger-light);
            border-color: var(--danger);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }
        .empty-state .icon { font-size: 2.5rem; margin-bottom: 0.75rem; opacity: 0.4; }
        .empty-state p { font-size: 0.9rem; }

        /* Footer row */
        .table-footer {
            padding: 0.75rem 1.2rem;
            background: var(--bg);
            border-top: 1.5px solid var(--border);
            font-size: 0.75rem;
            color: var(--text-muted);
            font-family: 'DM Mono', monospace;
        }
    </style>
</head>
<body>
    <?php include "db.php"; ?>
    <div class="wrapper">
        <div class="page-header">
            <div class="page-title">
                <span>Academic System</span>
                Student Records
            </div>
            <a href="student_create.php" class="btn-create">New Student</a>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT * FROM student_info";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td class='id-cell'>#" . $row['StudentID'] . "</td>";
                            echo "<td class='name-cell'>" . htmlspecialchars($row['StudentName']) . "</td>";
                            echo "<td class='email-cell'>" . htmlspecialchars($row['StudentEmail']) . "</td>";
                            echo "<td><span class='course-badge'>" . htmlspecialchars($row['StudentCourse']) . "</span></td>";
                            echo "<td><div class='actions'>";
                            echo "<a href='student_edit.php?id=" . $row['StudentID'] . "' class='btn-action btn-edit'>Edit</a>";
                            echo "<a href='student_delete.php?id=" . $row['StudentID'] . "' class='btn-action btn-delete'>Delete</a>";
                            echo "</div></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'><div class='empty-state'><div class='icon'>📋</div><p>No student records found.</p></div></td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
            <?php
            // Show record count in footer
            if (isset($result) && mysqli_num_rows($result) > 0):
            ?>
            <div class="table-footer">
                <?= mysqli_num_rows($result) ?> record(s) total
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>