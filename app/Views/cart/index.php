<!-- Cart Page with sepet.html design -->
<div class="min-h-screen bg-background-light dark:bg-background-dark">
    <div class="px-4 sm:px-10 lg:px-20 xl:px-40 py-10">
        <div class="mx-auto max-w-5xl">
            <!-- Page Header -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <h1 class="text-4xl font-bold tracking-tight">Sepetim</h1>
                <a class="text-sm font-medium text-primary hover:underline" href="/products/catalog">Alışveriş Listem</a>
            </div>
            

        <?php if (is_array($cart) && !empty($cart)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-background-light dark:bg-background-dark rounded-lg shadow-sm">
                        <div class="hidden sm:grid grid-cols-12 gap-4 px-6 py-4 border-b border-border-light dark:border-border-dark">
                            <div class="col-span-6 text-sm font-medium text-subtle-light dark:text-subtle-dark">Ürün</div>
                            <div class="col-span-2 text-sm font-medium text-subtle-light dark:text-subtle-dark text-center">Fiyat</div>
                            <div class="col-span-2 text-sm font-medium text-subtle-light dark:text-subtle-dark text-center">Adet</div>
                            <div class="col-span-2 text-sm font-medium text-subtle-light dark:text-subtle-dark text-right">Toplam</div>
                        </div>
                        <div class="divide-y divide-border-light dark:divide-border-dark">
                            <?php foreach ($cart as $index => $item): ?>
                                <?php if ($item['product']): ?>
                                    <?php
                                    // Handle both array and object formats
                                    $product = $item['product'];
                                    $title = is_array($product) ? $product['title'] : $product->title;
                                    $price = is_array($product) ? $product['price'] : $product->price;
                                    $image = is_array($product) ? ($product['image'] ?? '') : ($product->getMainImage() ?? '');
                                    $defaultImage = 'https://images.unsplash.com/photo-1583337130417-ab776867962e?auto=format&fit=crop&w=200&h=200&q=80';
                                    ?>
                                    <div class="grid grid-cols-12 gap-4 items-center p-6">
                                        <div class="col-span-2 sm:col-span-1">
                                            <div class="aspect-square rounded-lg bg-cover bg-center overflow-hidden" style='background-image: url("<?= $image ?: $defaultImage ?>");'></div>
                                        </div>
                                        <div class="col-span-10 sm:col-span-5">
                                            <p class="font-bold"><?= htmlspecialchars($title) ?></p>
                                            <p class="text-sm text-subtle-light dark:text-subtle-dark">Ürün kodu: #<?= $item['product_id'] ?></p>
                                        </div>
                                        <div class="col-span-4 sm:col-span-2 text-center"><?= number_format($price, 2) ?> ₺</div>
                                        <div class="col-span-4 sm:col-span-2 flex items-center justify-center gap-2">
                                            <button onclick="updateQuantity(<?= $item['product_id'] ?>, <?= $item['quantity'] - 1 ?>)" 
                                                    class="h-8 w-8 rounded-full border border-border-light dark:border-border-dark hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">-</button>
                                            <span id="qty_<?= $item['product_id'] ?>"><?= $item['quantity'] ?></span>
                                            <button onclick="updateQuantity(<?= $item['product_id'] ?>, <?= $item['quantity'] + 1 ?>)" 
                                                    class="h-8 w-8 rounded-full border border-border-light dark:border-border-dark hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">+</button>
                                        </div>
                                        <div class="col-span-4 sm:col-span-2 text-right font-bold"><?= number_format($price * $item['quantity'], 2) ?> ₺</div>
                                        <div class="col-span-12 sm:col-span-12 sm:text-right mt-2 sm:mt-0">
                                            <button onclick="removeFromCart(<?= $item['product_id'] ?>)" 
                                                    class="text-sm font-medium text-subtle-light dark:text-subtle-dark hover:text-primary dark:hover:text-primary transition-colors">
                                                <span class="material-symbols-outlined text-base align-bottom mr-1">delete</span>Kaldır
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-background-light dark:bg-background-dark rounded-lg shadow-sm p-6 sticky top-10">
                        <h3 class="text-xl font-bold mb-4">Sipariş Özeti</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <p class="text-subtle-light dark:text-subtle-dark">Ara Toplam</p>
                                <p><?= number_format($total, 2) ?> ₺</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="text-subtle-light dark:text-subtle-dark">Kargo</p>
                                <p>29.99 ₺</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="text-subtle-light dark:text-subtle-dark">Vergi</p>
                                <p><?= number_format($total * 0.18, 2) ?> ₺</p>
                            </div>
                            <div class="border-t border-border-light dark:border-border-dark my-4"></div>
                            <div class="flex justify-between font-bold text-lg">
                                <p>Toplam</p>
                                <p><?= number_format($total + 29.99 + ($total * 0.18), 2) ?> ₺</p>
                            </div>
                        </div>
                        <div class="mt-6 space-y-3">
                            <a href="/checkout" class="w-full flex items-center justify-center rounded-lg h-12 px-6 bg-primary text-white text-sm font-bold hover:opacity-90 transition-opacity">
                                <span class="truncate">Ödemeye Geç</span>
                            </a>
                            <button onclick="clearCart()" class="w-full flex items-center justify-center rounded-lg h-12 px-6 bg-primary/10 dark:bg-primary/20 text-primary text-sm font-bold hover:bg-primary/20 dark:hover:bg-primary/30 transition-colors">
                                <span class="truncate">Sepeti Boşalt</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Empty Cart -->
            <div class="text-center py-20">
                <div class="w-32 h-32 bg-background-light dark:bg-background-dark rounded-full flex items-center justify-center mx-auto mb-8 shadow-sm">
                    <span class="material-symbols-outlined text-6xl text-subtle-light dark:text-subtle-dark">shopping_cart</span>
                </div>
                
                <h3 class="text-3xl font-bold mb-4">Sepetiniz Boş</h3>
                <p class="text-lg text-subtle-light dark:text-subtle-dark mb-8 max-w-md mx-auto">
                    Henüz sepetinizde ürün bulunmuyor. Alışverişe başlamak için ürünlerimizi keşfedin.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/products/catalog" class="inline-flex items-center justify-center rounded-lg h-12 px-6 bg-primary text-white text-sm font-bold hover:opacity-90 transition-opacity">
                        Alışverişe Başla
                    </a>
                    <a href="/" class="inline-flex items-center justify-center rounded-lg h-12 px-6 bg-primary/10 dark:bg-primary/20 text-primary text-sm font-bold hover:bg-primary/20 dark:hover:bg-primary/30 transition-colors">
                        Ana Sayfaya Dön
                    </a>
                </div>
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>

<!-- Cart JavaScript -->
<script>
function updateQuantity(productId, quantity) {
    if (quantity < 1) {
        removeFromCart(productId);
        return;
    }

    // Show loading state
    const quantitySpan = document.getElementById('qty_' + productId);
    if (quantitySpan) {
        quantitySpan.style.opacity = '0.5';
    }

    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Ürün miktarı güncellendi!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification('Miktar güncellenirken bir hata oluştu.', 'error');
            if (quantitySpan) {
                quantitySpan.style.opacity = '1';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Bir hata oluştu.', 'error');
        if (quantitySpan) {
            quantitySpan.style.opacity = '1';
        }
    });
}

function removeFromCart(productId) {
    if (confirm('Bu ürünü sepetten çıkarmak istediğinizden emin misiniz?')) {
        fetch('/cart/remove/' + productId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Ürün sepetten çıkarıldı!', 'success');
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showNotification('Ürün çıkarılırken bir hata oluştu.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Bir hata oluştu.', 'error');
        });
    }
}

function clearCart() {
    if (confirm('Sepetinizi tamamen temizlemek istediğinizden emin misiniz? Bu işlem geri alınamaz.')) {
        fetch('/cart/clear', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Sepet temizlendi!', 'success');
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showNotification('Sepet temizlenirken bir hata oluştu.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Bir hata oluştu.', 'error');
        });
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
</script>
