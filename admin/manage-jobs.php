<?php
require_once '../database/connection.php';

// Handle job deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $job_id = $_GET['delete'];
    $delete_query = "DELETE FROM tbl_jobs WHERE job_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->execute([$job_id]);
    
    if ($stmt->rowCount() > 0) {
        header("Location: manage-jobs.php?alert=success&code=0173");
        exit();
    } else {
        header("Location: manage-jobs.php?alert=danger&code=4568");
        exit();
    }
}

// Fetch all jobs
$query = "SELECT * FROM tbl_jobs ORDER BY date_posted DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - Admin Panel</title>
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
                <a href="manage-job-seekers.php"><i class="fas fa-user-tie me-2"></i> Manage Job Seekers</a>
                <a href="manage-jobs.php" class="active"><i class="fas fa-briefcase me-2"></i> Manage Jobs</a>
                <a href="manage-job-applications.php"><i class="fas fa-file-alt me-2"></i> Manage Applications</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Manage Jobs</h2>
                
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
                                <th>Job ID</th>
                                <th>Title</th>
                                <th>Company</th>
                                <th>Location</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Experience</th>
                                <th>Posted Date</th>
                                <th>Closing Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td><?php echo $job['job_id']; ?></td>
                                    <td><?php echo $job['title']; ?></td>
                                    <td><?php echo $job['company']; ?></td>
                                    <td><?php echo $job['city'] . ', ' . $job['state']; ?></td>
                                    <td><?php echo $job['category']; ?></td>
                                    <td><?php echo $job['type']; ?></td>
                                    <td><?php echo $job['experience']; ?></td>
                                    <td><?php echo $job['date_posted']; ?></td>
                                    <td><?php echo $job['closing_date']; ?></td>
                                    <td>
                                        <a href="view-job.php?id=<?php echo $job['job_id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="edit-job.php?id=<?php echo $job['job_id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="manage-jobs.php?delete=<?php echo $job['job_id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this job?')">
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