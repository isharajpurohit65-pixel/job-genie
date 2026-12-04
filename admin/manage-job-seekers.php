<?php
require_once '../database/connection.php';

if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $job_seeker_id = $_GET['delete'];
    $delete_query = "DELETE FROM tbl_users WHERE member_no = ? AND role = 'job-seeker'";
    $stmt = $conn->prepare($delete_query);
    if (!$stmt->execute([$job_seeker_id])) {
        print_r($stmt->errorInfo());
    } else {
        if ($stmt->rowCount() > 0) {
            header("Location: manage-job-seekers.php?alert=success&code=0173");
            exit();
        } else {
            header("Location: manage-job-seekers.php?alert=danger&code=4568");
            exit();
        }
    }
}

// Fetch all job seekers
$query = "SELECT * FROM tbl_users WHERE role = 'job-seeker' ORDER BY first_name, last_name";
$stmt = $conn->prepare($query);
if (!$stmt->execute()) {
    print_r($stmt->errorInfo());
} else {
    $job_seekers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($job_seekers)) {
        echo "No job seekers found.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Job Seekers - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            padding: 20px;
        }
        .table-responsive {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-white text-center mb-4">Admin Panel</h4>
                <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                <a href="manage-users.php"><i class="fas fa-users me-2"></i> Manage Users</a>
                <a href="manage-employers.php"><i class="fas fa-building me-2"></i> Manage Employers</a>
                <a href="manage-job-seekers.php" class="active"><i class="fas fa-user-tie me-2"></i> Manage Job Seekers</a>
                <a href="manage-jobs.php"><i class="fas fa-briefcase me-2"></i> Manage Jobs</a>
                <a href="manage-job-applications.php"><i class="fas fa-file-alt me-2"></i> Manage Applications</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Manage Job Seekers</h2>
                
                <?php if (isset($_GET['alert']) && isset($_GET['code'])): ?>
                    <?php
                    $alert_query = "SELECT * FROM tbl_alerts WHERE code = ?";
                    $stmt = $conn->prepare($alert_query);
                    $stmt->execute([$_GET['code']]);
                    $alert = $stmt->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <div class="alert alert-<?php echo $alert['type']; ?> alert-dismissible fade show" role="alert">
                        <?php echo $alert['description']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Member No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Education</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($job_seekers as $job_seeker): ?>
                                <tr>
                                    <td><?php echo $job_seeker['member_no']; ?></td>
                                    <td><?php echo $job_seeker['first_name'] . ' ' . $job_seeker['last_name']; ?></td>
                                    <td><?php echo $job_seeker['email']; ?></td>
                                    <td><?php echo $job_seeker['education']; ?></td>
                                    <td><?php echo $job_seeker['city'] . ', ' . $job_seeker['state']; ?></td>
                                    <td>
                                        <a href="view-job-seeker.php?id=<?php echo $job_seeker['member_no']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="edit-job-seeker.php?id=<?php echo $job_seeker['member_no']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="manage-job-seekers.php?delete=<?php echo $job_seeker['member_no']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this job seeker?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>