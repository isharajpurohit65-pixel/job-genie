<?php
session_start();
require_once('../Database/connection.php');


// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Initialize all variables with default values
$jobsCount = 0;
$employersCount = 0;
$jobseekersCount = 0;
$applicationsCount = 0;
$error = null;

// Get total jobs
$jobs_query = "SELECT COUNT(*) as total FROM tbl_jobs";
$stmt = $conn->prepare($jobs_query);
$stmt->execute();
$total_jobs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get total employers
$employers_query = "SELECT COUNT(*) as total FROM tbl_users WHERE role = 'employer'";
$stmt = $conn->prepare($employers_query);
$stmt->execute();
$total_employers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get total job seekers
$job_seekers_query = "SELECT COUNT(*) as total FROM tbl_users WHERE role = 'job-seeker'";
$stmt = $conn->prepare($job_seekers_query);
$stmt->execute();
$total_job_seekers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get total applications
$applications_query = "SELECT COUNT(*) as total FROM tbl_job_applications";
$stmt = $conn->prepare($applications_query);
$stmt->execute();
$total_applications = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get recent jobs
$recent_jobs_query = "SELECT * FROM tbl_jobs ORDER BY date_posted DESC LIMIT 5";
$stmt = $conn->prepare($recent_jobs_query);
$stmt->execute();
$recent_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent applications
$recent_applications_query = "SELECT ja.*, j.title as job_title, 
                            CONCAT(u.first_name, ' ', u.last_name) as applicant_name
                            FROM tbl_job_applications ja
                            JOIN tbl_jobs j ON ja.job_id = j.job_id
                            JOIN tbl_users u ON ja.member_no = u.member_no
                            ORDER BY ja.application_date DESC LIMIT 5";
$stmt = $conn->prepare($recent_applications_query);
$stmt->execute();
$recent_applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Job Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100vh;
            background: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h4 class="text-white px-3 mb-4">Admin Panel</h4>
                <a href="dashboard.php" class="active"><i class='bx bxs-dashboard'></i> Dashboard</a>
                <a href="manage-jobs.php"><i class='bx bxs-briefcase'></i> Manage Jobs</a>
                <a href="manage-employers.php"><i class='bx bxs-building'></i> Manage Employers</a>
                <a href="manage-job-seekers.php"><i class='bx bxs-user'></i> Manage Jobseekers</a>
                <a href="manage-job-applications.php"><i class='bx bxs-file'></i> Job Applications</a>
                <a href="logout.php"><i class='bx bxs-log-out'></i> Logout</a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2 class="mb-4">Dashboard</h2>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $total_jobs; ?></h3>
                            <p class="text-muted">Total Jobs</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $total_employers; ?></h3>
                            <p class="text-muted">Registered Employers</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $total_job_seekers; ?></h3>
                            <p class="text-muted">Registered Jobseekers</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $total_applications; ?></h3>
                            <p class="text-muted">Total Applications</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity Section -->
                <div class="mt-4">
                    <h4>Recent Activity</h4>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Activity</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Add PHP code here to fetch and display recent activities -->
                                <tr>
                                    <td colspan="3" class="text-center">No recent activities</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 