<?php
require_once '../database/connection.php';

// Handle application deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $application_id = $_GET['delete'];
    $delete_query = "DELETE FROM tbl_job_applications WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->execute([$application_id]);
    
    if ($stmt->rowCount() > 0) {
        header("Location: manage-job-applications.php?alert=success&code=0173");
        exit();
    } else {
        header("Location: manage-job-applications.php?alert=danger&code=4568");
        exit();
    }
}

// Fetch all job applications with job and applicant details
$query = "SELECT ja.*, j.title as job_title, j.company, 
          CONCAT(u.first_name, ' ', u.last_name) as applicant_name, u.email as applicant_email
          FROM tbl_job_applications ja
          JOIN tbl_jobs j ON ja.job_id = j.job_id
          JOIN tbl_users u ON ja.member_no = u.member_no
          ORDER BY ja.application_date DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Job Applications - Admin Panel</title>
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
                <a href="manage-jobs.php"><i class="fas fa-briefcase me-2"></i> Manage Jobs</a>
                <a href="manage-job-applications.php" class="active"><i class="fas fa-file-alt me-2"></i> Manage Applications</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Manage Job Applications</h2>
                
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
                                <th>Application ID</th>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Applicant</th>
                                <th>Email</th>
                                <th>Application Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $application): ?>
                                <tr>
                                    <td><?php echo $application['id']; ?></td>
                                    <td><?php echo $application['job_title']; ?></td>
                                    <td><?php echo $application['company']; ?></td>
                                    <td><?php echo $application['applicant_name']; ?></td>
                                    <td><?php echo $application['applicant_email']; ?></td>
                                    <td><?php echo $application['application_date']; ?></td>
                                    <td>
                                        <a href="view-application.php?id=<?php echo $application['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="manage-job-applications.php?delete=<?php echo $application['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this application?')">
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