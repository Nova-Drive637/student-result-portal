<?php include 'auth.php'; ?>
<?php
include '../config/db.php';

$msg = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM subjects WHERE id = $id");
    $msg = "Subject deleted.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_name = $_POST['subject_name'];
    $edit_id = $_POST['edit_id'] ?? '';

    if ($edit_id) {
        $stmt = $conn->prepare("UPDATE subjects SET subject_name=? WHERE id=?");
        $stmt->bind_param("si", $subject_name, $edit_id);
        $stmt->execute();
        $msg = "Subject updated.";
    } else {
        $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
        $stmt->bind_param("s", $subject_name);
        $stmt->execute();
        $msg = "Subject added.";
    }
}

$editing = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editing = $conn->query("SELECT * FROM subjects WHERE id = $id")->fetch_assoc();
}

$subjects = $conn->query("SELECT * FROM subjects ORDER BY id ASC");
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>📚 Manage Subjects</h2>

    <?php if ($msg): ?>
        <div class="success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <h3><?= $editing ? 'Edit Subject' : 'Add New Subject' ?></h3>
    <form method="POST">
        <input type="hidden" name="edit_id" value="<?= $editing['id'] ?? '' ?>">

        <label>Subject Name</label>
        <input type="text" name="subject_name" value="<?= htmlspecialchars($editing['subject_name'] ?? '') ?>" required>

        <button type="submit"><?= $editing ? 'UPDATE SUBJECT' : 'ADD SUBJECT' ?></button>
        <?php if ($editing): ?>
            <a href="subjects.php" class="btn" style="background:#666;">CANCEL</a>
        <?php endif; ?>
    </form>

    <h3 style="margin-top:30px;">All Subjects</h3>
    <table>
        <tr><th>ID</th><th>Subject Name</th><th>Actions</th></tr>
        <?php $sr = 1; ?>
        <?php while ($s = $subjects->fetch_assoc()): ?>
        <tr>
            <td><?= $sr++ ?></td>
            <td><?= htmlspecialchars($s['subject_name']) ?></td>
            <td>
                <a href="?edit=<?= $s['id'] ?>">✏️ Edit</a> |
                <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this subject?')">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="btn" style="margin-top:20px;">← Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>