<div class="card" style="max-width:440px; margin:40px auto;">
    <h2>Add Student</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>student/create">
        <div class="form-group">
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id" required>
        </div>
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Add Student</button>
    </form>
    <p class="text-center mt-2" style="font-size:13px;">
        <a href="<?php echo BASE_URL; ?>student/index" class="link">&larr; Back to Students</a>
    </p>
</div>
