<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../config/database.php';

$message = '';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['add_service'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $duration = $_POST['duration'];
        $image = $_POST['image'];
        
        $stmt = $pdo->prepare("INSERT INTO services (name, description, price, category, duration, image) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $category, $duration, $image])) {
            $message = "Service added successfully!";
        } else {
            $message = "Error adding service.";
        }
    }
    
    if (isset($_POST['update_service'])) {
        $id = $_POST['service_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $duration = $_POST['duration'];
        $image = $_POST['image'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $pdo->prepare("UPDATE services SET name = ?, description = ?, price = ?, category = ?, duration = ?, image = ?, is_active = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $category, $duration, $image, $is_active, $id])) {
            $message = "Service updated successfully!";
        } else {
            $message = "Error updating service.";
        }
    }
    
    if (isset($_POST['delete_service'])) {
        $id = $_POST['service_id'];
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = "Service deleted successfully!";
        } else {
            $message = "Error deleting service.";
        }
    }
}

// Get all services
$stmt = $pdo->query("SELECT * FROM services ORDER BY name");
$services = $stmt->fetchAll();

// Get service being edited
$edit_service = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_service = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f6fa;
            color: #333;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
            overflow-y: auto;
        }
        
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ecf0f1;
        }
        
        .sidebar ul {
            list-style: none;
        }
        
        .sidebar ul li {
            margin-bottom: 5px;
        }
        
        .sidebar ul li a {
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #34495e;
            color: white;
            border-left: 4px solid #3498db;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .card-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #495057;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s;
            margin-right: 10px;
        }
        
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        .status-active {
            color: #27ae60;
            font-weight: 600;
        }
        
        .status-inactive {
            color: #e74c3c;
            font-weight: 600;
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="manage_services.php" class="active">Manage Services</a></li>
            <li><a href="manage_bookings.php">Manage Bookings</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="../index.php">View Website</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <div>
                <h1>Manage Services</h1>
                <p>Add, edit, and manage your services</p>
            </div>
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h3><?php echo $edit_service ? 'Edit Service' : 'Add New Service'; ?></h3>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php if ($edit_service): ?>
                        <input type="hidden" name="service_id" value="<?php echo $edit_service['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Service Name</label>
                            <input type="text" name="name" value="<?php echo $edit_service ? htmlspecialchars($edit_service['name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <option value="">Select Category</option>
                                <option value="Home Cleaning" <?php echo ($edit_service && $edit_service['category'] == 'Home Cleaning') ? 'selected' : ''; ?>>Home Cleaning</option>
                                <option value="Electrical" <?php echo ($edit_service && $edit_service['category'] == 'Electrical') ? 'selected' : ''; ?>>Electrical</option>
                                <option value="Beauty & Wellness" <?php echo ($edit_service && $edit_service['category'] == 'Beauty & Wellness') ? 'selected' : ''; ?>>Beauty & Wellness</option>
                                <option value="Plumbing" <?php echo ($edit_service && $edit_service['category'] == 'Plumbing') ? 'selected' : ''; ?>>Plumbing</option>
                                <option value="Appliance Repair" <?php echo ($edit_service && $edit_service['category'] == 'Appliance Repair') ? 'selected' : ''; ?>>Appliance Repair</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" required><?php echo $edit_service ? htmlspecialchars($edit_service['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price (₹)</label>
                            <input type="number" name="price" step="0.01" value="<?php echo $edit_service ? $edit_service['price'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="duration" value="<?php echo $edit_service ? htmlspecialchars($edit_service['duration']) : ''; ?>" placeholder="e.g., 2-3 hours" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Image Filename</label>
                        <input type="text" name="image" value="<?php echo $edit_service ? htmlspecialchars($edit_service['image']) : ''; ?>" placeholder="e.g., repair.jpg" required>
                    </div>
                    
                    <?php if ($edit_service): ?>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" name="is_active" id="is_active" <?php echo $edit_service['is_active'] ? 'checked' : ''; ?>>
                                <label for="is_active">Service is Active</label>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <?php if ($edit_service): ?>
                            <button type="submit" name="update_service" class="btn btn-primary">Update Service</button>
                            <a href="manage_services.php" class="btn btn-warning">Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="add_service" class="btn btn-success">Add Service</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3>All Services</h3>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?php echo $service['id']; ?></td>
                                <td><?php echo htmlspecialchars($service['name']); ?></td>
                                <td><?php echo htmlspecialchars($service['category']); ?></td>
                                <td>₹<?php echo number_format($service['price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($service['duration']); ?></td>
                                <td>
                                    <span class="<?php echo $service['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo $service['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="manage_services.php?edit=<?php echo $service['id']; ?>" class="btn btn-warning">Edit</a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this service?')">
                                        <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                        <button type="submit" name="delete_service" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
