<div class="card">
    <div class="row-between mb-2">
        <h2>Students</h2>
        <a href="<?php echo BASE_URL; ?>student/create" class="btn btn-success">+ Add Student</a>
    </div>

    <?php if (!empty($students)): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($student->student_id); ?></td>
                        <td><?php echo htmlspecialchars($student->name); ?></td>
                        <td><?php echo htmlspecialchars($student->email); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>student/delete/<?php echo $student->id; ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Delete this student?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center mt-2" style="color:#888;">No students yet. Click "Add Student" to begin.</p>
    <?php endif; ?>
</div>
