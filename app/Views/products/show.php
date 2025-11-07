<!-- Modern Product Detail Page -->
<div class="bg-background-light dark:bg-background-dark font-display text-background-dark dark:text-background-light">
    <div class="flex flex-col min-h-screen">
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="max-w-6xl mx-auto">
                <!-- Breadcrumb -->
                <div class="text-sm text-background-dark/60 dark:text-background-light/60 mb-8">
                    <a class="hover:text-primary transition-colors" href="/">Ana Sayfa</a>
                    <span> / </span>
                    <a class="hover:text-primary transition-colors" href="/products/catalog">Ürünler</a>
                    <?php if ($category): ?>
                        <span> / </span>
                        <a class="hover:text-primary transition-colors" href="/products/catalog?category=<?= $category->id ?>"><?= htmlspecialchars($category->name ?? '') ?></a>
                    <?php endif; ?>
                    <span> / </span>
                    <span><?= htmlspecialchars($product->title ?? '') ?></span>
                </div>

                <!-- Product Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                    <!-- Product Images -->
                    <div>
                        <?php if (!empty($images)): ?>
                            <!-- Main Image -->
                            <div class="aspect-[4/3] rounded-xl bg-cover bg-center mb-4" style="background-image: url('<?= $images[0]->getUrl() ?>');" id="main-image-container"></div>
                            
                            <!-- Thumbnail Images -->
                            <?php if (count($images) > 1): ?>
                                <div class="grid grid-cols-4 gap-4">
                                    <?php foreach ($images as $index => $image): ?>
                                        <div class="aspect-square rounded-lg bg-cover bg-center cursor-pointer <?= $index === 0 ? 'border-2 border-primary' : 'opacity-50 hover:opacity-100 transition-opacity' ?>" 
                                             style="background-image: url('<?= $image->getUrl() ?>');"
                                             onclick="changeMainImage('<?= $image->getUrl() ?>', this)">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="aspect-[4/3] rounded-xl bg-cover bg-center mb-4 bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-6xl text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Product Info -->
                    <div>
                        <span class="inline-block bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-full mb-2">PREMIUM</span>
                        <h1 class="text-3xl lg:text-4xl font-bold mb-4"><?= htmlspecialchars($product->title ?? '') ?></h1>
                        
                        <!-- Rating -->
                        <div class="flex items-center gap-2 mb-4">
                            <div class="flex gap-0.5 text-primary">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= (isset($product->average_rating) ? $product->average_rating : 0)): ?>
                                        <svg fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                                        </svg>
                                    <?php else: ?>
                                        <svg class="text-background-dark/20 dark:text-background-light/20" fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M239.2,97.29a16,16,0,0,0-13.81-11L166,81.17,142.72,25.81h0a15.95,15.95,0,0,0-29.44,0L90.07,81.17,30.61,86.32a16,16,0,0,0-9.11,28.06L66.61,153.8,53.09,212.34a16,16,0,0,0,23.84,17.34l51-31,51.11,31a16,16,0,0,0,23.84-17.34l-13.51-58.6,45.1-39.36A16,16,0,0,0,239.2,97.29Zm-15.22,5-45.1,39.36a16,16,0,0,0-5.08,15.71L187.35,216v0l-51.07-31a15.9,15.9,0,0,0-16.54,0l-51,31h0L82.2,157.4a16,16,0,0,0-5.08-15.71L32,102.35a.37.37,0,0,1,0-.09l59.44-5.14a16,16,0,0,0,13.35-9.75L128,32.08l23.2,55.29a16,16,0,0,0,13.35,9.75L224,102.26S224,102.32,224,102.33Z"></path>
                                        </svg>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <span class="text-sm text-background-dark/60 dark:text-background-light/60">(<?= isset($product->review_count) ? $product->review_count : 0 ?> değerlendirme)</span>
                        </div>
                        
                        <p class="text-lg text-background-dark/80 dark:text-background-light/80 mb-6"><?= htmlspecialchars($product->short_description ?: $product->description ?: '') ?></p>
                        
                        <!-- Price -->
                        <div class="flex items-baseline gap-2 mb-6">
                            <span class="text-3xl font-bold text-primary">₺<?= number_format($product->price, 2) ?></span>
                            <?php if (isset($product->discount_percentage) && $product->discount_percentage > 0): ?>
                                <span class="text-xl line-through text-background-dark/50 dark:text-background-light/50">₺<?= number_format($product->price * (1 + $product->discount_percentage/100), 2) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Stock Status and Add to Cart -->
                        <div class="bg-primary/5 dark:bg-primary/10 rounded-lg p-4 mb-6">
                            <p class="text-sm font-bold <?= $product->stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' ?> mb-2">
                                <?= $product->stock > 0 ? 'Stokta' : 'Stokta Yok' ?>
                            </p>
                            <?php if ($product->stock > 0): ?>
                                <div class="flex items-center gap-4">
                                    <div class="flex items-center border border-background-dark/20 dark:border-background-light/20 rounded">
                                        <button class="px-3 py-2 text-background-dark/60 dark:text-background-light/60 hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors" onclick="decreaseQuantity()">-</button>
                                        <span class="px-4 py-2 font-bold" id="quantity-display">1</span>
                                        <button class="px-3 py-2 text-background-dark/60 dark:text-background-light/60 hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors" onclick="increaseQuantity()">+</button>
                                    </div>
                                    <button class="flex-1 bg-primary text-white font-bold py-3 px-6 rounded-lg hover:bg-primary/90 transition-colors" onclick="addToCart(<?= $product->id ?>)">
                                        Sepete Ekle
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Details -->
                        <div class="text-sm">
                            <?php if ($vendor): ?>
                                <p><span class="font-bold">Satıcı:</span> <?= htmlspecialchars($vendor->shop_name ?? '') ?></p>
                            <?php endif; ?>
                            <p><span class="font-bold">SKU:</span> <?= htmlspecialchars($product->sku ?? '') ?></p>
                        </div>
                    </div>
                </div>

                <!-- Tabs Section -->
                <div class="mt-12 lg:mt-16">
                    <div class="border-b border-background-dark/10 dark:border-background-light/10">
                        <nav aria-label="Tabs" class="-mb-px flex gap-6">
                            <a class="border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" href="#">Açıklama</a>
                            <a class="border-transparent text-background-dark/60 dark:text-background-light/60 hover:text-primary hover:border-primary/50 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" href="#">Yorumlar</a>
                        </nav>
                    </div>
                    <div class="py-6">
                        <p class="text-background-dark/80 dark:text-background-light/80 leading-relaxed">
                            <?= nl2br(htmlspecialchars($product->description ?? '')) ?>
                        </p>
                    </div>
                </div>

                <!-- Reviews Section -->
                <?php if (!empty($reviews)): ?>
                    <div class="mt-12 lg:mt-16">
                        <h3 class="text-2xl font-bold mb-6">Müşteri Yorumları</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                            <div class="flex flex-col gap-4">
                                <div class="flex items-center gap-4">
                                    <p class="text-5xl font-black text-primary"><?= number_format(isset($product->average_rating) ? $product->average_rating : 0, 1) ?></p>
                                    <div class="flex flex-col">
                                        <div class="flex gap-0.5 text-primary">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= (isset($product->average_rating) ? $product->average_rating : 0)): ?>
                                                    <svg fill="currentColor" height="18px" viewBox="0 0 256 256" width="18px" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                                                    </svg>
                                                <?php else: ?>
                                                    <svg class="text-background-dark/20 dark:text-background-light/20" fill="currentColor" height="18px" viewBox="0 0 256 256" width="18px" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M239.2,97.29a16,16,0,0,0-13.81-11L166,81.17,142.72,25.81h0a15.95,15.95,0,0,0-29.44,0L90.07,81.17,30.61,86.32a16,16,0,0,0-9.11,28.06L66.61,153.8,53.09,212.34a16,16,0,0,0,23.84,17.34l51-31,51.11,31a16,16,0,0,0,23.84-17.34l-13.51-58.6,45.1-39.36A16,16,0,0,0,239.2,97.29Zm-15.22,5-45.1,39.36a16,16,0,0,0-5.08,15.71L187.35,216v0l-51.07-31a15.9,15.9,0,0,0-16.54,0l-51,31h0L82.2,157.4a16,16,0,0,0-5.08-15.71L32,102.35a.37.37,0,0,1,0-.09l59.44-5.14a16,16,0,0,0,13.35-9.75L128,32.08l23.2,55.29a16,16,0,0,0,13.35,9.75L224,102.26S224,102.32,224,102.33Z"></path>
                                                    </svg>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="text-sm text-background-dark/60 dark:text-background-light/60"><?= isset($product->review_count) ? $product->review_count : 0 ?> yoruma dayalı</p>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-8">
                                <?php foreach ($reviews as $review): ?>
                                    <div class="border-b border-background-dark/10 dark:border-background-light/10 pb-6">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="size-10 rounded-full bg-cover bg-center bg-primary/20 flex items-center justify-center">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold"><?= htmlspecialchars($review->user()->name ?? 'Anonim') ?></p>
                                                <p class="text-sm text-background-dark/60 dark:text-background-light/60"><?= date('d.m.Y', strtotime($review->created_at)) ?></p>
                                            </div>
                                        </div>
                                        <div class="flex gap-0.5 text-primary mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $review->rating): ?>
                                                    <svg fill="currentColor" height="16" viewBox="0 0 256 256" width="16" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z"></path>
                                                    </svg>
                                                <?php else: ?>
                                                    <svg class="text-background-dark/20 dark:text-background-light/20" fill="currentColor" height="16" viewBox="0 0 256 256" width="16" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M239.2,97.29a16,16,0,0,0-13.81-11L166,81.17,142.72,25.81h0a15.95,15.95,0,0,0-29.44,0L90.07,81.17,30.61,86.32a16,16,0,0,0-9.11,28.06L66.61,153.8,53.09,212.34a16,16,0,0,0,23.84,17.34l51-31,51.11,31a16,16,0,0,0,23.84-17.34l-13.51-58.6,45.1-39.36A16,16,0,0,0,239.2,97.29Zm-15.22,5-45.1,39.36a16,16,0,0,0-5.08,15.71L187.35,216v0l-51.07-31a15.9,15.9,0,0,0-16.54,0l-51,31h0L82.2,157.4a16,16,0,0,0-5.08-15.71L32,102.35a.37.37,0,0,1,0-.09l59.44-5.14a16,16,0,0,0,13.35-9.75L128,32.08l23.2,55.29a16,16,0,0,0,13.35,9.75L224,102.26S224,102.32,224,102.33Z"></path>
                                                    </svg>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="text-background-dark/80 dark:text-background-light/80 leading-relaxed"><?= nl2br(htmlspecialchars($review->comment)) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Related Products -->
                <?php if (!empty($relatedProducts)): ?>
                    <div class="mt-12 lg:mt-16">
                        <h3 class="text-2xl font-bold mb-6">Benzer Ürünler</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
                            <?php foreach ($relatedProducts as $relatedProduct): ?>
                                <div class="group">
                                    <div class="aspect-square bg-cover bg-center rounded-xl mb-3" style="background-image: url('<?= $relatedProduct->getMainImage() ?: 'https://via.placeholder.com/300' ?>');"></div>
                                    <h4 class="font-semibold group-hover:text-primary transition-colors"><?= htmlspecialchars($relatedProduct->title) ?></h4>
                                    <p class="text-sm text-background-dark/60 dark:text-background-light/60">₺<?= number_format($relatedProduct->price, 2) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<!-- Modern JavaScript -->
<script>
let currentQuantity = 1;

function changeMainImage(imageUrl, clickedElement) {
    const mainImageContainer = document.getElementById('main-image-container');
    if (mainImageContainer) {
        mainImageContainer.style.backgroundImage = `url('${imageUrl}')`;
        
        // Update thumbnail borders
        document.querySelectorAll('.grid.grid-cols-4 .cursor-pointer').forEach(thumb => {
            thumb.classList.remove('border-2', 'border-primary');
            thumb.classList.add('opacity-50');
        });
        
        clickedElement.classList.remove('opacity-50');
        clickedElement.classList.add('border-2', 'border-primary');
    }
}

function increaseQuantity() {
    currentQuantity++;
    updateQuantityDisplay();
}

function decreaseQuantity() {
    if (currentQuantity > 1) {
        currentQuantity--;
        updateQuantityDisplay();
    }
}

function updateQuantityDisplay() {
    const quantityDisplay = document.getElementById('quantity-display');
    if (quantityDisplay) {
        quantityDisplay.textContent = currentQuantity;
        quantityDisplay.style.transform = 'scale(1.1)';
        setTimeout(() => {
            quantityDisplay.style.transform = 'scale(1)';
        }, 200);
    }
}

function addToCart(productId) {
    const button = event.target.closest('button');
    const originalContent = button.innerHTML;
    
    // Show loading state
    button.innerHTML = 'Ekleniyor...';
    button.disabled = true;
    button.classList.add('opacity-75');
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: currentQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success state
            button.innerHTML = 'Eklendi!';
            button.classList.remove('bg-primary', 'hover:bg-primary/90');
            button.classList.add('bg-green-600');
            
            // Update cart count
            fetchCartCount();
            
            // Show success notification
            showNotification('Ürün başarıyla sepete eklendi!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.disabled = false;
                button.classList.remove('opacity-75', 'bg-green-600');
                button.classList.add('bg-primary', 'hover:bg-primary/90');
            }, 2000);
        } else {
            // Show error state
            button.innerHTML = 'Hata!';
            button.classList.remove('bg-primary', 'hover:bg-primary/90');
            button.classList.add('bg-red-600');
            
            showNotification('Ürün sepete eklenirken bir hata oluştu.', 'error');
            
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.disabled = false;
                button.classList.remove('opacity-75', 'bg-red-600');
                button.classList.add('bg-primary', 'hover:bg-primary/90');
            }, 2000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        button.innerHTML = 'Hata!';
        button.classList.remove('bg-primary', 'hover:bg-primary/90');
        button.classList.add('bg-red-600');
        
        showNotification('Bir hata oluştu.', 'error');
        
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.disabled = false;
            button.classList.remove('opacity-75', 'bg-red-600');
            button.classList.add('bg-primary', 'hover:bg-primary/90');
        }, 2000);
    });
}

// Fetch cart count
async function fetchCartCount() {
    try {
        const response = await fetch('/api/cart/count');
        const data = await response.json();
        const cartCountElement = document.getElementById('cart-count');
        if (cartCountElement) {
            cartCountElement.innerText = data.count;
        }
    } catch (error) {
        console.error('Error fetching cart count:', error);
    }
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white font-medium max-w-sm transform translate-x-full transition-transform duration-300 ${
        type === 'success' ? 'bg-green-600' : 
        type === 'error' ? 'bg-red-600' : 'bg-blue-600'
    }`;
    notification.innerHTML = `<span>${message}</span>`;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
});
</script>

