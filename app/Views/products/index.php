<!-- Modern Products Page -->
<div class="bg-background-light dark:bg-background-dark font-display text-gray-800 dark:text-gray-200">
    <main class="mx-auto flex w-full max-w-7xl flex-1 px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid flex-1 grid-cols-1 gap-8 lg:grid-cols-4">
            <aside class="space-y-6 lg:col-span-1">
                <!-- Arama Kutusu -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Ara</h3>
                    <form method="GET" action="/products/catalog" class="space-y-2">
                        <input type="text" 
                               name="search" 
                               value="<?= htmlspecialchars($search ?? '') ?>"
                               placeholder="Ürün ara..." 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary"/>
                        <button type="submit" class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-red-600 transition-colors">
                            Ara
                        </button>
                        <?php if ($search): ?>
                            <a href="/products/catalog" class="block text-center text-sm text-primary hover:underline">Filtreleri Temizle</a>
                        <?php endif; ?>
                        <!-- Hidden fields to preserve other filters -->
                        <?php if ($categoryId): ?><input type="hidden" name="category" value="<?= $categoryId ?>"><?php endif; ?>
                        <?php if ($minPrice): ?><input type="hidden" name="min_price" value="<?= $minPrice ?>"><?php endif; ?>
                        <?php if ($maxPrice): ?><input type="hidden" name="max_price" value="<?= $maxPrice ?>"><?php endif; ?>
                        <?php if ($brandIds): ?><input type="hidden" name="brands" value="<?= htmlspecialchars($brandIds) ?>"><?php endif; ?>
                    </form>
                </div>

                <!-- Kategoriler -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Kategoriler</h3>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3">
                            <input class="category-filter h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700" 
                                   type="radio" 
                                   name="category" 
                                   value=""
                                   <?= empty($categoryId) ? 'checked' : '' ?>/>
                            <span class="font-semibold text-gray-900 dark:text-white">Tüm Kategoriler</span>
                        </label>
                        
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <!-- Ana Kategori -->
                                <div class="space-y-1">
                                    <label class="flex items-center gap-3">
                                        <input class="category-filter h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700" 
                                               type="radio" 
                                               name="category" 
                                               value="<?= $category->id ?>"
                                               <?= $categoryId == $category->id ? 'checked' : '' ?>/>
                                        <span class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($category->name ?? '') ?></span>
                                    </label>
                                    
                                    <!-- Alt Kategoriler -->
                                    <?php if (!empty($category->_subcategories)): ?>
                                        <div class="ml-7 space-y-1">
                                            <?php foreach ($category->_subcategories as $subcategory): ?>
                                                <label class="flex items-center gap-3">
                                                    <input class="category-filter h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700" 
                                                           type="radio" 
                                                           name="category" 
                                                           value="<?= $subcategory->id ?>"
                                                           <?= $categoryId == $subcategory->id ? 'checked' : '' ?>/>
                                                    <span class="text-sm text-gray-700 dark:text-gray-300"><?= htmlspecialchars($subcategory->name ?? '') ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Fiyat Aralığı -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Fiyat Aralığı</h3>
                    <div class="space-y-4">
                        <?php 
                        $minPriceValue = $minPrice ?? ($priceRange['min_price'] ?? 0);
                        $maxPriceValue = $maxPrice ?? ($priceRange['max_price'] ?? 1000);
                        $priceMin = $priceRange['min_price'] ?? 0;
                        $priceMax = $priceRange['max_price'] ?? 1000;
                        ?>
                        <div class="space-y-2">
                            <div class="flex gap-2">
                                <input type="number" 
                                       id="min-price" 
                                       placeholder="Min ₺" 
                                       value="<?= htmlspecialchars($minPriceValue) ?>"
                                       min="<?= $priceMin ?>"
                                       max="<?= $priceMax ?>"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary"/>
                                <input type="number" 
                                       id="max-price" 
                                       placeholder="Max ₺" 
                                       value="<?= htmlspecialchars($maxPriceValue) ?>"
                                       min="<?= $priceMin ?>"
                                       max="<?= $priceMax ?>"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary"/>
                            </div>
                            <!-- Price Range Display -->
                            <div class="text-xs text-gray-500 dark:text-gray-400 text-center">
                                ₺<?= number_format($priceMin, 2) ?> - ₺<?= number_format($priceMax, 2) ?>
                            </div>
                        </div>
                        <button id="apply-price-filter" class="w-full px-4 py-2 bg-primary text-white rounded-lg hover:bg-red-600 transition-colors">
                            Uygula
                        </button>
                    </div>
                </div>

                <!-- Hızlı Filtreler -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Hızlı Filtreler</h3>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   id="in-stock-filter"
                                   class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700"
                                   <?= ($inStock === '1' || $inStock === 'true') ? 'checked' : '' ?>/>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Sadece Stokta Olanlar</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   id="on-discount-filter"
                                   class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700"
                                   <?= ($onDiscount === '1' || $onDiscount === 'true') ? 'checked' : '' ?>/>
                            <span class="text-sm text-gray-700 dark:text-gray-300">İndirimli Ürünler</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   id="featured-filter"
                                   class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700"
                                   <?= ($featured === '1' || $featured === 'true') ? 'checked' : '' ?>/>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Öne Çıkan Ürünler</span>
                        </label>
                    </div>
                </div>
                <!-- Markalar -->
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Markalar</h3>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        <?php 
                        $db = \Core\Database::getInstance();
                        $availableBrands = $db->fetchAll("
                            SELECT DISTINCT b.* 
                            FROM brands b
                            INNER JOIN products p ON b.id = p.brand_id
                            WHERE b.is_active = 1 AND p.is_active = 1
                            ORDER BY b.name
                            LIMIT 15
                        ");
                        
                        if (!empty($availableBrands)):
                            foreach ($availableBrands as $brand):
                        ?>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input class="brand-filter h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700" 
                                       type="checkbox"
                                       value="<?= $brand['id'] ?>"
                                       data-brand-id="<?= $brand['id'] ?>"/>
                                <span class="text-sm text-gray-700 dark:text-gray-300"><?= htmlspecialchars($brand['name']) ?></span>
                            </label>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Henüz markalı ürün yok</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Satıcılar -->
                <?php if (!empty($vendors)): ?>
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Satıcılar</h3>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        <?php foreach ($vendors as $vendor): ?>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input class="vendor-filter h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700" 
                                       type="radio"
                                       name="vendor"
                                       value="<?= $vendor['id'] ?>"
                                       <?= ($vendorId == $vendor['id']) ? 'checked' : '' ?>/>
                                <span class="text-sm text-gray-700 dark:text-gray-300"><?= htmlspecialchars($vendor['shop_name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input class="vendor-filter h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700" 
                                   type="radio"
                                   name="vendor"
                                   value=""
                                   <?= empty($vendorId) ? 'checked' : '' ?>/>
                            <span class="text-sm text-gray-700 dark:text-gray-300 font-semibold">Tüm Satıcılar</span>
                        </label>
                    </div>
                </div>
                <?php endif; ?>
            </aside>
            <div class="lg:col-span-3">
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Ürünler</h1>
                    <p class="mt-2 text-gray-500 dark:text-gray-400">Evcil hayvanlarınız için en iyi ürünleri keşfedin.</p>
                </div>
                <div class="mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <button class="rounded p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-500 dark:hover:bg-gray-700 dark:hover:text-white">
                            <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg">
                                <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"></path>
                            </svg>
                        </button>
                        <button class="rounded bg-gray-100 p-2 text-gray-900 dark:bg-gray-700 dark:text-white">
                            <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px" xmlns="http://www.w3.org/2000/svg">
                                <path d="M200,40H56A16,16,0,0,0,40,56V200a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V56A16,16,0,0,0,200,40Zm0,80H136V56h64ZM120,56v64H56V56ZM56,136h64v64H56Zm144,64H136V136h64v64Z"></path>
                            </svg>
                        </button>
                    </div>
                    <select id="sort-select" class="flex items-center gap-2 rounded bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-red-600 dark:hover:bg-red-400 cursor-pointer">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>En Yeni</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Fiyat (Düşük-Yüksek)</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Fiyat (Yüksek-Düşük)</option>
                        <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>İsim (A-Z)</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                        <div class="group relative flex flex-col gap-3">
                            <div class="aspect-square w-full overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                <a href="/products/show/<?= $product->id ?>" class="block group">
                                    <div class="h-full w-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center relative group-hover:bg-gray-200 dark:group-hover:bg-gray-700 transition-colors">
                                        <?php 
                                        // Get primary product image or use Helper
                                        $imageUrl = \Core\Helper::productImage($product);
                                        $hasImage = !empty($product->_images);
                                        ?>
                                        <?php if ($hasImage && $imageUrl): ?>
                                            <img src="<?= htmlspecialchars($imageUrl) ?>" 
                                                 alt="<?= htmlspecialchars($product->title ?? '') ?>" 
                                                 class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300"
                                                 onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-image text-gray-400 text-4xl\'></i>';">
                                        <?php else: ?>
                                            <img src="<?= htmlspecialchars($imageUrl) ?>" 
                                                 alt="<?= htmlspecialchars($product->title ?? '') ?>" 
                                                 class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300"
                                                 onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fas fa-image text-gray-400 text-4xl\'></i>';">
                                        <?php endif; ?>
                                        <?php if (isset($product->discount_percentage) && $product->discount_percentage > 0): ?>
                                            <div class="absolute top-2 right-2 bg-primary text-white px-2 py-1 rounded text-sm font-semibold">
                                                -%<?= $product->discount_percentage ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </div>
                            <a href="/products/show/<?= $product->id ?>" class="block group">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-primary transition-colors"><?= htmlspecialchars($product->title ?? '') ?></h3>
                            </a>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($product->short_description ?: $product->description ?: '') ?></p>
                            <div class="flex items-center justify-between">
                                <p class="text-lg font-bold text-gray-900 dark:text-white">₺<?= number_format($product->price, 2) ?></p>
                                <?php if (isset($product->discount_percentage) && $product->discount_percentage > 0): ?>
                                    <span class="text-sm text-gray-500 line-through">₺<?= number_format($product->price * (1 + $product->discount_percentage/100), 2) ?></span>
                                <?php endif; ?>
                            </div>
                            <button onclick="addToCart(<?= $product->id ?>)" class="mt-2 w-full rounded bg-primary/20 px-4 py-2 text-sm font-bold text-primary hover:bg-primary/30 dark:bg-primary/30 dark:hover:bg-primary/40">Sepete Ekle</button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Ürün bulunamadı</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">Arama kriterlerinize uygun ürün bulunamadı.</p>
                            <a href="/products/catalog" class="bg-primary text-white px-6 py-3 rounded font-medium hover:bg-red-600 dark:hover:bg-red-400 transition-colors">
                                Tüm Ürünleri Gör
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <?php
                // Build query string for pagination links
                $queryParams = [];
                if (!empty($categoryId)) $queryParams['category'] = $categoryId;
                if (!empty($search)) $queryParams['search'] = $search;
                if (!empty($sort) && $sort !== 'newest') $queryParams['sort'] = $sort;
                if (!empty($minPrice)) $queryParams['min_price'] = $minPrice;
                if (!empty($maxPrice)) $queryParams['max_price'] = $maxPrice;
                
                function buildPaginationUrl($page, $params) {
                    $params['page'] = $page;
                    return '?' . http_build_query($params);
                }
                ?>
                <div class="mt-10 flex items-center justify-center">
                    <nav aria-label="Pagination" class="isolate inline-flex -space-x-px rounded-md shadow-sm">
                        <?php if ($page > 1): ?>
                        <a class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 focus:z-20 focus:outline-offset-0" href="<?= buildPaginationUrl($page - 1, $queryParams) ?>">
                            <span class="sr-only">Previous</span>
                            <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" fill-rule="evenodd"></path></svg>
                        </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <a aria-current="page" class="relative z-10 inline-flex items-center bg-primary px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" href="#"><?= $i ?></a>
                            <?php else: ?>
                                <a class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-200 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 focus:z-20 focus:outline-offset-0" href="<?= buildPaginationUrl($i, $queryParams) ?>"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                        <a class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 focus:z-20 focus:outline-offset-0" href="<?= buildPaginationUrl($page + 1, $queryParams) ?>">
                            <span class="sr-only">Next</span>
                            <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" fill-rule="evenodd"></path></svg>
                        </a>
                        <?php endif; ?>
                    </nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Helper function to update URL and reload page
    function updateFilters() {
        const params = new URLSearchParams(window.location.search);
        
        // Get category
        const selectedCategory = document.querySelector('input[name="category"]:checked');
        if (selectedCategory && selectedCategory.value) {
            params.set('category', selectedCategory.value);
        } else {
            params.delete('category');
        }
        
        // Get sort
        const sortSelect = document.getElementById('sort-select');
        if (sortSelect && sortSelect.value && sortSelect.value !== 'newest') {
            params.set('sort', sortSelect.value);
        } else {
            params.delete('sort');
        }
        
        // Get price range
        const minPrice = document.getElementById('min-price');
        const maxPrice = document.getElementById('max-price');
        
        if (minPrice && minPrice.value) {
            params.set('min_price', minPrice.value);
        } else {
            params.delete('min_price');
        }
        
        if (maxPrice && maxPrice.value) {
            params.set('max_price', maxPrice.value);
        } else {
            params.delete('max_price');
        }

        // Get quick filters
        const inStockFilter = document.getElementById('in-stock-filter');
        if (inStockFilter && inStockFilter.checked) {
            params.set('in_stock', '1');
        } else {
            params.delete('in_stock');
        }

        const onDiscountFilter = document.getElementById('on-discount-filter');
        if (onDiscountFilter && onDiscountFilter.checked) {
            params.set('on_discount', '1');
        } else {
            params.delete('on_discount');
        }

        const featuredFilter = document.getElementById('featured-filter');
        if (featuredFilter && featuredFilter.checked) {
            params.set('featured', '1');
        } else {
            params.delete('featured');
        }

        // Get vendor
        const selectedVendor = document.querySelector('input[name="vendor"]:checked');
        if (selectedVendor && selectedVendor.value) {
            params.set('vendor', selectedVendor.value);
        } else {
            params.delete('vendor');
        }
        
        // Reset to page 1 when filters change
        params.delete('page');
        
        // Reload page with new params
        window.location.search = params.toString();
    }
    
    // Category filter
    const categoryFilters = document.querySelectorAll('.category-filter');
    categoryFilters.forEach(filter => {
        filter.addEventListener('change', updateFilters);
    });
    
    // Brand filters
    const brandFilters = document.querySelectorAll('.brand-filter');
    brandFilters.forEach(filter => {
        filter.addEventListener('change', function() {
            // Get all checked brand IDs
            const checkedBrands = Array.from(document.querySelectorAll('.brand-filter:checked'))
                .map(cb => cb.value);
            
            const params = new URLSearchParams(window.location.search);
            
            if (checkedBrands.length > 0) {
                params.set('brands', checkedBrands.join(','));
            } else {
                params.delete('brands');
            }
            
            // Keep other filters
            const selectedCategory = document.querySelector('input[name="category"]:checked');
            if (selectedCategory && selectedCategory.value) {
                params.set('category', selectedCategory.value);
            }
            
            const sortSelect = document.getElementById('sort-select');
            if (sortSelect && sortSelect.value && sortSelect.value !== 'newest') {
                params.set('sort', sortSelect.value);
            }
            
            const minPrice = document.getElementById('min-price');
            const maxPrice = document.getElementById('max-price');
            if (minPrice && minPrice.value) params.set('min_price', minPrice.value);
            if (maxPrice && maxPrice.value) params.set('max_price', maxPrice.value);
            
            params.delete('page');
            window.location.search = params.toString();
        });
    });
    
    // Sort select
    const sortSelect = document.getElementById('sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', updateFilters);
    }
    
    // Price filter button
    const applyPriceBtn = document.getElementById('apply-price-filter');
    if (applyPriceBtn) {
        applyPriceBtn.addEventListener('click', updateFilters);
    }
    
    // Allow pressing Enter in price inputs
    const priceInputs = document.querySelectorAll('#min-price, #max-price');
    priceInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                updateFilters();
            }
        });
    });
    
    // Quick filters change handlers
    const inStockFilter = document.getElementById('in-stock-filter');
    if (inStockFilter) {
        inStockFilter.addEventListener('change', updateFilters);
    }

    const onDiscountFilter = document.getElementById('on-discount-filter');
    if (onDiscountFilter) {
        onDiscountFilter.addEventListener('change', updateFilters);
    }

    const featuredFilter = document.getElementById('featured-filter');
    if (featuredFilter) {
        featuredFilter.addEventListener('change', updateFilters);
    }

    // Vendor filter change handler
    const vendorFilters = document.querySelectorAll('.vendor-filter');
    vendorFilters.forEach(filter => {
        filter.addEventListener('change', updateFilters);
    });

    // Load selected brands from URL on page load
    const urlParams = new URLSearchParams(window.location.search);
    const brandsParam = urlParams.get('brands');
    if (brandsParam) {
        const brandIds = brandsParam.split(',');
        brandIds.forEach(id => {
            const checkbox = document.querySelector(`.brand-filter[value="${id}"]`);
            if (checkbox) checkbox.checked = true;
        });
    }
});
</script>

<style>
.range-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 16px;
    height: 16px;
    background: #ef4444;
    cursor: pointer;
    border-radius: 9999px;
}
.range-slider::-moz-range-thumb {
    width: 16px;
    height: 16px;
    background: #ef4444;
    cursor: pointer;
    border-radius: 9999px;
}
</style>