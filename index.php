<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>🎓 STUDENT RESULT PORTAL</h2>
    <p style="text-align:center;">Check your examination result</p>

    <form action="result.php" method="GET">
        <label>Enter Roll Number</label>
        <input type="text" name="roll_no" placeholder="e.g. T.25.46" required>
        <button type="submit">VIEW RESULT</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>