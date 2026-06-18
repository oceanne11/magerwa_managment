<?php
require_once 'config.php';
require_once 'auth.php';
check_auth();

$feedback = "";
$feedback_class = "";

// Task 2: Client Management Form Handling
if (isset($_POST['add_client'])) {
    $names = trim($_POST['names']);
    $national_id = trim($_POST['national_id']);
    $telephone = trim($_POST['telephone']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("INSERT INTO clients (names, national_id, telephone, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $names, $national_id, $telephone, $address);
    if ($stmt->execute()) {
        $feedback = "Client successfully registered."; $feedback_class = "alert-success";
    } else {
        $feedback = "Failed to add client. Check if National ID already exists."; $feedback_class = "alert-danger";
    }
}

// Task 3: Vehicle Management Form Handling
if (isset($_POST['add_vehicle'])) {
    $chassis = trim($_POST['chassis_number']);
    $company = trim($_POST['manufacture_company']);
    $year = intval($_POST['manufacture_year']);
    $price = floatval($_POST['price']);
    $model = trim($_POST['model_name']);

    $stmt = $conn->prepare("INSERT INTO vehicles (chassis_number, manufacture_company, manufacture_year, price, model_name) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $chassis, $company, $year, $price, $model);
    if ($stmt->execute()) {
        $feedback = "Vehicle successfully recorded."; $feedback_class = "alert-success";
    } else {
        $feedback = "Error adding vehicle. Check if Chassis number is unique."; $feedback_class = "alert-danger";
    }
}

// Task 4: Assignment Linkage handling
if (isset($_POST['link_vehicle'])) {
    $client_id = intval($_POST['client_id']);
    $vehicle_id = intval($_POST['vehicle_id']);
    $plate = trim($_POST['plate_number']);

    $stmt = $conn->prepare("INSERT INTO assignments (client_id, vehicle_id, plate_number) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $client_id, $vehicle_id, $plate);
    if ($stmt->execute()) {
        $feedback = "Vehicle linked to client with Plate: $plate."; $feedback_class = "alert-success";
    } else {
        $feedback = "Failed to assign. Custom license plate number must be unique."; $feedback_class = "alert-danger";
    }
}

// Pagination setup for Linkage Records Display
$limit = 5; 
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Fetch assignments with join queries
$count_query = "SELECT COUNT(*) as total FROM assignments";
$count_res = $conn->query($count_query)->fetch_assoc();
$total_records = $count_res['total'];
$total_pages = ceil($total_records / $limit);

$records_query = "SELECT a.plate_number, a.assigned_at, c.names as client_name, c.telephone, v.model_name, v.chassis_number, v.price 
                  FROM assignments a
                  JOIN clients c ON a.client_id = c.id
                  JOIN vehicles v ON a.vehicle_id = v.id 
                  ORDER BY a.id DESC LIMIT ? OFFSET ?";
$stmt_rec = $conn->prepare($records_query);
$stmt_rec->bind_param("ii", $limit, $offset);
$stmt_rec->execute();
$records = $stmt_rec->get_result();

// Dropdowns lookups
$all_clients = $conn->query("SELECT id, names FROM clients");
$all_vehicles = $conn->query("SELECT id, model_name, chassis_number FROM vehicles WHERE id NOT IN (SELECT vehicle_id FROM assignments)");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MAGERWA - Dashboard System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="#">Magerwa Track</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3">Welcome, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Log out</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <?php if($feedback): ?>
        <div class="alert <?= $feedback_class ?> alert-dismissible fade show" role="alert">
            <?= $feedback ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3"><h5 class="mb-0 fw-bold">Register Client</h5></div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <input type="hidden" name="add_client" value="1">
                        <div class="mb-3"><label class="form-label">Full Names</label><input type="text" name="names" class="form-control form-control-sm" required></div>
                        <div class="mb-3"><label class="form-label">National ID</label><input type="text" name="national_id" class="form-control form-control-sm" required></div>
                        <div class="mb-3"><label class="form-label">Telephone</label><input type="text" name="telephone" class="form-control form-control-sm" required></div>
                        <div class="mb-3"><label class="form-label">Home Address</label><textarea name="address" rows="2" class="form-control form-control-sm" required></textarea></div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold shadow-sm">Save Client</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-success text-white py-3"><h5 class="mb-0 fw-bold">Register Vehicle</h5></div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <input type="hidden" name="add_vehicle" value="1">
                        <div class="mb-2"><label class="form-label">Chassis Number</label><input type="text" name="chassis_number" class="form-control form-control-sm" required></div>
                        <div class="mb-2"><label class="form-label">Manufacturer Company</label><input type="text" name="manufacture_company" class="form-control form-control-sm" required></div>
                        <div class="mb-2"><label class="form-label">Manufacture Year</label><input type="number" name="manufacture_year" min="1900" max="2027" class="form-control form-control-sm" required></div>
                        <div class="mb-2"><label class="form-label">Price (USD)</label><input type="number" step="0.01" name="price" class="form-control form-control-sm" required></div>
                        <div class="mb-2"><label class="form-label">Model Name</label><input type="text" name="model_name" class="form-control form-control-sm" required></div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold shadow-sm">Save Vehicle</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-warning text-dark py-3"><h5 class="mb-0 fw-bold">Link Vehicle to Client</h5></div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <input type="hidden" name="link_vehicle" value="1">
                        <div class="mb-3">
                            <label class="form-label">Select Registered Client</label>
                            <select name="client_id" class="form-select form-select-sm" required>
                                <option value="">-- Choose Client --</option>
                                <?php while($row = $all_clients->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['names']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Unassigned Vehicle</label>
                            <select name="vehicle_id" class="form-select form-select-sm" required>
                                <option value="">-- Choose Vehicle --</option>
                                <?php while($row = $all_vehicles->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['model_name']) ?> (<?= htmlspecialchars($row['chassis_number']) ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3"><label class="form-label">Assign Unique Plate Number</label><input type="text" name="plate_number" placeholder="e.g., RAC 123 A" class="form-control form-control-sm" required></div>
                        <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold shadow-sm text-dark">Confirm Linkage</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white py-3"><h5 class="mb-0 fw-bold">System Tracking Inventory Ledger</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Custom Plate</th>
                            <th>Owner Client</th>
                            <th>Telephone</th>
                            <th>Vehicle Variant Model</th>
                            <th>Chassis Identification</th>
                            <th>Declared Cost</th>
                            <th class="pe-4">Registration Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($records->num_rows > 0): ?>
                            <?php while($row = $records->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4"><span class="badge bg-secondary p-2 font-monospace fs-6 text-uppercase"><?= htmlspecialchars($row['plate_number']) ?></span></td>
                                    <td class="fw-bold text-secondary"><?= htmlspecialchars($row['client_name']) ?></td>
                                    <td><?= htmlspecialchars($row['telephone']) ?></td>
                                    <td><?= htmlspecialchars($row['model_name']) ?></td>
                                    <td class="small font-monospace"><?= htmlspecialchars($row['chassis_number']) ?></td>
                                    <td class="text-success fw-semibold">$<?= number_format($row['price'], 2) ?></td>
                                    <td class="text-muted small pe-4"><?= date("d M Y, h:i A", strtotime($row['assigned_at'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">No historical custom plate links generated in storage yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if($total_pages > 1): ?>
            <div class="card-footer bg-white py-3 d-flex justify-content-center">
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= ($page <= 1)? 'disabled' : '' ?>"><a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a></li>
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($page == $i)? 'active' : '' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($page >= $total_pages)? 'disabled' : '' ?>"><a class="page-link" href="?page=<?= $page + 1 ?>">Next</a></li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>