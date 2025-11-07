<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .role-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .role-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .role-badge {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
        }
        .permission-group {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .permission-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .permission-item:last-child {
            border-bottom: none;
        }
        .module-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 15px;
            border-radius: 8px 8px 0 0;
            font-weight: bold;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="/admin">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/users">
                                <i class="fas fa-users me-2"></i>Kullanıcılar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/products">
                                <i class="fas fa-box me-2"></i>Ürünler
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/orders">
                                <i class="fas fa-shopping-cart me-2"></i>Siparişler
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/vendors">
                                <i class="fas fa-store me-2"></i>Satıcılar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/vets">
                                <i class="fas fa-user-md me-2"></i>Veterinerler
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/admin/roles">
                                <i class="fas fa-shield-alt me-2"></i>Roller
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/audit-logs">
                                <i class="fas fa-history me-2"></i>Denetim Kayıtları
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-shield-alt me-2"></i>
                        <?= htmlspecialchars($title) ?>
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="/admin/roles/create" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Yeni Rol
                        </a>
                    </div>
                </div>

                <?php if (isset($_SESSION['flash'])): ?>
                    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['flash']); ?>
                <?php endif; ?>

                <!-- Roles Grid -->
                <div class="row">
                    <?php foreach ($roles as $role): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card role-card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <i class="fas fa-user-shield me-2"></i>
                                        <?= htmlspecialchars($role['display_name']) ?>
                                    </h6>
                                    <span class="role-badge bg-primary text-white">
                                        <?= htmlspecialchars($role['name']) ?>
                                    </span>
                                </div>
                                <div class="card-body">
                                    <p class="card-text text-muted small">
                                        <?= htmlspecialchars($role['description'] ?? 'Açıklama yok') ?>
                                    </p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-users me-1"></i>
                                            <?= $role['user_count'] ?> kullanıcı
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('d.m.Y', strtotime($role['created_at'])) ?>
                                        </small>
                                    </div>

                                    <!-- Role Permissions Preview -->
                                    <div class="permission-group">
                                        <h6 class="module-header">İzinler</h6>
                                        <div class="permission-item">
                                            <small class="text-muted">
                                                <?php
                                                $db = \Core\Database::getInstance();
                                                $permissionCount = count($db->fetchAll("
                                                    SELECT p.name FROM permissions p
                                                    INNER JOIN role_permissions rp ON p.id = rp.permission_id
                                                    WHERE rp.role_id = ?
                                                ", [$role['id']]));
                                                echo $permissionCount . ' izin';
                                                ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group w-100" role="group">
                                        <a href="/admin/roles/<?= $role['id'] ?>/edit" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i>Düzenle
                                        </a>
                                        <?php if (!in_array($role['name'], ['super_admin', 'admin'])): ?>
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteRole(<?= $role['id'] ?>, '<?= htmlspecialchars($role['display_name']) ?>')">
                                                <i class="fas fa-trash me-1"></i>Sil
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($roles)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Henüz rol bulunmuyor</h4>
                        <p class="text-muted">İlk rolünüzü oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="/admin/roles/create" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>İlk Rolü Oluştur
                        </a>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                        Rol Sil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong id="roleName"></strong> rolünü silmek istediğinizden emin misiniz?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Dikkat!</strong> Bu işlem geri alınamaz. Rol silindiğinde, bu role sahip kullanıcıların izinleri de kaldırılacaktır.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Sil
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteRole(roleId, roleName) {
            document.getElementById('roleName').textContent = roleName;
            document.getElementById('deleteForm').action = '/admin/roles/' + roleId;
            
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
</body>
</html>
