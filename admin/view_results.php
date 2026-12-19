<?php include 'auth.php'; ?>
<?php
include '../config/db.php';

$students = $conn->query("SELECT * FROM students ORDER BY roll_no");
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>📊 All Student Results</h2>

    <?php if ($students->num_rows === 0): ?>
        <p style="text-align:center;">No students added yet.</p>
    <?php else: ?>
        <?php while ($student = $students->fetch_assoc()): ?>
            <?php
            $stmt = $conn->prepare("
                SELECT s.subject_name, m.marks
                FROM marks m
                JOIN subjects s ON s.id = m.subject_id
                WHERE m.student_id = ?
            ");
            $stmt->bind_param("i", $student['id']);
            $stmt->execute();
            $marks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            $total = 0;
            foreach ($marks as $m) $total += $m['marks'];
            $percentage = count($marks) ? $total / count($marks) : 0;
            $result = $percentage >= 40 ? "PASS" : "FAIL";
            ?>
            <div style="border:1px dashed #666; padding:15px; margin-bottom:15px;">
                <h3><?= htmlspecialchars($student['name']) ?> (<?= htmlspecialchars($student['roll_no']) ?>)</h3>
                <p>Class: <?= htmlspecialchars($student['class']) ?> | Semester: <?= htmlspecialchars($student['semester']) ?></p>

                <?php if (count($marks) === 0): ?>
                    <p><em>No marks entered yet.</em></p>
                <?php else: ?>
                    <table>
                        <tr><th>Subject</th><th>Marks</th></tr>
                        <?php foreach ($marks as $m): ?>
                            <tr>
                                <td><?= htmlspecialchars($m['subject_name']) ?></td>
                                <td><?= $m['marks'] ?>/100</td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <p style="margin-top:10px;">
                        <strong>Total:</strong> <?= $total ?>/<?= count($marks) * 100 ?> |
                        <strong>Percentage:</strong> <?= number_format($percentage, 2) ?>% |
                        <strong>Result:</strong> <span style="color:<?= $result === 'PASS' ? 'green' : 'red' ?>;"><?= $result ?></span>
                    </p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <a href="dashboard.php" class="btn" style="margin-top:20px;">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>