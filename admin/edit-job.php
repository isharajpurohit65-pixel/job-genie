<?php
require_once '../database/connection.php';
require_once 'check_admin.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-jobs.php");
    exit();
}

$job_id = $_GET['id'];

// Fetch job details
$query = "SELECT * FROM tbl_jobs WHERE job_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $job_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: manage-jobs.php");
    exit();
}

$job = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $experience = $_POST['experience'];
    $description = $_POST['description'];
    $responsibility = $_POST['responsibility'];
    $requirements = $_POST['requirements'];
    $company = $_POST['company'];
    $closing_date = $_POST['closing_date'];

    $update_query = "UPDATE tbl_jobs SET 
        title = ?, 
        city = ?, 
        state = ?, 
        category = ?, 
        type = ?, 
        experience = ?, 
        description = ?, 
        responsibility = ?, 
        requirements = ?, 
        company = ?, 
        closing_date = ? 
        WHERE job_id = ?";

    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssssssssssss", 
        $title, $city, $state, $category, $type, $experience, 
        $description, $responsibility, $requirements, $company, 
        $closing_date, $job_id
    );

    if ($stmt->execute()) {
        header("Location: manage-jobs.php?alert=success&code=0369");
        exit();
    } else {
        header("Location: edit-job.php?id=" . $job_id . "&alert=danger&code=4568");
        exit();
    }
}

// Fetch categories for dropdown
$categories_query = "SELECT * FROM tbl_categories";
$categories_result = $conn->query($categories_query);

// Fetch states for dropdown
$states_query = "SELECT * FROM tbl_state";
$states_result = $conn->query($states_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job - Admin Panel</title>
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
                <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Edit Job</h2>
                
                <?php if (isset($_GET['alert']) && isset($_GET['code'])): ?>
                    <?php
                    $alert_query = "SELECT * FROM tbl_alerts WHERE code = ?";
                    $stmt = $conn->prepare($alert_query);
                    $stmt->bind_param("s", $_GET['code']);
                    $stmt->execute();
                    $alert_result = $stmt->get_result();
                    $alert = $alert_result->fetch_assoc();
                    ?>
                    <div class="alert alert-<?php echo $alert['type']; ?> alert-dismissible fade show" role="alert">
                        <?php echo $alert['description']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Job Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $job['title']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="company" class="form-label">Company</label>
                            <input type="text" class="form-control" id="company" name="company" value="<?php echo $job['company']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="<?php echo $job['city']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="state" class="form-label">State</label>
                            <select class="form-select" id="state" name="state" required>
                                <?php while ($state = $states_result->fetch_assoc()): ?>
                                    <option value="<?php echo $state['state_name']; ?>" <?php echo ($job['state'] === $state['state_name']) ? 'selected' : ''; ?>>
                                        <?php echo $state['state_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <?php while ($category = $categories_result->fetch_assoc()): ?>
                                    <option value="<?php echo $category['category']; ?>" <?php echo ($job['category'] === $category['category']) ? 'selected' : ''; ?>>
                                        <?php echo $category['category']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="type" class="form-label">Job Type</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="Full-time" <?php echo ($job['type'] === 'Full-time') ? 'selected' : ''; ?>>Full-time</option>
                                <option value="Part-time" <?php echo ($job['type'] === 'Part-time') ? 'selected' : ''; ?>>Part-time</option>
                                <option value="Contract" <?php echo ($job['type'] === 'Contract') ? 'selected' : ''; ?>>Contract</option>
                                <option value="Internship" <?php echo ($job['type'] === 'Internship') ? 'selected' : ''; ?>>Internship</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="experience" class="form-label">Experience Required</label>
                            <input type="text" class="form-control" id="experience" name="experience" value="<?php echo $job['experience']; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="closing_date" class="form-label">Closing Date</label>
                            <input type="date" class="form-control" id="closing_date" name="closing_date" value="<?php echo date('Y-m-d', strtotime($job['closing_date'])); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Job Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo $job['description']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="responsibility" class="form-label">Responsibilities</label>
                        <textarea class="form-control" id="responsibility" name="responsibility" rows="4" required><?php echo $job['responsibility']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="requirements" class="form-label">Requirements</label>
                        <textarea class="form-control" id="requirements" name="requirements" rows="4" required><?php echo $job['requirements']; ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="manage-jobs.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Job</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 