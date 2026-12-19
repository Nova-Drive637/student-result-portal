<?php include 'auth.php'; ?>
<?php
include '../config/db.php';

$msg = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM marks WHERE id = $id");
    $msg = "Marks deleted.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)$_POST['student_id'];
    $subject_id = (int)$_POST['subject_id'];
    $marks = (int)$_POST['marks'];
    $edit_id = $_POST['edit_id'] ?? '';

    if ($edit_id) {
        $stmt = $conn->prepare("UPDATE marks SET student_id=?, subject_id=?, marks=? WHERE id=?");
        $stmt->bind_param("iiii", $student_id, $subject_id, $marks, $edit_id);
        $stmt->execute();
        $msg = "Marks updated.";
    } else {
        $stmt = $conn->prepare("INSERT INTO marks (student_id, subject_id, marks) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $student_id, $subject_id, $marks);
        if ($stmt->execute()) {
            $msg = "Marks added.";
        } else {
            $msg = "⚠️ Marks for this student/subject already exist.";
        }
    }
}

$editing = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editing = $conn->query("SELECT * FROM marks WHERE id = $id")->fetch_assoc();
}

$students = $conn->query("SELECT * FROM students ORDER BY name");
$subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name");

$all_marks = $conn->query("
    SELECT m.id, s.name AS student_name, s.roll_no, sub.subject_name, m.marks
    FROM marks m
    JOIN students s ON s.id = m.student_id
    JOIN subjects sub ON sub.id = m.subject_id
    ORDER BY m.id DESC
");
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>📝 Manage Marks</h2>

    <?php if ($msg): ?>
        <div class="success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <h3><?= $editing ? 'Edit Marks' : 'Add Marks' ?></h3>
    <form method="POST">
        <input type="hidden" name="edit_id" value="<?= $editing['id'] ?? '' ?>">

        <label>Student</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php 
            $students->data_seek(0);
            while ($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= (isset($editing['student_id']) && $editing['student_id'] == $s['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['roll_no'] . ' - ' . $s['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Subject</label>
        <select name="subject_id" required>
            <option value="">-- Select Subject --</option>
            <?php 
            $subjects->data_seek(0);
            while ($s = $subjects->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= (isset($editing['subject_id']) && $editing['subject_id'] == $s['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['subject_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Marks (out of 100)</label>
        <input type="number" name="marks" min="0" max="100" value="<?= htmlspecialchars($editing['marks'] ?? '') ?>" required>

        <button type="submit"><?= $editing ? 'UPDATE MARKS' : 'ADD MARKS' ?></button>
        <?php if ($editing): ?>
            <a href="marks.php" class="btn" style="background:#666;">CANCEL</a>
        <?php endif; ?>
    </form>

    <h3 style="margin-top:30px;">All Marks</h3>
    <table>
        <tr><th>Roll</th><th>Student</th><th>Subject</th><th>Marks</th><th>Actions</th></tr>
        <?php while ($m = $all_marks->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($m['roll_no']) ?></td>
            <td><?= htmlspecialchars($m['student_name']) ?></td>
            <td><?= htmlspecialchars($m['subject_name']) ?></td>
            <td><?= $m['marks'] ?>/100</td>
            <td>
                <a href="?edit=<?= $m['id'] ?>">✏️ Edit</a> |
                <a href="?delete=<?= $m['id'] ?>" onclick="return confirm('Delete these marks?')">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="btn" style="margin-top:20px;">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>