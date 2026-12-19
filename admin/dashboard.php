<?php include 'auth.php'; ?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2>🎛️ ADMIN DASHBOARD</h2>
    <p style="text-align:center;">Welcome, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>

    <a href="students.php" class="btn">👥 Manage Students</a>
    <a href="subjects.php" class="btn">📚 Manage Subjects</a>
    <a href="marks.php" class="btn">📝 Manage Marks</a>
    <a href="view_results.php" class="btn">📊 View All Results</a>
    <a href="../index.php" class="btn">🌐 Student Portal</a>
    <a href="logout.php" class="btn" style="background:#900;">🚪 Logout</a>

</div>

<?php include '../includes/footer.php'; ?>