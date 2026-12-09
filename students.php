<?php
/**
 * Student Records Display
 * This page displays all registered students from the database
 */

// Include database connection
require_once 'db.php';

// Initialize variables
$students = [];
$total_students = 0;
$error_message = '';

try {
    // Query to fetch all students (excluding password)
    $query = "SELECT id, name, email, mobile, gender, course, created_at FROM students ORDER BY created_at DESC";
    $result = $conn->query($query);

    if ($result === false) {
        $error_message = "Database error: " . $conn->error;
    } else {
        // Fetch all records
        $students = $result->fetch_all(MYSQLI_ASSOC);
        $total_students = count($students);
    }
} catch (Exception $e) {
    $error_message = "Error retrieving students: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records - Student Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Student Records</h1>
            <p>All registered students in the system</p>
        </div>

        <!-- Navigation Links -->
        <div class="nav-links">
            <a href="index.php">📝 New Registration</a>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="table-wrapper">
                <div style="padding: 20px; color: #721c24; background-color: #f8d7da; border-radius: 8px;">
                    <strong>⚠ Error:</strong> <?php echo htmlspecialchars($error_message); ?>
                </div>
            </div>
        <?php elseif ($total_students === 0): ?>
            <!-- Empty State -->
            <div class="empty-message">
                <h2>No Students Registered Yet</h2>
                <p>There are currently no registered students in the system. Be the first to register!</p>
                <a href="index.php">Register Now</a>
            </div>
        <?php else: ?>
            <!-- Students Table -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Gender</th>
                            <th>Course</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['id']); ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['mobile']); ?></td>
                                <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                <td><?php echo htmlspecialchars($student['course']); ?></td>
                                <td><?php echo date('d M Y, H:i', strtotime($student['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div style="text-align: center; color: white; margin-top: 20px; font-size: 14px;">
                <p>Total Students Registered: <strong><?php echo $total_students; ?></strong></p>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>
