<?php
require_once '../database/connection.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-job-applications.php");
    exit();
}

$application_id = $_GET['id'];

// Fetch application details with job and applicant information
$query = "SELECT ja.*, j.*, js.* 
          FROM tbl_job_applications ja 
          JOIN tbl_jobs j ON ja.job_id = j.job_id 
          JOIN tbl_job_seekers js ON ja.member_no = js.member_no 
          WHERE ja.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $application_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: manage-job-applications.php");
    exit();
}

$application = $result->fetch_assoc();

// Fetch applicant's academic qualifications
$qualifications_query = "SELECT * FROM tbl_academic_qualification WHERE member_no = ?";
$stmt = $conn->prepare($qualifications_query);
$stmt->bind_param("s", $application['member_no']);
$stmt->execute();
$qualifications_result = $stmt->get_result();

// Fetch applicant's work experience
$experience_query = "SELECT * FROM tbl_experience WHERE member_no = ?";
$stmt = $conn->prepare($experience_query);
$stmt->bind_param("s", $application['member_no']);
$stmt->execute();
$experience_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - Admin Panel</title>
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
        .card {
            margin-bottom: 20px;
        }
        .status-badge {
            font-size: 1rem;
            padding: 0.5rem 1rem;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-reviewed { background-color: #17a2b8; color: #fff; }
        .status-shortlisted { background-color: #28a745; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Application Details</h2>
                    <a href="manage-job-applications.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Applications
                    </a>
                </div>

                <!-- Application Status -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Application Status</h5>
                        <span class="badge status-badge status-<?php echo strtolower($application['status']); ?>">
                            <?php echo $application['status']; ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Application ID:</strong> <?php echo $application['id']; ?></p>
                                <p><strong>Application Date:</strong> <?php echo $application['application_date']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Job ID:</strong> <?php echo $application['job_id']; ?></p>
                                <p><strong>Job Title:</strong> <?php echo $application['title']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Applicant Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Applicant Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Name:</strong> <?php echo $application['first_name'] . ' ' . $application['last_name']; ?></p>
                                <p><strong>Email:</strong> <?php echo $application['email']; ?></p>
                                <p><strong>Phone:</strong> <?php echo $application['phone']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Member No:</strong> <?php echo $application['member_no']; ?></p>
                                <p><strong>Address:</strong> <?php echo $application['address']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Details -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Job Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Company:</strong> <?php echo $application['company']; ?></p>
                                <p><strong>Location:</strong> <?php echo $application['city'] . ', ' . $application['state']; ?></p>
                                <p><strong>Category:</strong> <?php echo $application['category']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Job Type:</strong> <?php echo $application['type']; ?></p>
                                <p><strong>Experience Required:</strong> <?php echo $application['experience']; ?></p>
                                <p><strong>Closing Date:</strong> <?php echo $application['closing_date']; ?></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h6>Job Description</h6>
                            <p><?php echo $application['description']; ?></p>
                        </div>
                        <div class="mt-3">
                            <h6>Responsibilities</h6>
                            <p><?php echo $application['responsibility']; ?></p>
                        </div>
                        <div class="mt-3">
                            <h6>Requirements</h6>
                            <p><?php echo $application['requirements']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Academic Qualifications -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Academic Qualifications</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($qualifications_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Institution</th>
                                            <th>Course</th>
                                            <th>Level</th>
                                            <th>Timeframe</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($qualification = $qualifications_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $qualification['institution']; ?></td>
                                                <td><?php echo $qualification['course']; ?></td>
                                                <td><?php echo $qualification['level']; ?></td>
                                                <td><?php echo $qualification['timeframe']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No academic qualifications found.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Work Experience -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Work Experience</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($experience_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Institution</th>
                                            <th>Supervisor</th>
                                            <th>Period</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($experience = $experience_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $experience['title']; ?></td>
                                                <td><?php echo $experience['institution']; ?></td>
                                                <td><?php echo $experience['supervisor']; ?></td>
                                                <td><?php echo $experience['start_date'] . ' to ' . $experience['end_date']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No work experience found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 