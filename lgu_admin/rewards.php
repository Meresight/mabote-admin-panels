<?php
require_once 'config.php';
requireLguLogin();

// Handle reward actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'add') {
            $name = $_POST['name'];
            $points = $_POST['points'];
            $category = $_POST['category'];
            $description = $_POST['description'];
            
            $stmt = $mysqli->prepare("INSERT INTO reward (reward_name, points_required, category, description) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("siss", $name, $points, $category, $description);
            if ($stmt->execute()) {
                $success_message = "Reward added successfully!";
            } else {
                $error_message = "Failed to add reward.";
            }
        } elseif ($action === 'update') {
            $reward_id = $_POST['reward_id'];
            $name = $_POST['name'];
            $points = $_POST['points'];
            $category = $_POST['category'];
            $description = $_POST['description'];
            
            $stmt = $mysqli->prepare("UPDATE reward SET reward_name = ?, points_required = ?, category = ?, description = ? WHERE reward_id = ?");
            $stmt->bind_param("sissi", $name, $points, $category, $description, $reward_id);
            if ($stmt->execute()) {
                $success_message = "Reward updated successfully!";
            } else {
                $error_message = "Failed to update reward.";
            }
        } elseif ($action === 'delete') {
            $reward_id = $_POST['reward_id'];
            
            $stmt = $mysqli->prepare("DELETE FROM reward WHERE reward_id = ?");
            $stmt->bind_param("i", $reward_id);
            if ($stmt->execute()) {
                $success_message = "Reward deleted successfully!";
            } else {
                $error_message = "Failed to delete reward.";
            }
        }
    }
}

// Get rewards
$query = "SELECT * FROM reward ORDER BY points_required ASC";
$rewards = $mysqli->query($query)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rewards Management - LGU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 5px 15px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #3498db;
            color: white;
            transform: translateX(5px);
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .reward-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .reward-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="p-3">
            <h4 class="text-white mb-0">
                <i class="fas fa-recycle me-2"></i>MaBote.ph
            </h4>
            <small class="text-light">LGU Panel</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>Overview
            </a>
            <a class="nav-link" href="bins.php">
                <i class="fas fa-trash-alt me-2"></i>Bins
            </a>
            <a class="nav-link" href="users.php">
                <i class="fas fa-users me-2"></i>User Management
            </a>
            <a class="nav-link" href="reports.php">
                <i class="fas fa-chart-bar me-2"></i>Analytics & Reporting
            </a>
            <a class="nav-link active" href="rewards.php">
                <i class="fas fa-gift me-2"></i>Rewards
            </a>
            <a class="nav-link" href="notifications.php">
                <i class="fas fa-bell me-2"></i>Notifications
            </a>
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-gift"></i> Rewards Management</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRewardModal">
                <i class="fas fa-plus me-2"></i>Add New Reward
            </button>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Rewards List -->
        <div class="row">
            <?php foreach ($rewards as $reward): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="reward-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="mb-0"><?php echo htmlspecialchars($reward['reward_name']); ?></h5>
                            <span class="badge bg-primary"><?php echo number_format($reward['points_required']); ?> PTS</span>
                        </div>
                        <?php if ($reward['description']): ?>
                            <p class="text-muted mb-2"><?php echo htmlspecialchars($reward['description']); ?></p>
                        <?php endif; ?>
                        <?php if ($reward['category']): ?>
                            <span class="badge bg-secondary mb-3"><?php echo htmlspecialchars($reward['category']); ?></span>
                        <?php endif; ?>
                        <div class="d-flex gap-2">
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editRewardModal<?php echo $reward['reward_id']; ?>">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteReward(<?php echo $reward['reward_id']; ?>)">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Edit Reward Modal -->
                <div class="modal fade" id="editRewardModal<?php echo $reward['reward_id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Reward</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="reward_id" value="<?php echo $reward['reward_id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Reward Name</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($reward['reward_name']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Points Required</label>
                                        <input type="number" class="form-control" name="points" value="<?php echo $reward['points_required']; ?>" min="1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select class="form-control" name="category">
                                            <option value="">Select Category</option>
                                            <option value="Food" <?php echo $reward['category'] === 'Food' ? 'selected' : ''; ?>>Food</option>
                                            <option value="Electronics" <?php echo $reward['category'] === 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                                            <option value="Vouchers" <?php echo $reward['category'] === 'Vouchers' ? 'selected' : ''; ?>>Vouchers</option>
                                            <option value="Services" <?php echo $reward['category'] === 'Services' ? 'selected' : ''; ?>>Services</option>
                                            <option value="Other" <?php echo $reward['category'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($reward['description']); ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update Reward</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($rewards)): ?>
            <div class="text-center py-5">
                <i class="fas fa-gift fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No rewards available</h4>
                <p class="text-muted">Add your first reward to get started!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add Reward Modal -->
    <div class="modal fade" id="addRewardModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Reward</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Reward Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Points Required</label>
                            <input type="number" class="form-control" name="points" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-control" name="category">
                                <option value="">Select Category</option>
                                <option value="Food">Food</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Vouchers">Vouchers</option>
                                <option value="Services">Services</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Reward</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this reward? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="reward_id" id="deleteRewardId">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteReward(rewardId) {
            document.getElementById('deleteRewardId').value = rewardId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
</body>
</html>
