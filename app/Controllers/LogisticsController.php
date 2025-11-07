<?php

namespace App\Controllers;

use Core\Database;
use Core\Auth;

class LogisticsController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        // Get logistics overview data with error handling
        $overview = $this->getLogisticsOverview($userId);
        $recentShipments = [];
        $lowStockItems = [];
        $supplierPerformance = [];
        $warehouseStatus = [];
        
        try {
            $recentShipments = $this->getRecentShipments($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $lowStockItems = $this->getLowStockItems($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $supplierPerformance = $this->getSupplierPerformance($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $warehouseStatus = $this->getWarehouseStatus($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        $this->render('vendor/logistics', [
            'title' => 'Lojistik ve Tedarik Zinciri',
            'vendor' => $vendor,
            'logistics' => $overview,
            'overview' => $overview,
            'recentShipments' => $recentShipments,
            'lowStockItems' => $lowStockItems,
            'supplierPerformance' => $supplierPerformance,
            'warehouseStatus' => $warehouseStatus
        ]);
    }

    public function shipping()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $shipments = $this->getAllShipments($userId);
            $shippingMethods = $this->getShippingMethods($userId);
            $shippingRates = $this->getShippingRates($userId);
        } catch (\Exception $e) {
            $shipments = [];
            $shippingMethods = [];
            $shippingRates = [];
        }
        
        $this->render('vendor/shipping', [
            'title' => 'Kargo Yönetimi',
            'vendor' => $vendor,
            'shipments' => $shipments,
            'shippingMethods' => $shippingMethods,
            'shippingRates' => $shippingRates
        ]);
    }

    public function createShipment()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $orders = $this->getPendingOrders($userId);
            $shippingMethods = $this->getShippingMethods($userId);
            $warehouses = $this->getWarehouses($userId);
        } catch (\Exception $e) {
            $orders = [];
            $shippingMethods = [];
            $warehouses = [];
        }
        
        $this->render('vendor/create-shipment', [
            'title' => 'Yeni Kargo Oluştur',
            'vendor' => $vendor,
            'orders' => $orders,
            'shippingMethods' => $shippingMethods,
            'warehouses' => $warehouses
        ]);
    }

    public function storeShipment()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $userId = Auth::id();
        $orderId = $_POST['order_id'] ?? null;
        $shippingMethodId = $_POST['shipping_method_id'] ?? null;
        $warehouseId = $_POST['warehouse_id'] ?? null;
        $trackingNumber = $_POST['tracking_number'] ?? null;
        $estimatedDelivery = $_POST['estimated_delivery'] ?? null;
        $notes = $_POST['notes'] ?? '';
        
        if (!$orderId || !$shippingMethodId || !$warehouseId) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/logistics/shipping/create');
            return;
        }
        
        try {
            // Create shipment
            $shipmentId = $db->execute("
                INSERT INTO shipments (
                    order_id, vendor_id, shipping_method_id, warehouse_id,
                    tracking_number, estimated_delivery, notes, status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', datetime('now'))
            ", [$orderId, $userId, $shippingMethodId, $warehouseId, $trackingNumber, $estimatedDelivery, $notes]);
            
            // Update order status
            $db->execute("UPDATE orders SET status = 'shipped' WHERE id = ?", [$orderId]);
            
            $this->flash('success', 'Kargo başarıyla oluşturuldu.');
            $this->redirect('/vendor/logistics/shipping');
            
        } catch (Exception $e) {
            $this->flash('error', 'Kargo oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/logistics/shipping/create');
        }
    }

    public function updateShipmentStatus()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $shipmentId = $_POST['shipment_id'] ?? null;
        $status = $_POST['status'] ?? null;
        $notes = $_POST['notes'] ?? '';
        
        if (!$shipmentId || !$status) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/logistics/shipping');
            return;
        }
        
        try {
            $db->execute("
                UPDATE shipments 
                SET status = ?, notes = ?, updated_at = datetime('now')
                WHERE id = ? AND vendor_id = ?
            ", [$status, $notes, $shipmentId, Auth::id()]);
            
            $this->flash('success', 'Kargo durumu güncellendi.');
            $this->redirect('/vendor/logistics/shipping');
            
        } catch (Exception $e) {
            $this->flash('error', 'Kargo durumu güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/logistics/shipping');
        }
    }

    public function inventory()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $inventory = $this->getInventory($userId);
            $lowStockAlerts = $this->getLowStockAlerts($userId);
            $inventoryMovements = $this->getInventoryMovements($userId);
            $warehouses = $this->getWarehouses($userId);
        } catch (\Exception $e) {
            $inventory = [];
            $lowStockAlerts = [];
            $inventoryMovements = [];
            $warehouses = [];
        }
        
        $this->render('vendor/inventory', [
            'title' => 'Stok Yönetimi',
            'vendor' => $vendor,
            'inventory' => $inventory,
            'lowStockAlerts' => $lowStockAlerts,
            'inventoryMovements' => $inventoryMovements,
            'warehouses' => $warehouses
        ]);
    }

    public function updateInventory()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $productId = $_POST['product_id'] ?? null;
        $warehouseId = $_POST['warehouse_id'] ?? null;
        $quantity = $_POST['quantity'] ?? null;
        $movementType = $_POST['movement_type'] ?? null;
        $notes = $_POST['notes'] ?? '';
        
        if (!$productId || !$warehouseId || !$quantity || !$movementType) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/logistics/inventory');
            return;
        }
        
        try {
            // Update inventory
            $currentStock = $db->fetch("
                SELECT quantity FROM inventory 
                WHERE product_id = ? AND warehouse_id = ?
            ", [$productId, $warehouseId]);
            
            if ($currentStock) {
                $newQuantity = $currentStock['quantity'] + ($movementType === 'in' ? $quantity : -$quantity);
                $db->execute("
                    UPDATE inventory 
                    SET quantity = ?, updated_at = datetime('now')
                    WHERE product_id = ? AND warehouse_id = ?
                ", [$newQuantity, $productId, $warehouseId]);
            } else {
                $newQuantity = $movementType === 'in' ? $quantity : -$quantity;
                $db->execute("
                    INSERT INTO inventory (product_id, warehouse_id, quantity, created_at)
                    VALUES (?, ?, ?, datetime('now'))
                ", [$productId, $warehouseId, $newQuantity]);
            }
            
            // Record movement
            $db->execute("
                INSERT INTO inventory_movements (
                    product_id, warehouse_id, movement_type, quantity, notes, created_at
                ) VALUES (?, ?, ?, ?, ?, datetime('now'))
            ", [$productId, $warehouseId, $movementType, $quantity, $notes]);
            
            $this->flash('success', 'Stok güncellendi.');
            $this->redirect('/vendor/logistics/inventory');
            
        } catch (Exception $e) {
            $this->flash('error', 'Stok güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/logistics/inventory');
        }
    }

    public function suppliers()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $suppliers = $this->getSuppliers($userId);
            $supplierPerformance = $this->getSupplierPerformance($userId);
            $supplierOrders = $this->getSupplierOrders($userId);
        } catch (\Exception $e) {
            $suppliers = [];
            $supplierPerformance = [];
            $supplierOrders = [];
        }
        
        $this->render('vendor/suppliers', [
            'title' => 'Tedarikçi Yönetimi',
            'vendor' => $vendor,
            'suppliers' => $suppliers,
            'supplierPerformance' => $supplierPerformance,
            'supplierOrders' => $supplierOrders
        ]);
    }

    public function createSupplier()
    {
        $vendor = Auth::user();
        
        $this->render('vendor/create-supplier', [
            'title' => 'Yeni Tedarikçi Ekle',
            'vendor' => $vendor
        ]);
    }

    public function storeSupplier()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $userId = Auth::id();
        $name = $_POST['name'] ?? '';
        $contactPerson = $_POST['contact_person'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $paymentTerms = $_POST['payment_terms'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        if (!$name || !$email) {
            $this->flash('error', 'Ad ve e-posta alanları zorunludur.');
            $this->redirect('/vendor/logistics/suppliers/create');
            return;
        }
        
        try {
            $db->execute("
                INSERT INTO suppliers (
                    vendor_id, name, contact_person, email, phone, address,
                    payment_terms, notes, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [$userId, $name, $contactPerson, $email, $phone, $address, $paymentTerms, $notes]);
            
            $this->flash('success', 'Tedarikçi başarıyla eklendi.');
            $this->redirect('/vendor/logistics/suppliers');
            
        } catch (Exception $e) {
            $this->flash('error', 'Tedarikçi eklenirken bir hata oluştu.');
            $this->redirect('/vendor/logistics/suppliers/create');
        }
    }

    public function editSupplier()
    {
        $userId = Auth::id();
        $supplierId = $_GET['id'] ?? null;
        
        if (!$supplierId) {
            $this->flash('error', 'Tedarikçi ID\'si eksik.');
            $this->redirect('/vendor/logistics/suppliers');
            return;
        }
        
        $supplier = $this->getSupplierById($supplierId, $userId);
        
        if (!$supplier) {
            $this->flash('error', 'Tedarikçi bulunamadı.');
            $this->redirect('/vendor/logistics/suppliers');
            return;
        }
        
        $this->render('vendor/logistics-supplier-edit', [
            'title' => 'Tedarikçi Düzenle',
            'supplier' => $supplier
        ]);
    }

    public function updateSupplier()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $supplierId = $_POST['supplier_id'] ?? null;
        $name = $_POST['name'] ?? '';
        $contactPerson = $_POST['contact_person'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $paymentTerms = $_POST['payment_terms'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        if (!$supplierId || !$name || !$email) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/logistics/suppliers');
            return;
        }
        
        try {
            $db->execute("
                UPDATE suppliers 
                SET name = ?, contact_person = ?, email = ?, phone = ?, 
                    address = ?, payment_terms = ?, notes = ?, updated_at = datetime('now')
                WHERE id = ? AND vendor_id = ?
            ", [$name, $contactPerson, $email, $phone, $address, $paymentTerms, $notes, $supplierId, Auth::id()]);
            
            $this->flash('success', 'Tedarikçi bilgileri güncellendi.');
            $this->redirect('/vendor/logistics/suppliers');
            
        } catch (Exception $e) {
            $this->flash('error', 'Tedarikçi güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/logistics/suppliers');
        }
    }

    public function warehouses()
    {
        $userId = Auth::id();
        
        $warehouses = $this->getWarehouses($userId);
        $warehouseCapacity = $this->getWarehouseCapacity($userId);
        $warehouseUtilization = $this->getWarehouseUtilization($userId);
        
        $this->render('vendor/logistics-warehouses', [
            'title' => 'Depo Yönetimi',
            'warehouses' => $warehouses,
            'warehouseCapacity' => $warehouseCapacity,
            'warehouseUtilization' => $warehouseUtilization
        ]);
    }

    public function createWarehouse()
    {
        $this->render('vendor/logistics-warehouse-create', [
            'title' => 'Yeni Depo Ekle'
        ]);
    }

    public function storeWarehouse()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $userId = Auth::id();
        $name = $_POST['name'] ?? '';
        $address = $_POST['address'] ?? '';
        $capacity = $_POST['capacity'] ?? 0;
        $manager = $_POST['manager'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        if (!$name || !$address) {
            $this->flash('error', 'Ad ve adres alanları zorunludur.');
            $this->redirect('/vendor/logistics/warehouses/create');
            return;
        }
        
        try {
            $db->execute("
                INSERT INTO warehouses (
                    vendor_id, name, address, capacity, manager, phone, notes, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [$userId, $name, $address, $capacity, $manager, $phone, $notes]);
            
            $this->flash('success', 'Depo başarıyla eklendi.');
            $this->redirect('/vendor/logistics/warehouses');
            
        } catch (Exception $e) {
            $this->flash('error', 'Depo eklenirken bir hata oluştu.');
            $this->redirect('/vendor/logistics/warehouses/create');
        }
    }

    public function analytics()
    {
        $userId = Auth::id();
        
        $shippingAnalytics = $this->getShippingAnalytics($userId);
        $inventoryAnalytics = $this->getInventoryAnalytics($userId);
        $supplierAnalytics = $this->getSupplierAnalytics($userId);
        $costOptimization = $this->getCostOptimization($userId);
        
        $this->render('vendor/logistics-analytics', [
            'title' => 'Lojistik Analitikleri',
            'shippingAnalytics' => $shippingAnalytics,
            'inventoryAnalytics' => $inventoryAnalytics,
            'supplierAnalytics' => $supplierAnalytics,
            'costOptimization' => $costOptimization
        ]);
    }

    // Private helper methods
    private function getLogisticsOverview($userId)
    {
        $db = Database::getInstance();
        
        try {
            $overview = $db->fetch("
                SELECT 
                    (SELECT COUNT(*) FROM shipments WHERE vendor_id = ?) as total_shipments,
                    (SELECT COUNT(*) FROM shipments WHERE vendor_id = ? AND status = 'delivered') as delivered_shipments,
                    (SELECT COUNT(*) FROM inventory i JOIN products p ON i.product_id = p.id WHERE p.vendor_id = ?) as total_products,
                    (SELECT COUNT(*) FROM suppliers WHERE vendor_id = ?) as total_suppliers,
                    (SELECT COUNT(*) FROM warehouses WHERE vendor_id = ?) as total_warehouses
            ", [$userId, $userId, $userId, $userId, $userId]);
            
            return $overview ?: [
                'total_shipments' => 0,
                'delivered_shipments' => 0,
                'total_products' => 0,
                'total_suppliers' => 0,
                'total_warehouses' => 0
            ];
        } catch (\Exception $e) {
            return [
                'total_shipments' => 0,
                'delivered_shipments' => 0,
                'total_products' => 0,
                'total_suppliers' => 0,
                'total_warehouses' => 0
            ];
        }
    }

    private function getRecentShipments($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
            SELECT s.*, o.order_number, sm.name as shipping_method_name
            FROM shipments s
            JOIN orders o ON s.order_id = o.id
            JOIN shipping_methods sm ON s.shipping_method_id = sm.id
            WHERE s.vendor_id = ?
            ORDER BY s.created_at DESC
            LIMIT 10
        ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getLowStockItems($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT i.*, p.title as product_name, w.name as warehouse_name
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            JOIN warehouses w ON i.warehouse_id = w.id
            WHERE p.vendor_id = ? AND i.quantity < 10
            ORDER BY i.quantity ASC
            LIMIT 10
        ", [$userId]);
    }

    private function getSupplierPerformance($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                s.*,
                COUNT(so.id) as total_orders,
                AVG(so.delivery_time) as avg_delivery_time,
                AVG(so.quality_rating) as avg_quality_rating
            FROM suppliers s
            LEFT JOIN supplier_orders so ON s.id = so.supplier_id
            WHERE s.vendor_id = ?
            GROUP BY s.id
            ORDER BY avg_quality_rating DESC
            LIMIT 5
        ", [$userId]);
    }

    private function getWarehouseStatus($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                w.*,
                COALESCE(SUM(i.quantity), 0) as current_stock,
                (w.capacity - COALESCE(SUM(i.quantity), 0)) as available_capacity
            FROM warehouses w
            LEFT JOIN inventory i ON w.id = i.warehouse_id
            WHERE w.vendor_id = ?
            GROUP BY w.id
            ORDER BY w.name
        ", [$userId]);
    }

    private function getAllShipments($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT s.*, o.order_number, sm.name as shipping_method_name, w.name as warehouse_name
                FROM shipments s
                JOIN orders o ON s.order_id = o.id
                JOIN shipping_methods sm ON s.shipping_method_id = sm.id
                JOIN warehouses w ON s.warehouse_id = w.id
                WHERE s.vendor_id = ?
                ORDER BY s.created_at DESC
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getShippingMethods($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM shipping_methods WHERE vendor_id = ? ORDER BY name
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getShippingRates($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM shipping_rates WHERE vendor_id = ? ORDER BY weight_min
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getPendingOrders($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT DISTINCT o.*, u.name as customer_name
                FROM orders o
                JOIN users u ON o.user_id = u.id
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                WHERE p.vendor_id = ? AND o.status IN ('pending', 'processing', 'confirmed')
                ORDER BY o.created_at ASC
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getWarehouses($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM warehouses WHERE vendor_id = ? ORDER BY name
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getInventory($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT i.*, p.title as product_name, w.name as warehouse_name
                FROM inventory i
                JOIN products p ON i.product_id = p.id
                JOIN warehouses w ON i.warehouse_id = w.id
                WHERE p.vendor_id = ?
            ORDER BY p.title, w.name
        ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getLowStockAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT i.*, p.name as product_name, w.name as warehouse_name
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            JOIN warehouses w ON i.warehouse_id = w.id
            WHERE p.vendor_id = ? AND i.quantity < p.min_stock_level
            ORDER BY i.quantity ASC
        ", [$userId]);
    }

    private function getInventoryMovements($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT im.*, p.name as product_name, w.name as warehouse_name
            FROM inventory_movements im
            JOIN products p ON im.product_id = p.id
            JOIN warehouses w ON im.warehouse_id = w.id
            WHERE p.vendor_id = ?
            ORDER BY im.created_at DESC
            LIMIT 50
        ", [$userId]);
    }

    private function getSuppliers($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM suppliers WHERE vendor_id = ? ORDER BY name
        ", [$userId]);
    }

    private function getSupplierOrders($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT so.*, s.name as supplier_name
            FROM supplier_orders so
            JOIN suppliers s ON so.supplier_id = s.id
            WHERE s.vendor_id = ?
            ORDER BY so.created_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getSupplierById($supplierId, $userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM suppliers WHERE id = ? AND vendor_id = ?
        ", [$supplierId, $userId]);
    }

    private function getWarehouseCapacity($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                w.*,
                COALESCE(SUM(i.quantity), 0) as current_stock,
                (w.capacity - COALESCE(SUM(i.quantity), 0)) as available_capacity,
                ROUND((COALESCE(SUM(i.quantity), 0) * 100.0 / w.capacity), 2) as utilization_percentage
            FROM warehouses w
            LEFT JOIN inventory i ON w.id = i.warehouse_id
            WHERE w.vendor_id = ?
            GROUP BY w.id
            ORDER BY w.name
        ", [$userId]);
    }

    private function getWarehouseUtilization($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                w.name,
                w.capacity,
                COALESCE(SUM(i.quantity), 0) as current_stock,
                ROUND((COALESCE(SUM(i.quantity), 0) * 100.0 / w.capacity), 2) as utilization_percentage
            FROM warehouses w
            LEFT JOIN inventory i ON w.id = i.warehouse_id
            WHERE w.vendor_id = ?
            GROUP BY w.id
            ORDER BY utilization_percentage DESC
        ", [$userId]);
    }

    private function getShippingAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                sm.name as shipping_method,
                COUNT(s.id) as total_shipments,
                AVG(s.delivery_time) as avg_delivery_time,
                AVG(s.cost) as avg_cost
            FROM shipments s
            JOIN shipping_methods sm ON s.shipping_method_id = sm.id
            WHERE s.vendor_id = ? AND s.status = 'delivered'
            GROUP BY sm.id
            ORDER BY total_shipments DESC
        ", [$userId]);
    }

    private function getInventoryAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                w.name as warehouse,
                COUNT(i.id) as total_products,
                SUM(i.quantity) as total_stock,
                AVG(i.quantity) as avg_stock_per_product
            FROM inventory i
            JOIN warehouses w ON i.warehouse_id = w.id
            JOIN products p ON i.product_id = p.id
            WHERE p.vendor_id = ?
            GROUP BY w.id
            ORDER BY total_stock DESC
        ", [$userId]);
    }

    private function getSupplierAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                s.name as supplier,
                COUNT(so.id) as total_orders,
                AVG(so.delivery_time) as avg_delivery_time,
                AVG(so.quality_rating) as avg_quality_rating,
                SUM(so.total_amount) as total_spent
            FROM suppliers s
            LEFT JOIN supplier_orders so ON s.id = so.supplier_id
            WHERE s.vendor_id = ?
            GROUP BY s.id
            ORDER BY total_spent DESC
        ", [$userId]);
    }

    private function getCostOptimization($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Shipping' as category,
                SUM(s.cost) as total_cost,
                COUNT(s.id) as total_count,
                AVG(s.cost) as avg_cost
            FROM shipments s
            WHERE s.vendor_id = ? AND s.status = 'delivered'
            UNION ALL
            SELECT 
                'Inventory' as category,
                SUM(i.quantity * p.cost_price) as total_cost,
                COUNT(i.id) as total_count,
                AVG(i.quantity * p.cost_price) as avg_cost
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            WHERE p.vendor_id = ?
        ", [$userId, $userId]);
    }
}
