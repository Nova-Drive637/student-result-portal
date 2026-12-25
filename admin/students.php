<?php include 'auth.php'; ?>
<?php
include '../config/db.php';

$msg = '';

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id = $id");
    $msg = "Student deleted.";
}

// ADD or UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $semester = $_POST['semester'];
    $edit_id = $_POST['edit_id'] ?? '';

    if ($edit_id) {
        $stmt = $conn->prepare("UPDATE students SET roll_no=?, name=?, class=?, semester=? WHERE id=?");
        $stmt->bind_param("ssssi", $roll_no, $name, $class, $semester, $edit_id);
        $stmt->execute();
        $msg = "Student updated.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (roll_no, name, class, semester) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $roll_no, $name, $class, $semester);
        $stmt->execute();
        $msg = "Student added.";
    }
}

// For editing
$editing = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editing = $conn->query("SELECT * FROM students WHERE id = $id")->fetch_assoc();
}

$students = $conn->query("SELECT * FROM students ORDER BY id ASC");
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>👥 Manage Students</h2>

    <?php if ($msg): ?>
        <div class="success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <h3><?= $editing ? 'Edit Student' : 'Add New Student' ?></h3>
    <form method="POST">
        <input type="hidden" name="edit_id" value="<?= $editing['id'] ?? '' ?>">

        <label>Roll Number</label>
        <input type="text" name="roll_no" value="<?= htmlspecialchars($editing['roll_no'] ?? '') ?>" required>

        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($editing['name'] ?? '') ?>" required>

        <label>Class</label>
        <input type="text" name="class" value="<?= htmlspecialchars($editing['class'] ?? '') ?>" required>

        <label>Semester</label>
        <input type="text" name="semester" value="<?= htmlspecialchars($editing['semester'] ?? '') ?>" required>

        <button type="submit"><?= $editing ? 'UPDATE STUDENT' : 'ADD STUDENT' ?></button>
        <?php if ($editing): ?>
            <a href="students.php" class="btn" style="background:#666;">CANCEL</a>
        <?php endif; ?>
    </form>

    <h3 style="margin-top:30px;">All Students</h3>
    <table>
        <tr>
            <th>ID</th><th>Roll No</th><th>Name</th><th>Class</th><th>Semester</th><th>Actions</th>
        </tr>
        <?php $sr = 1; ?>
        <?php while ($s = $students->fetch_assoc()): ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><?= htmlspecialchars($s['roll_no']) ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['class']) ?></td>
            <td><?= htmlspecialchars($s['semester']) ?></td>
            <td>
                <a href="?edit=<?= $s['id'] ?>">✏️ Edit</a> |
                <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="btn" style="margin-top:20px;">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>