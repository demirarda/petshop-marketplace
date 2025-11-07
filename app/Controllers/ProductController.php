<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\ProductImage;

class ProductController extends Controller
{
    public function productsLanding()
    {
        $db = \Core\Database::getInstance();
        
        // Get discounted products (simulate with random selection for now)
        $discountedProductsResults = $db->fetchAll(
            "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6",
            []
        );
        $discountedProducts = array_map(function($row) {
            return new Product($row);
        }, $discountedProductsResults);

        // Get most visited/popular products (using view_count or order by created_at as fallback)
        $popularProductsResults = $db->fetchAll(
            "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8",
            []
        );
        $popularProducts = array_map(function($row) {
            return new Product($row);
        }, $popularProductsResults);

        // Get trending products (recent products with high ratings)
        $trendingProductsResults = $db->fetchAll(
            "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6",
            []
        );
        $trendingProducts = array_map(function($row) {
            return new Product($row);
        }, $trendingProductsResults);

        // Get categories for quick access
        $categoriesResults = $db->fetchAll(
            "SELECT * FROM categories WHERE is_active = 1 ORDER BY name LIMIT 8",
            []
        );
        $categories = array_map(function($row) {
            return new Category($row);
        }, $categoriesResults);

        $data = [
            'discounted_products' => $discountedProducts,
            'popular_products' => $popularProducts,
            'trending_products' => $trendingProducts,
            'categories' => $categories
        ];

        \Core\View::render('products/landing', $data, [
            'title' => 'Ürünler - PetShop Marketplace',
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Evcil hayvan ürünleri, indirimler ve özel fırsatlar',
            'user' => \Core\Auth::user()
        ]);
    }

    public function index()
    {
        $categoryId = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? null;
        $sort = $_GET['sort'] ?? 'newest';
        $minPrice = $_GET['min_price'] ?? null;
        $maxPrice = $_GET['max_price'] ?? null;
        $brandIds = $_GET['brands'] ?? null; // Can be comma-separated
        $inStock = $_GET['in_stock'] ?? null; // '1' for in stock only
        $onDiscount = $_GET['on_discount'] ?? null; // '1' for discounted products
        $featured = $_GET['featured'] ?? null; // '1' for featured products
        $vendorId = $_GET['vendor'] ?? null;
        $page = (int)($_GET['page'] ?? 1);
        $perPage = 12;

        // Build SQL query
        $sql = "SELECT * FROM products WHERE is_active = ?";
        $params = [1];

        // Filter by category (including subcategories if parent is selected)
        if ($categoryId) {
            $category = Category::find($categoryId);
            if ($category) {
                // If parent category is selected, include all subcategories
                $db = \Core\Database::getInstance();
                $subcategoryIds = $db->fetchAll(
                    "SELECT id FROM categories WHERE parent_id = ?",
                    [$categoryId]
                );
                
                if (!empty($subcategoryIds)) {
                    // Parent category selected - include all subcategories
                    $categoryIds = array_merge([$categoryId], array_column($subcategoryIds, 'id'));
                    $placeholders = str_repeat('?,', count($categoryIds) - 1) . '?';
                    $sql .= " AND category_id IN ($placeholders)";
                    $params = array_merge($params, $categoryIds);
                } else {
                    // Subcategory or leaf category selected
                    $sql .= " AND category_id = ?";
                    $params[] = $categoryId;
                }
            }
        }

        // Filter by price range
        if ($minPrice !== null && $minPrice !== '') {
            $sql .= " AND price >= ?";
            $params[] = (float)$minPrice;
        }
        
        if ($maxPrice !== null && $maxPrice !== '') {
            $sql .= " AND price <= ?";
            $params[] = (float)$maxPrice;
        }
        
        // Filter by brands
        if ($brandIds) {
            $brandArray = is_array($brandIds) ? $brandIds : explode(',', $brandIds);
            $brandArray = array_filter(array_map('intval', $brandArray));
            
            if (!empty($brandArray)) {
                $placeholders = str_repeat('?,', count($brandArray) - 1) . '?';
                $sql .= " AND brand_id IN ($placeholders)";
                $params = array_merge($params, $brandArray);
            }
        }

        // Search
        if ($search) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        // Filter by stock
        if ($inStock === '1' || $inStock === 'true') {
            $sql .= " AND stock > 0";
        }

        // Filter by discount (products with compare_price > price)
        if ($onDiscount === '1' || $onDiscount === 'true') {
            $sql .= " AND compare_price > price AND compare_price IS NOT NULL";
        }

        // Filter by featured
        if ($featured === '1' || $featured === 'true') {
            $sql .= " AND is_featured = 1";
        }

        // Filter by vendor
        if ($vendorId) {
            $sql .= " AND vendor_id = ?";
            $params[] = (int)$vendorId;
        }

        // Add sorting
        switch ($sort) {
            case 'price_low':
                $sql .= " ORDER BY price ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY price DESC";
                break;
            case 'name':
                $sql .= " ORDER BY title ASC";
                break;
            case 'rating':
                $sql .= " ORDER BY created_at DESC";
                break;
            default: // newest
                $sql .= " ORDER BY created_at DESC";
                break;
        }

        // Get database instance
        $db = \Core\Database::getInstance();
        
        // Get total count for pagination
        $countSql = str_replace("SELECT * FROM products", "SELECT COUNT(*) as total FROM products", $sql);
        $countSql = preg_replace('/ORDER BY.*$/', '', $countSql);
        
        $countStmt = $db->query($countSql, $params);
        $totalProducts = $countStmt->fetch()['total'] ?? 0;
        $totalPages = ceil($totalProducts / $perPage);
        
        // Add pagination
        $sql .= " LIMIT $perPage OFFSET " . (($page - 1) * $perPage);

        // Execute query
        $stmt = $db->query($sql, $params);
        $results = $stmt->fetchAll();
        
        $products = [];
        foreach ($results as $row) {
            $product = new Product($row);
            
            // Get product images
            $imageResults = $db->fetchAll(
                "SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC",
                [$product->id]
            );
            
            // Convert to ProductImage objects
            $images = [];
            foreach ($imageResults as $imgData) {
                $images[] = new ProductImage($imgData);
            }
            
            // Store images in a custom property using array access to avoid method conflict
            $product->_images = $images;
            
            $products[] = $product;
        }

        // Get categories with subcategories for sidebar
        $db = \Core\Database::getInstance();
        
        // Get parent categories (main categories)
        $parentCategoryResults = $db->fetchAll(
            "SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY sort_order, name"
        );
        
        $categories = [];
        foreach ($parentCategoryResults as $row) {
            $category = new Category($row);
            
            // Get subcategories for this parent
            $subcategoryResults = $db->fetchAll(
                "SELECT * FROM categories WHERE is_active = 1 AND parent_id = ? ORDER BY sort_order, name",
                [$category->id]
            );
            
            $subcategories = array_map(function($subRow) {
                return new Category($subRow);
            }, $subcategoryResults);
            
            // Add subcategories to category object
            $category->_subcategories = $subcategories;
            
            $categories[] = $category;
        }


        // Get vendors for filter
        $db = \Core\Database::getInstance();
        $vendorResults = $db->fetchAll(
            "SELECT DISTINCT v.id, v.shop_name 
             FROM vendors v
             INNER JOIN products p ON v.id = p.vendor_id
             WHERE p.is_active = 1 AND v.status = 'approved'
             ORDER BY v.shop_name
             LIMIT 20"
        );

        // Get price range for slider
        $priceRange = $db->fetch("SELECT MIN(price) as min_price, MAX(price) as max_price FROM products WHERE is_active = 1");
        if (!$priceRange || !isset($priceRange['min_price'])) {
            $priceRange = ['min_price' => 0, 'max_price' => 10000];
        }

        $data = [
            'products' => $products,
            'categories' => $categories,
            'categoryId' => $categoryId,
            'current_category' => $categoryId ? Category::find($categoryId) : null,
            'search' => $search,
            'sort' => $sort,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'brandIds' => $brandIds,
            'inStock' => $inStock,
            'onDiscount' => $onDiscount,
            'featured' => $featured,
            'vendorId' => $vendorId,
            'vendors' => $vendorResults,
            'priceRange' => $priceRange,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'perPage' => $perPage
        ];

        \Core\View::render('products/index', $data, [
            'title' => 'Ürünler',
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Evcil hayvan ürünleri',
            'user' => \Core\Auth::user()
        ]);
    }

    public function category($slug)
    {
        $category = Category::findBySlug($slug);
        
        if (!$category) {
            \Core\View::render('errors/404', [], [
                'title' => 'Sayfa Bulunamadı',
                'site_name' => 'PetShop Marketplace',
                'site_description' => 'Sayfa bulunamadı',
                'user' => \Core\Auth::user()
            ]);
            return;
        }

        $sort = $_GET['sort'] ?? 'newest';
        $page = (int)($_GET['page'] ?? 1);

        $query = Product::where('category_id', '=', $category->id)
                       ->where('is_active', '=', 1);

        // Sort
        switch ($sort) {
            case 'price_low':
                $query = $query->orderBy('price', 'ASC');
                break;
            case 'price_high':
                $query = $query->orderBy('price', 'DESC');
                break;
            case 'name':
                $query = $query->orderBy('title', 'ASC');
                break;
            default: // newest
                $query = $query->orderBy('created_at', 'DESC');
                break;
        }

        $products = $query->limit(20)->offset(($page - 1) * 20);
        $subcategories = Category::where('parent_id', '=', $category->id)
                                ->where('is_active', '=', 1);

        $data = [
            'category' => $category,
            'products' => $products,
            'subcategories' => $subcategories,
            'sort' => $sort,
            'page' => $page
        ];

        \Core\View::render('products/category', $data, [
            'title' => $category->name ?? 'Kategori',
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Kategori ürünleri',
            'user' => \Core\Auth::user()
        ]);
    }

    public function showById($id = null)
    {
        // Get ID from parameter, query string, or route parameter
        if (!$id) {
            // Try all possible methods to get query string
            // Method 1: $_GET (PHP auto-parses query string)
            $id = $_GET['id'] ?? null;
            
            // Method 2: REQUEST_URI (always contains full URI with query string)
            if (!$id && isset($_SERVER['REQUEST_URI'])) {
                $fullUri = $_SERVER['REQUEST_URI'];
                if (($queryPos = strpos($fullUri, '?')) !== false) {
                    $queryString = substr($fullUri, $queryPos + 1);
                    if ($queryString) {
                        parse_str($queryString, $queryParams);
                        $id = $queryParams['id'] ?? $id;
                    }
                }
            }
            
            // Method 3: QUERY_STRING server variable
            if (!$id && isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '') {
                parse_str($_SERVER['QUERY_STRING'], $queryParams);
                $id = $queryParams['id'] ?? $id;
            }
            
            // Method 4: $_REQUEST
            if (!$id) {
                $id = $_REQUEST['id'] ?? null;
            }
        }
        
        // Convert to integer if it's a string number
        if ($id && is_string($id)) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
            if ($id === false) {
                $id = null;
            }
        }
        
        if (!$id) {
            \Core\View::render('errors/404', [], [
                'title' => 'Sayfa Bulunamadı',
                'site_name' => 'PetShop Marketplace',
                'site_description' => 'Ürün bulunamadı',
                'user' => \Core\Auth::user()
            ]);
            return;
        }

        $product = Product::find($id);
        
        if (!$product || !$product->isActive()) {
            \Core\View::render('errors/404', [], [
                'title' => 'Sayfa Bulunamadı',
                'site_name' => 'PetShop Marketplace',
                'site_description' => 'Ürün bulunamadı',
                'user' => \Core\Auth::user()
            ]);
            return;
        }

        $this->showProduct($product);
    }

    public function show($slug)
    {
        // Prevent reserved words from being treated as slugs
        $reservedWords = ['show', 'catalog', 'category'];
        if (in_array($slug, $reservedWords)) {
            \Core\View::render('errors/404', [], [
                'title' => 'Sayfa Bulunamadı',
                'site_name' => 'PetShop Marketplace',
                'site_description' => 'Sayfa bulunamadı',
                'user' => \Core\Auth::user()
            ]);
            return;
        }
        
        $product = Product::findBySlug($slug);
        
        if (!$product || !$product->isActive()) {
            \Core\View::render('errors/404', [], [
                'title' => 'Sayfa Bulunamadı',
                'site_name' => 'PetShop Marketplace',
                'site_description' => 'Ürün bulunamadı',
                'user' => \Core\Auth::user()
            ]);
            return;
        }

        $this->showProduct($product);
    }

    private function showProduct($product)
    {
        // Get database instance
        $db = \Core\Database::getInstance();
        
        // Get product images
        $imageResults = $db->fetchAll(
            "SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC",
            [$product->id]
        );
        
        $images = [];
        foreach ($imageResults as $imgData) {
            $images[] = new ProductImage($imgData);
        }
        $product->_images = $images;
        
        // Increment view count (you might want to track this in a separate table)
        
        $vendor = $product->vendor();
        $category = $product->category();

        // Get reviews
        $reviewResults = $db->fetchAll(
            "SELECT * FROM reviews WHERE target_type = 'product' AND target_id = ? AND is_approved = 1 ORDER BY created_at DESC LIMIT 10",
            [$product->id]
        );
        $reviews = array_map(function($row) {
            return new Review($row);
        }, $reviewResults);

        // Related products (same category, different vendor)
        $relatedResults = $db->fetchAll(
            "SELECT * FROM products WHERE category_id = ? AND vendor_id != ? AND is_active = 1 LIMIT 4",
            [$product->category_id, $product->vendor_id]
        );
        $relatedProducts = array_map(function($row) {
            return new Product($row);
        }, $relatedResults);

        $data = [
            'product' => $product,
            'vendor' => $vendor,
            'category' => $category,
            'images' => $images,
            'reviews' => $reviews,
            'related_products' => $relatedProducts
        ];

        \Core\View::render('products/show', $data, [
            'title' => $product->title ?? 'Ürün Detayı',
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Evcil hayvan ürünleri ve hizmetleri',
            'user' => \Core\Auth::user()
        ]);
    }

    public function review($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $product = Product::find($id);
        
        if (!$product) {
            \Core\View::render('errors/404', [], [
                'title' => 'Sayfa Bulunamadı',
                'site_name' => 'PetShop Marketplace',
                'site_description' => 'Ürün bulunamadı',
                'user' => \Core\Auth::user()
            ]);
            return;
        }

        $data = $_POST;
        $rules = [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|min:10|max:1000'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        // Check if user has already reviewed this product
        $existingReview = Review::first('user_id', '=', $this->user->id)
                               ->where('target_type', '=', 'product')
                               ->where('target_id', '=', $product->id);

        if ($existingReview) {
            $this->flash('error', 'Bu ürün için zaten yorum yaptınız.');
            $this->back();
            return;
        }

        $review = new Review([
            'user_id' => $this->user->id,
            'target_type' => 'product',
            'target_id' => $product->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'is_approved' => 1 // Auto-approve for now
        ]);

        if ($review->save()) {
            $this->flash('success', 'Yorumunuz başarıyla eklendi.');
        } else {
            $this->flash('error', 'Yorum ekleme işlemi sırasında bir hata oluştu.');
        }

        $this->back();
    }
}

