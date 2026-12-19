<?php
include 'config/db.php';

$roll_no = $_GET['roll_no'] ?? '';

$stmt = $conn->prepare("SELECT * FROM students WHERE roll_no = ?");
$stmt->bind_param("s", $roll_no);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

include 'includes/header.php';
?>

<div class="container">
<?php if (!$student): ?>
    <h2>⚠️ Not Found</h2>
    <p style="text-align:center;">No student found with roll number <strong><?= htmlspecialchars($roll_no) ?></strong></p>
    <a href="index.php" class="btn">← Back to Home</a>
<?php else: 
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

    function grade($m) {
        if ($m >= 90) return 'A+';
        if ($m >= 80) return 'A';
        if ($m >= 70) return 'B+';
        if ($m >= 60) return 'B';
        if ($m >= 50) return 'C';
        if ($m >= 40) return 'D';
        return 'F';
    }
?>
    <h2>STUDENT RESULT</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($student['name']) ?></p>
    <p><strong>Roll No.:</strong> <?= htmlspecialchars($student['roll_no']) ?></p>
    <p><strong>Class:</strong> <?= htmlspecialchars($student['class']) ?></p>
    <p><strong>Semester:</strong> <?= htmlspecialchars($student['semester']) ?></p>

    <table>
        <tr><th>Subject</th><th>Marks</th><th>Grade</th></tr>
        <?php foreach ($marks as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['subject_name']) ?></td>
            <td><?= $m['marks'] ?>/100</td>
            <td><?= grade($m['marks']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p style="margin-top:20px;"><strong>Total:</strong> <?= $total ?>/<?= count($marks) * 100 ?></p>
    <p><strong>Percentage:</strong> <?= number_format($percentage, 2) ?>%</p>
    <p><strong>Result:</strong> <span style="color:<?= $result === 'PASS' ? 'green' : 'red' ?>; font-weight:bold;"><?= $result ?></span></p>

    <button onclick="window.print()">🖨️ PRINT RESULT</button>
    <a href="index.php" class="btn" style="margin-top:10px;">← Back to Home</a>
<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>