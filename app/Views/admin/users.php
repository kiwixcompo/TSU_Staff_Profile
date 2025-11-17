<?php
// Load URL helper
if (!function_exists('url')) {
    require_once __DIR__ . '/../../Helpers/UrlHelper.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - Admin Panel</title>
    <link rel="icon" type="image/png" href="<?= asset('assets/images/tsu-logo.png') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-sidebar {
            background: #2c3e50;
            min-height: 100vh;
            padding-top: 2rem;
        }
        .admin-sidebar .nav-link {
            color: #ecf0f1;
            padding: 1rem 1.5rem;
            border-radius: 0;
            margin-bottom: 0.5rem;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: #34495e;
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="admin-sidebar">
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="fas fa-shield-alt me-2"></i>Admin Panel
                        </h4>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link" href="<?= url('/admin/dashboard') ?>">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a class="nav-link active" href="<?= url('/admin/users') ?>">
                            <i class="fas fa-users me-2"></i>Users Management
                        </a>
                        <a class="nav-link" href="<?= url('/admin/publications') ?>">
                            <i class="fas fa-book me-2"></i>Publications
                        </a>
                        <a class="nav-link" href="<?= url('/admin/analytics') ?>">
                            <i class="fas fa-chart-line me-2"></i>Analytics
                        </a>
                        <a class="nav-link" href="<?= url('/admin/activity-logs') ?>">
                            <i class="fas fa-history me-2"></i>Activity Logs
                        </a>
                        <a class="nav-link" href="<?= url('/admin/faculties-departments') ?>">
                            <i class="fas fa-building me-2"></i>Faculties & Departments
                        </a>
                        <a class="nav-link" href="<?= url('/admin/settings') ?>">
                            <i class="fas fa-cog me-2"></i>System Settings
                        </a>
                        <hr class="text-white">
                        <a class="nav-link" href="<?= url('/logout') ?>">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <h1 class="h3 mb-4">
                        <i class="fas fa-users me-2"></i>Users Management
                    </h1>

                    <!-- Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3 class="text-primary"><?= $total_users ?? 0 ?></h3>
                                    <p class="mb-0">Total Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3 class="text-success"><?= count(array_filter($users ?? [], fn($u) => $u['account_status'] === 'active')) ?></h3>
                                    <p class="mb-0">Active Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3 class="text-warning"><?= count(array_filter($users ?? [], fn($u) => $u['account_status'] === 'pending')) ?></h3>
                                    <p class="mb-0">Pending Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3 class="text-danger"><?= count(array_filter($users ?? [], fn($u) => !$u['email_verified'])) ?></h3>
                                    <p class="mb-0">Unverified Emails</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters and Bulk Actions -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-end">
                                <div class="col-md-2">
                                    <label class="form-label">Filter by Status</label>
                                    <select class="form-select" id="filterStatus">
                                        <option value="">All Statuses</option>
                                        <option value="active">Active</option>
                                        <option value="pending">Pending</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Email Verification</label>
                                    <select class="form-select" id="filterVerification">
                                        <option value="">All</option>
                                        <option value="verified">Verified</option>
                                        <option value="unverified">Unverified</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Filter by Faculty</label>
                                    <select class="form-select" id="filterFaculty">
                                        <option value="">All Faculties</option>
                                        <?php
                                        $faculties = array_unique(array_column($users ?? [], 'faculty'));
                                        sort($faculties);
                                        foreach ($faculties as $faculty):
                                            if ($faculty):
                                        ?>
                                            <option value="<?= htmlspecialchars($faculty) ?>"><?= htmlspecialchars($faculty) ?></option>
                                        <?php
                                            endif;
                                        endforeach;
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Registered Date</label>
                                    <select class="form-select" id="filterDate">
                                        <option value="">All Time</option>
                                        <option value="today">Today</option>
                                        <option value="week">Last 7 Days</option>
                                        <option value="month">Last 30 Days</option>
                                        <option value="3months">Last 3 Months</option>
                                        <option value="6months">Last 6 Months</option>
                                        <option value="year">Last Year</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary w-100" onclick="applyFilters()">
                                        <i class="fas fa-filter me-2"></i>Apply
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button class="btn btn-info" onclick="bulkVerify()" id="bulkVerifyBtn" disabled>
                                            <i class="fas fa-envelope-circle-check me-2"></i>Verify Selected
                                        </button>
                                        <button class="btn btn-success" onclick="bulkActivate()" id="bulkActivateBtn" disabled>
                                            <i class="fas fa-check me-2"></i>Activate Selected
                                        </button>
                                        <button class="btn btn-warning" onclick="bulkSuspend()" id="bulkSuspendBtn" disabled>
                                            <i class="fas fa-ban me-2"></i>Suspend Selected
                                        </button>
                                        <button class="btn btn-danger" onclick="bulkDelete()" id="bulkDeleteBtn" disabled>
                                            <i class="fas fa-trash me-2"></i>Delete Selected
                                        </button>
                                        <span class="badge bg-secondary align-self-center ms-2 fs-6">
                                            <span id="selectedCount">0</span> selected
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                            </th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Faculty</th>
                                            <th>Department</th>
                                            <th>Status</th>
                                            <th>Email Verified</th>
                                            <th>Registered</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($users)): ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">No users found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($users as $user): ?>
                                                <tr class="user-row" 
                                                    data-status="<?= $user['account_status'] ?>" 
                                                    data-verified="<?= $user['email_verified'] ? 'verified' : 'unverified' ?>"
                                                    data-faculty="<?= htmlspecialchars($user['faculty'] ?? '') ?>" 
                                                    data-date="<?= $user['created_at'] ?>">
                                                    <td>
                                                        <input type="checkbox" class="user-checkbox" value="<?= $user['id'] ?>" onchange="updateBulkButtons()">
                                                    </td>
                                                    <td>
                                                        <?= htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'No Name' ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                                    <td><?= htmlspecialchars($user['faculty'] ?? 'N/A') ?></td>
                                                    <td><?= htmlspecialchars($user['department'] ?? 'N/A') ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= $user['account_status'] === 'active' ? 'success' : ($user['account_status'] === 'pending' ? 'warning' : 'danger') ?>">
                                                            <?= ucfirst($user['account_status']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($user['email_verified']): ?>
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check-circle"></i> Verified
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">
                                                                <i class="fas fa-times-circle"></i> Unverified
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <?php if (!$user['email_verified']): ?>
                                                                <button class="btn btn-info" onclick="verifyUser(<?= $user['id'] ?>)" title="Verify Email">
                                                                    <i class="fas fa-envelope-circle-check"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <?php if ($user['account_status'] === 'pending'): ?>
                                                                <button class="btn btn-success" onclick="activateUser(<?= $user['id'] ?>)" title="Activate">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            <?php elseif ($user['account_status'] === 'active'): ?>
                                                                <button class="btn btn-warning" onclick="suspendUser(<?= $user['id'] ?>)" title="Suspend">
                                                                    <i class="fas fa-ban"></i>
                                                                </button>
                                                            <?php elseif ($user['account_status'] === 'suspended'): ?>
                                                                <button class="btn btn-info" onclick="reinstateUser(<?= $user['id'] ?>)" title="Reinstate">
                                                                    <i class="fas fa-undo"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <button class="btn btn-danger" onclick="deleteUser(<?= $user['id'] ?>)" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php if (($total_pages ?? 1) > 1): ?>
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <li class="page-item <?= $i === ($current_page ?? 1) ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateBulkButtons();
        }

        function updateBulkButtons() {
            const checkboxes = document.querySelectorAll('.user-checkbox:checked');
            const count = checkboxes.length;
            document.getElementById('selectedCount').textContent = count;
            document.getElementById('bulkDeleteBtn').disabled = count === 0;
            document.getElementById('bulkSuspendBtn').disabled = count === 0;
            document.getElementById('bulkActivateBtn').disabled = count === 0;
            document.getElementById('bulkVerifyBtn').disabled = count === 0;
        }

        function getSelectedUserIds() {
            const checkboxes = document.querySelectorAll('.user-checkbox:checked');
            return Array.from(checkboxes).map(cb => cb.value);
        }

        function applyFilters() {
            const status = document.getElementById('filterStatus').value;
            const verification = document.getElementById('filterVerification').value;
            const faculty = document.getElementById('filterFaculty').value;
            const dateFilter = document.getElementById('filterDate').value;
            
            const rows = document.querySelectorAll('.user-row');
            
            rows.forEach(row => {
                let show = true;
                
                // Status filter
                if (status && row.dataset.status !== status) {
                    show = false;
                }
                
                // Verification filter
                if (verification && row.dataset.verified !== verification) {
                    show = false;
                }
                
                // Faculty filter
                if (faculty && row.dataset.faculty !== faculty) {
                    show = false;
                }
                
                // Date filter
                if (dateFilter) {
                    const rowDate = new Date(row.dataset.date);
                    const now = new Date();
                    let cutoffDate = new Date();
                    
                    switch(dateFilter) {
                        case 'today':
                            cutoffDate.setHours(0, 0, 0, 0);
                            break;
                        case 'week':
                            cutoffDate.setDate(now.getDate() - 7);
                            break;
                        case 'month':
                            cutoffDate.setDate(now.getDate() - 30);
                            break;
                        case '3months':
                            cutoffDate.setMonth(now.getMonth() - 3);
                            break;
                        case '6months':
                            cutoffDate.setMonth(now.getMonth() - 6);
                            break;
                        case 'year':
                            cutoffDate.setFullYear(now.getFullYear() - 1);
                            break;
                    }
                    
                    if (rowDate < cutoffDate) {
                        show = false;
                    }
                }
                
                row.style.display = show ? '' : 'none';
            });
        }

        async function deleteUser(userId) {
            if (!confirm('Are you sure you want to delete this user? This action cannot be undone and will remove all associated data.')) return;
            
            try {
                const response = await fetch('<?= url('/admin/delete-user') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? 'User deleted successfully!' : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function bulkDelete() {
            const userIds = getSelectedUserIds();
            if (userIds.length === 0) return;
            
            if (!confirm(`Are you sure you want to delete ${userIds.length} user(s)? This action cannot be undone and will remove all associated data.`)) return;
            
            try {
                const response = await fetch('<?= url('/admin/bulk-delete-users') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_ids: userIds, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? `${result.deleted_count} user(s) deleted successfully!` : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function bulkSuspend() {
            const userIds = getSelectedUserIds();
            if (userIds.length === 0) return;
            
            const reason = prompt(`Reason for suspending ${userIds.length} user(s):`);
            if (!reason) return;
            
            try {
                const response = await fetch('<?= url('/admin/bulk-suspend-users') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_ids: userIds, reason: reason, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? `${result.suspended_count} user(s) suspended successfully!` : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function bulkActivate() {
            const userIds = getSelectedUserIds();
            if (userIds.length === 0) return;
            
            if (!confirm(`Activate ${userIds.length} user(s)?`)) return;
            
            try {
                const response = await fetch('<?= url('/admin/bulk-activate-users') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_ids: userIds, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? `${result.activated_count} user(s) activated successfully!` : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function activateUser(userId) {
            if (!confirm('Activate this user?')) return;
            
            try {
                const response = await fetch('<?= url('/admin/activate-user') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? 'User activated!' : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function suspendUser(userId) {
            const reason = prompt('Reason for suspension:');
            if (!reason) return;
            
            try {
                const response = await fetch('<?= url('/admin/suspend-user') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, reason: reason, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? 'User suspended!' : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function reinstateUser(userId) {
            if (!confirm('Reinstate this user and restore their access?')) return;
            
            try {
                const response = await fetch('<?= url('/admin/reinstate-user') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? 'User reinstated!' : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function verifyUser(userId) {
            if (!confirm('Manually verify this user\'s email? This will grant them access without email verification.')) return;
            
            try {
                const response = await fetch('<?= url('/admin/verify-user') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? 'User email verified successfully!' : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }

        async function bulkVerify() {
            const userIds = getSelectedUserIds();
            if (userIds.length === 0) return;
            
            if (!confirm(`Manually verify ${userIds.length} user(s)? This will grant them access without email verification.`)) return;
            
            try {
                const response = await fetch('<?= url('/admin/bulk-verify-users') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_ids: userIds, csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>' })
                });
                
                const result = await response.json();
                alert(result.success ? `${result.verified_count} user(s) verified successfully!` : result.error);
                if (result.success) location.reload();
            } catch (error) {
                alert('Error: ' + error.message);
            }
        }
    </script>
</body>
</html>