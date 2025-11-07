<?php

use Core\Router;
use Core\View;
use Core\Auth;
use Core\CSRF;

// Home page
$router->get('/', 'HomeController@index');

// AI Assistant - moved to group below to avoid route conflicts

// Authentication routes
$router->group('/auth', function($router) {
    $router->get('/login', 'AuthController@showLogin', ['guest']);
    $router->post('/login', 'AuthController@login', ['guest']);
    $router->get('/register', 'AuthController@showRegister', ['guest']);
    $router->post('/register', 'AuthController@register', ['guest', 'csrf']);
    $router->post('/logout', 'AuthController@logout', ['auth']);
    // Allow GET logout for link-based navigation during development
    $router->get('/logout', 'AuthController@logout', ['auth']);
    $router->get('/forgot-password', 'AuthController@showForgotPassword', ['guest']);
    $router->post('/forgot-password', 'AuthController@forgotPassword', ['guest', 'csrf']);
    $router->get('/reset-password', 'AuthController@showResetPassword', ['guest']);
    $router->post('/reset-password', 'AuthController@resetPassword', ['guest', 'csrf']);
    
    // 2FA routes
    $router->get('/2fa/setup', 'AuthController@show2FASetup', ['auth']);
    $router->post('/2fa/verify-setup', 'AuthController@verify2FASetup', ['auth', 'csrf']);
    $router->post('/2fa/disable', 'AuthController@disable2FA', ['auth', 'csrf']);
    $router->get('/2fa/verify', 'AuthController@show2FAVerification');
    $router->post('/2fa/verify', 'AuthController@verify2FA');
});

// User profile routes
$router->get('/profile', 'ProfileController@index', ['auth']);
$router->group('/profile', function($router) {
    $router->get('/', 'ProfileController@index', ['auth']);
    $router->get('/edit', 'ProfileController@edit', ['auth']);
    $router->post('/update', 'ProfileController@update', ['auth', 'csrf']);
    $router->get('/addresses', 'ProfileController@addresses', ['auth']);
    $router->post('/addresses', 'ProfileController@storeAddress', ['auth', 'csrf']);
    $router->delete('/addresses/{id}', 'ProfileController@deleteAddress', ['auth', 'csrf']);
    $router->get('/2fa', 'ProfileController@twoFactorSettings', ['auth']);
    $router->get('/settings', 'ProfileController@settings', ['auth']);
    
           // Pet management routes
           $router->get('/pets', 'PetController@index', ['auth']);
           $router->get('/pets/create', 'PetController@create', ['auth']);
           $router->post('/pets', 'PetController@store', ['auth', 'csrf']);
           $router->get('/pets/{id}', 'PetController@show', ['auth']);
           $router->get('/pets/{id}/edit', 'PetController@edit', ['auth']);
           $router->post('/pets/{id}', 'PetController@update', ['auth', 'csrf']);
           $router->delete('/pets/{id}', 'PetController@delete', ['auth', 'csrf']);
           $router->post('/pets/{id}/health-record', 'PetController@addHealthRecord', ['auth', 'csrf']);
           $router->get('/pets/{id}/health-records', 'PetController@healthRecords', ['auth']);
    
    // Pet food tracking routes
    $router->get('/food-tracking', 'PetFoodController@index', ['auth']);
    $router->get('/food-tracking/{id}', 'PetFoodController@show', ['auth']);
    $router->post('/food-tracking/log-consumption', 'PetFoodController@logConsumption', ['auth', 'csrf']);
});

// Product catalog routes - order matters: more specific routes first
// Exact match routes must come before parameterized routes
$router->get('/products', 'ProductController@productsLanding');
$router->get('/products/catalog', 'ProductController@index');
$router->get('/products/show', 'ProductController@showById'); // Query parameter support - MUST be before /products/{slug}
$router->get('/products/show/{id}', 'ProductController@showById');
$router->get('/products/category/{slug}', 'ProductController@category');
// Keep this last to avoid matching /products/show or /products/catalog
$router->get('/products/{slug}', 'ProductController@show');
$router->post('/products/{id}/review', 'ProductController@review', ['auth', 'csrf']);

// Shopping cart routes
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->delete('/cart/remove/{id}', 'CartController@remove');
$router->post('/cart/clear', 'CartController@clear');
$router->get('/cart/count', 'CartController@count');

// Checkout routes
$router->group('/checkout', function($router) {
    $router->get('/', 'CheckoutController@index', ['auth']);
    $router->post('/', 'CheckoutController@process', ['auth', 'csrf']);
    $router->get('/success/{id}', 'CheckoutController@success', ['auth']);
});

// Order routes
$router->get('/orders', 'OrderController@index', ['auth']);
$router->group('/orders', function($router) {
    $router->get('/', 'OrderController@index', ['auth']);
    $router->get('/{id}', 'OrderController@show', ['auth']);
    $router->post('/{id}/cancel', 'OrderController@cancel', ['auth', 'csrf']);
    $router->get('/{id}/select-pets', 'PetFoodController@selectPets', ['auth']);
    $router->post('/setup-food-tracking', 'PetFoodController@setupTracking', ['auth', 'csrf']);
});

// Vet routes
$router->group('/vet', function($router) {
    $router->get('/dashboard', 'VetController@dashboard', ['auth']);
    $router->get('/appointments/{id}/health-record', 'VetController@addHealthRecord', ['auth']);
    $router->post('/health-records', 'VetController@storeHealthRecord', ['auth', 'csrf']);
    $router->get('/health-records', 'VetController@healthRecords', ['auth']);
});

// ===========================================
// API ROUTES - MOBILE APP INTEGRATION
// ===========================================

$router->group('/api', function($router) {
    // Authentication API
    $router->post('/auth/login', 'ApiController@login');
    $router->post('/auth/register', 'ApiController@register');
    $router->post('/auth/logout', 'ApiController@logout');
    $router->get('/auth/me', 'ApiController@me');

    // Products API
    $router->get('/products', 'ApiController@products');
    $router->get('/products/{id}', 'ApiController@productDetail');
    $router->get('/categories', 'ApiController@categories');
    $router->get('/brands', 'ApiController@brands');

    // Cart API
    $router->get('/cart', 'ApiController@getCart');
    $router->post('/cart/add', 'ApiController@addToCart');
    $router->put('/cart/update', 'ApiController@updateCart');
    $router->delete('/cart/remove', 'ApiController@removeFromCart');
    $router->delete('/cart/clear', 'ApiController@clearCart');

    // Orders API
    $router->get('/orders', 'ApiController@orders');
    $router->get('/orders/{id}', 'ApiController@orderDetail');
    $router->post('/orders/create', 'ApiController@createOrder');

    // User Profile API
    $router->put('/profile', 'ApiController@updateProfile');
    $router->get('/favorites', 'ApiController@getFavorites');
    $router->post('/favorites/add', 'ApiController@addFavorite');
    $router->delete('/favorites/remove', 'ApiController@removeFavorite');

    // Admin API
    $router->get('/admin/dashboard-stats', 'ApiController@adminDashboardStats');

    // Vendor API
    $router->get('/vendor/dashboard', 'ApiController@vendorDashboard');
    $router->get('/vendor/products', 'ApiController@vendorProducts');

    // Vet API
    $router->get('/vet/appointments', 'ApiController@vetAppointments');

    // Appointment Slots API
    $router->get('/appointment-slots', 'ApiController@getAppointmentSlots');

    // Notification API
    $router->post('/notifications/register-token', 'ApiController@registerPushToken');
    $router->get('/notifications', 'ApiController@getNotifications');
    $router->put('/notifications/read', 'ApiController@markNotificationRead');
    $router->put('/notifications/read-all', 'ApiController@markAllNotificationsRead');

    // Payment API
    $router->get('/payment/methods', 'ApiController@getPaymentMethods');
    $router->post('/payment/methods', 'ApiController@addPaymentMethod');
    $router->post('/payment/intent', 'ApiController@createPaymentIntent');
    $router->post('/payment/process', 'ApiController@processPayment');
    
    // Lost Pets API
    $router->get('/api/lost-pets', 'ApiController@getLostPets');
    $router->get('/api/lost-pets/{id}', 'ApiController@getLostPetDetail');
    $router->post('/api/lost-pets/create', 'ApiController@createLostPet');
    $router->put('/api/lost-pets/{id}', 'ApiController@updateLostPet');
    
    // Breeding API
    $router->get('/api/breeding', 'ApiController@getBreedingPosts');
    $router->get('/api/breeding/{id}', 'ApiController@getBreedingDetail');
    $router->post('/api/breeding/create', 'ApiController@createBreedingPost');
    
    // Vets API
    $router->get('/api/vets', 'ApiController@getVets');
    $router->get('/api/vets/{id}', 'ApiController@getVetDetail');
    $router->post('/api/appointments/book', 'ApiController@bookAppointment');
    $router->get('/api/appointments/user', 'ApiController@getUserAppointments');
    $router->put('/api/appointments/{id}/cancel', 'ApiController@cancelAppointment');
    
    // Messaging API
    $router->get('/api/conversations', 'ApiController@getConversations');
    $router->get('/api/conversations/{id}/messages', 'ApiController@getMessages');
    $router->post('/api/conversations/create', 'ApiController@createConversation');
    $router->post('/api/messages/send', 'ApiController@sendMessage');
    
    // Reviews API
    $router->get('/api/products/{id}/reviews', 'ApiController@getProductReviews');
    $router->post('/api/reviews/submit', 'ApiController@submitReview');
    
    // Admin Management API
    $router->get('/api/admin/users', 'ApiController@adminGetUsers');
    $router->put('/api/admin/users/{id}/status', 'ApiController@adminUpdateUserStatus');
    $router->get('/api/admin/products', 'ApiController@adminGetProducts');
    $router->put('/api/admin/products/{id}/toggle-status', 'ApiController@adminToggleProductStatus');
    $router->get('/api/admin/orders', 'ApiController@adminGetOrders');
    $router->get('/api/admin/vendors', 'ApiController@adminGetVendors');
    $router->get('/api/admin/vets', 'ApiController@adminGetVets');
    
    // Vendor Extended API
    $router->get('/api/vendor/analytics', 'ApiController@vendorAnalytics');
    $router->get('/api/vendor/orders', 'ApiController@vendorGetOrders');
    $router->post('/api/vendor/products/create', 'ApiController@vendorCreateProduct');
    $router->put('/api/vendor/products/{id}', 'ApiController@vendorUpdateProduct');
    $router->delete('/api/vendor/products/{id}', 'ApiController@vendorDeleteProduct');
    
    // Social API
    $router->get('/api/social/feed', 'ApiController@getSocialFeed');
    $router->get('/api/social/users/{id}', 'ApiController@getUserProfile');
});

// Veteriner routes
$router->get('/vet', 'VetController@dashboard', ['vet']);
$router->group('/vet', function($router) {
    $router->get('/dashboard', 'VetController@dashboard', ['vet']);
    $router->get('/profile', 'VetController@profile', ['vet']);
    $router->post('/profile', 'VetController@updateProfile', ['vet', 'csrf']);
    $router->get('/appointments', 'VetController@appointments', ['vet']);
    $router->post('/appointments/{id}/status', 'VetController@updateAppointmentStatus', ['vet', 'csrf']);
    $router->get('/schedule', 'VetController@schedule', ['vet']);
    $router->post('/schedule', 'VetController@updateSchedule', ['vet', 'csrf']);
});

// Randevu routes
$router->get('/appointments', 'AppointmentController@index');
$router->get('/appointments/vet/{id}', 'AppointmentController@showVet');
$router->post('/appointments/book', 'AppointmentController@book', ['auth']);
$router->get('/appointments/my-appointments', 'AppointmentController@myAppointments', ['auth']);
$router->post('/appointments/{id}/cancel', 'AppointmentController@cancel', ['auth', 'csrf']);

// Appointment slot management
$router->post('/appointments/slots/generate/{vetId}', 'AppointmentSlotController@generateSlots', ['auth']);
$router->post('/appointments/slots/clear/{vetId}', 'AppointmentSlotController@clearSlots', ['auth']);
$router->post('/appointments/slots/regenerate/{vetId}', 'AppointmentSlotController@regenerateSlots', ['auth']);
$router->get('/appointments/slots/test/{vetId}', 'AppointmentSlotController@testGenerateSlots');

// Kayıp ilanları routes
$router->get('/lost-pets', 'LostPetController@index');
$router->get('/lost-pets/create', 'LostPetController@create', ['auth']);
$router->post('/lost-pets', 'LostPetController@store', ['auth', 'csrf']);
$router->get('/lost-pets/{id}', 'LostPetController@show');
$router->get('/lost-pets/{id}/edit', 'LostPetController@edit', ['auth']);
$router->post('/lost-pets/{id}', 'LostPetController@update', ['auth', 'csrf']);
$router->post('/lost-pets/{id}/found', 'LostPetController@markFound', ['auth', 'csrf']);

// Çiftleştirme ilanları routes
$router->get('/breeding', 'BreedingController@index');
$router->get('/breeding/create', 'BreedingController@create');
$router->post('/breeding', 'BreedingController@store', ['auth', 'csrf']);
$router->get('/breeding/{id}/edit', 'BreedingController@edit', ['auth']);
$router->post('/breeding/{id}', 'BreedingController@update', ['auth', 'csrf']);
$router->delete('/breeding/{id}', 'BreedingController@delete', ['auth', 'csrf']);
$router->get('/breeding/{id}', 'BreedingController@show');

// Sahiplendirme ilanları routes
$router->get('/adoption', 'AdoptionController@index');
$router->get('/adoption/create', 'AdoptionController@create', ['auth']);
$router->post('/adoption', 'AdoptionController@store', ['auth', 'csrf']);
$router->get('/adoption/my-adoptions', 'AdoptionController@myAdoptions', ['auth']);
$router->post('/adoption/{id}/status', 'AdoptionController@updateStatus', ['auth', 'csrf']);
$router->get('/adoption/{id}', 'AdoptionController@show');

// Admin routes
$router->get('/admin', 'AdminDashboardController@index');

$router->group('/admin', function($router) {
    $router->get('/', 'AdminDashboardController@index');
    
    // User management
    $router->get('/users', 'AdminDashboardController@users');
    $router->post('/users/{id}/status', 'AdminDashboardController@updateUserStatus', ['admin', 'csrf']);
    
    // Product management
    $router->get('/products', 'AdminDashboardController@products');
    $router->post('/products/{id}/status', 'AdminDashboardController@updateProductStatus', ['csrf']);
    
    // Order management
    $router->get('/orders', 'AdminDashboardController@orders');
    $router->get('/orders/{id}', 'AdminDashboardController@showOrder');
    $router->get('/orders/export/csv', 'AdminDashboardController@exportOrdersCsv');
    
    // Vendor management
    $router->get('/vendors', 'AdminDashboardController@vendors');
    $router->get('/vendors/{id}', 'AdminDashboardController@showVendor');
    $router->post('/vendors/{id}/approve', 'AdminDashboardController@approveVendor', ['csrf']);
    $router->post('/vendors/{id}/reject', 'AdminDashboardController@rejectVendor', ['csrf']);
    
    // Vet management
    $router->get('/vets', 'AdminDashboardController@vets');
    $router->get('/vets/{id}', 'AdminDashboardController@showVet');
    $router->post('/vets/{id}/approve', 'AdminDashboardController@approveVet', ['csrf']);
    $router->post('/vets/{id}/reject', 'AdminDashboardController@rejectVet', ['csrf']);
    
    // Brand management
    $router->get('/brands', 'AdminDashboardController@brands');
    $router->delete('/brands/{id}', 'AdminDashboardController@deleteBrand', ['csrf']);
    $router->post('/brands/{id}/toggle', 'AdminDashboardController@toggleBrandStatus', ['csrf']);
    
    // Review management
    $router->get('/reviews', 'AdminDashboardController@reviews');
    $router->post('/reviews/{id}/approve', 'AdminDashboardController@approveReview', ['csrf']);
    $router->post('/reviews/{id}/reject', 'AdminDashboardController@rejectReview', ['csrf']);
    
    // Audit logs
    $router->get('/audit-logs', 'AdminDashboardController@auditLogs');
            
            // Role management
            $router->get('/roles', 'AdminDashboardController@roles', ['admin']);
            $router->get('/roles/create', 'AdminDashboardController@createRole', ['admin']);
            $router->post('/roles', 'AdminDashboardController@storeRole', ['admin', 'csrf']);
            $router->get('/roles/{id}/edit', 'AdminDashboardController@editRole', ['admin']);
            $router->post('/roles/{id}', 'AdminDashboardController@updateRole', ['admin', 'csrf']);
            $router->delete('/roles/{id}', 'AdminDashboardController@deleteRole', ['admin', 'csrf']);
            
            // User role management
            $router->get('/users/{id}/roles', 'AdminDashboardController@userRoles', ['admin']);
            $router->post('/users/{id}/roles', 'AdminDashboardController@assignUserRole', ['admin', 'csrf']);
            $router->delete('/users/{id}/roles', 'AdminDashboardController@removeUserRole', ['admin', 'csrf']);
            
            // Bulk operations
            $router->post('/users/bulk', 'AdminDashboardController@bulkUpdateUsers', ['admin', 'csrf']);
            $router->post('/products/bulk', 'AdminDashboardController@bulkUpdateProducts', ['admin', 'csrf']);
            $router->post('/orders/bulk', 'AdminDashboardController@bulkUpdateOrders', ['admin', 'csrf']);
            
    // Live metrics API
    $router->get('/live/metrics', 'AdminDashboardController@getLiveMetrics');
    $router->get('/live/notifications', 'AdminDashboardController@getLiveNotifications');
    $router->get('/live/chart-data', 'AdminDashboardController@getLiveChartData');
        });

// Vendor routes
$router->group('/vendor', function($router) {
    $router->get('', 'VendorDashboardController@index', ['auth']);
    
    // Product management
    $router->get('/products', 'VendorDashboardController@products', ['auth']);
    $router->get('/products/create', 'VendorDashboardController@createProduct', ['auth']);
    $router->post('/products', 'VendorDashboardController@storeProduct', ['auth', 'csrf']);
    $router->get('/products/{id}/edit', 'VendorDashboardController@editProduct', ['auth']);
    $router->post('/products/{id}', 'VendorDashboardController@updateProduct', ['auth', 'csrf']);
    $router->delete('/products/{id}', 'VendorDashboardController@deleteProduct', ['auth', 'csrf']);
    
    // Order management
    $router->get('/orders', 'VendorDashboardController@orders', ['auth']);
    $router->get('/orders/{id}', 'VendorDashboardController@showOrder', ['auth']);
    $router->post('/orders/{id}/status', 'VendorDashboardController@updateOrderStatus', ['auth', 'csrf']);
    
    // Financial management
    $router->get('/finance', 'VendorDashboardController@finance', ['auth']);
    $router->get('/finance/export', 'VendorDashboardController@exportFinance', ['auth']);
    
    // Reports
    $router->get('/reports', 'VendorDashboardController@reports', ['auth']);
    $router->get('/reports/sales', 'VendorDashboardController@salesReport', ['auth']);
    
    // Settings
    $router->get('/settings', 'VendorDashboardController@settings', ['auth']);
    $router->post('/settings', 'VendorDashboardController@updateSettings', ['auth', 'csrf']);
    
    // Brand management
    $router->get('/brands', 'VendorDashboardController@brands', ['auth']);
    $router->get('/brands/create', 'VendorDashboardController@createBrand', ['auth']);
    $router->post('/brands', 'VendorDashboardController@storeBrand', ['auth', 'csrf']);
    $router->get('/brands/{id}/edit', 'VendorDashboardController@editBrand', ['auth']);
    $router->post('/brands/{id}', 'VendorDashboardController@updateBrand', ['auth', 'csrf']);
    $router->delete('/brands/{id}', 'VendorDashboardController@deleteBrand', ['auth', 'csrf']);
    
    // Notifications
    $router->get('/notifications', 'VendorDashboardController@notifications', ['auth']);
    
    // Advanced Notification System
    $router->get('/notifications', 'NotificationController@index', ['auth']);
    $router->get('/notifications/center', 'NotificationController@center', ['auth']);
    $router->post('/notifications/mark-read', 'NotificationController@markAsRead', ['auth', 'csrf']);
    $router->post('/notifications/mark-all-read', 'NotificationController@markAllAsRead', ['auth', 'csrf']);
    $router->post('/notifications/delete', 'NotificationController@deleteNotification', ['auth', 'csrf']);
    $router->get('/notifications/alerts', 'NotificationController@alerts', ['auth']);
    $router->get('/notifications/alerts/create', 'NotificationController@createAlert', ['auth']);
    $router->post('/notifications/alerts', 'NotificationController@storeAlert', ['auth', 'csrf']);
    $router->get('/notifications/reminders', 'NotificationController@reminders', ['auth']);
    $router->get('/notifications/reminders/create', 'NotificationController@createReminder', ['auth']);
    $router->post('/notifications/reminders', 'NotificationController@storeReminder', ['auth', 'csrf']);
    $router->get('/notifications/settings', 'NotificationController@settings', ['auth']);
    $router->post('/notifications/settings', 'NotificationController@updateSettings', ['auth', 'csrf']);
    $router->post('/notifications/send', 'NotificationController@sendNotification', ['auth', 'csrf']);
    $router->get('/notifications/analytics', 'NotificationController@analytics', ['auth']);
    
    // Performance and Optimization
    $router->get('/performance', 'PerformanceController@index', ['auth']);
    $router->get('/performance/seo', 'PerformanceController@seo', ['auth']);
    $router->post('/performance/seo', 'PerformanceController@updateSEO', ['auth', 'csrf']);
    $router->get('/performance/pagespeed', 'PerformanceController@pageSpeed', ['auth']);
    $router->post('/performance/pagespeed/test', 'PerformanceController@runPageSpeedTest', ['auth', 'csrf']);
    $router->get('/performance/ab-testing', 'PerformanceController@abTesting', ['auth']);
    $router->get('/performance/ab-testing/create', 'PerformanceController@createABTest', ['auth']);
    $router->post('/performance/ab-testing', 'PerformanceController@storeABTest', ['auth', 'csrf']);
    $router->get('/performance/cache', 'PerformanceController@cacheManagement', ['auth']);
    $router->post('/performance/cache', 'PerformanceController@updateCacheSettings', ['auth', 'csrf']);
    $router->post('/performance/cache/clear', 'PerformanceController@clearCache', ['auth', 'csrf']);
    $router->get('/performance/analytics', 'PerformanceController@analytics', ['auth']);
    $router->get('/performance/optimization', 'PerformanceController@optimization', ['auth']);
    $router->post('/performance/optimization/apply', 'PerformanceController@applyOptimization', ['auth', 'csrf']);
    
    // Security and Compliance
    $router->get('/security', 'SecurityController@index', ['auth']);
    $router->get('/security/dashboard', 'SecurityController@dashboard', ['auth']);
    $router->get('/security/settings', 'SecurityController@settings', ['auth']);
    $router->post('/security/settings', 'SecurityController@updateSecuritySettings', ['auth', 'csrf']);
    $router->get('/security/two-factor', 'SecurityController@twoFactor', ['auth']);
    $router->post('/security/two-factor/enable', 'SecurityController@enableTwoFactor', ['auth', 'csrf']);
    $router->post('/security/two-factor/disable', 'SecurityController@disableTwoFactor', ['auth', 'csrf']);
    $router->post('/security/two-factor/regenerate-codes', 'SecurityController@regenerateBackupCodes', ['auth', 'csrf']);
    $router->get('/security/compliance', 'SecurityController@compliance', ['auth']);
    $router->post('/security/compliance/generate-report', 'SecurityController@generateComplianceReport', ['auth', 'csrf']);
    $router->get('/security/audit', 'SecurityController@auditLogs', ['auth']);
    $router->get('/security/vulnerability', 'SecurityController@vulnerabilityScan', ['auth']);
    $router->post('/security/vulnerability/scan', 'SecurityController@runVulnerabilityScan', ['auth', 'csrf']);
    $router->get('/security/ip-whitelist', 'SecurityController@ipWhitelist', ['auth']);
    $router->post('/security/ip-whitelist/add', 'SecurityController@addIPToWhitelist', ['auth', 'csrf']);
    $router->post('/security/ip-whitelist/remove', 'SecurityController@removeIPFromWhitelist', ['auth', 'csrf']);
    $router->get('/security/analytics', 'SecurityController@analytics', ['auth']);
    
    // Multi-Platform Support
    $router->get('/multi-platform', 'MultiPlatformController@index', ['auth']);
    $router->get('/multi-platform/platforms', 'MultiPlatformController@platforms', ['auth']);
    $router->post('/multi-platform/platforms/connect', 'MultiPlatformController@connectPlatform', ['auth', 'csrf']);
    $router->post('/multi-platform/platforms/disconnect', 'MultiPlatformController@disconnectPlatform', ['auth', 'csrf']);
    $router->get('/multi-platform/sync', 'MultiPlatformController@sync', ['auth']);
    $router->post('/multi-platform/sync', 'MultiPlatformController@performSync', ['auth', 'csrf']);
    $router->get('/multi-platform/inventory', 'MultiPlatformController@inventory', ['auth']);
    $router->post('/multi-platform/inventory/rule', 'MultiPlatformController@updateInventoryRule', ['auth', 'csrf']);
    $router->get('/multi-platform/pricing', 'MultiPlatformController@pricing', ['auth']);
    $router->post('/multi-platform/pricing/rule', 'MultiPlatformController@updatePricingRule', ['auth', 'csrf']);
    $router->get('/multi-platform/orders', 'MultiPlatformController@orders', ['auth']);
    $router->get('/multi-platform/api', 'MultiPlatformController@api', ['auth']);
    $router->post('/multi-platform/api/generate-key', 'MultiPlatformController@generateAPIKey', ['auth', 'csrf']);
    $router->post('/multi-platform/api/revoke-key', 'MultiPlatformController@revokeAPIKey', ['auth', 'csrf']);
    $router->get('/multi-platform/analytics', 'MultiPlatformController@analytics', ['auth']);
    
    // Advanced Analytics
    $router->get('/analytics', 'AnalyticsController@index', ['auth']);
    $router->get('/analytics/export', 'AnalyticsController@exportAnalytics', ['auth']);
    
    // Marketing Tools
    $router->get('/marketing', 'MarketingController@index', ['auth']);
    $router->get('/marketing/promotions', 'MarketingController@promotions', ['auth']);
    $router->get('/marketing/promotions/create', 'MarketingController@createPromotion', ['auth']);
    $router->post('/marketing/promotions', 'MarketingController@storePromotion', ['auth', 'csrf']);
    $router->get('/marketing/coupons', 'MarketingController@coupons', ['auth']);
    $router->get('/marketing/coupons/create', 'MarketingController@createCoupon', ['auth']);
    $router->post('/marketing/coupons', 'MarketingController@storeCoupon', ['auth', 'csrf']);
    $router->get('/marketing/loyalty', 'MarketingController@loyalty', ['auth']);
    $router->post('/marketing/loyalty', 'MarketingController@updateLoyaltySettings', ['auth', 'csrf']);
    
    // Email Campaigns
    $router->get('/marketing/email-campaigns', 'MarketingController@emailCampaigns', ['auth']);
    $router->get('/marketing/email-campaigns/create', 'MarketingController@createEmailCampaign', ['auth']);
    $router->post('/marketing/email-campaigns', 'MarketingController@storeEmailCampaign', ['auth', 'csrf']);
    $router->get('/marketing/email-campaigns/{id}/edit', 'MarketingController@editEmailCampaign', ['auth']);
    $router->post('/marketing/email-campaigns/{id}', 'MarketingController@updateEmailCampaign', ['auth', 'csrf']);
    $router->delete('/marketing/email-campaigns/{id}', 'MarketingController@deleteEmailCampaign', ['auth', 'csrf']);
    
    // Social Media Management
    $router->get('/social-media', 'SocialMediaController@index', ['auth']);
    $router->get('/social-media/connect', 'SocialMediaController@connectAccount', ['auth']);
    $router->get('/social-media/oauth/callback', 'SocialMediaController@oauthCallback', ['auth']);
    $router->get('/social-media/posts/create', 'SocialMediaController@createPost', ['auth']);
    $router->post('/social-media/posts', 'SocialMediaController@storePost', ['auth', 'csrf']);
    $router->post('/social-media/posts/publish', 'SocialMediaController@publishPost', ['auth', 'csrf']);
    $router->get('/social-media/analytics', 'SocialMediaController@analytics', ['auth']);
    
    // AI and Automation
    $router->get('/ai-automation', 'AIAutomationController@index', ['auth']);
    $router->get('/ai-automation/pricing', 'AIAutomationController@pricingAutomation', ['auth']);
    $router->post('/ai-automation/pricing', 'AIAutomationController@updatePricingAutomation', ['auth', 'csrf']);
    $router->get('/ai-automation/inventory', 'AIAutomationController@inventoryAutomation', ['auth']);
    $router->get('/ai-automation/chatbot', 'AIAutomationController@chatbot', ['auth']);
    $router->post('/ai-automation/chatbot', 'AIAutomationController@updateChatbotSettings', ['auth', 'csrf']);
    $router->post('/ai-automation/chatbot/train', 'AIAutomationController@trainChatbot', ['auth', 'csrf']);
    $router->get('/ai-automation/insights', 'AIAutomationController@insights', ['auth']);
    
    // Advanced Financial Management
    $router->get('/advanced-finance', 'AdvancedFinanceController@index', ['auth']);
    $router->get('/advanced-finance/cashflow', 'AdvancedFinanceController@cashflow', ['auth']);
    $router->get('/advanced-finance/invoices', 'AdvancedFinanceController@invoices', ['auth']);
    $router->get('/advanced-finance/invoices/create', 'AdvancedFinanceController@createInvoice', ['auth']);
    $router->post('/advanced-finance/invoices', 'AdvancedFinanceController@storeInvoice', ['auth', 'csrf']);
    $router->get('/advanced-finance/taxes', 'AdvancedFinanceController@taxes', ['auth']);
    $router->get('/advanced-finance/expenses', 'AdvancedFinanceController@expenses', ['auth']);
    $router->post('/advanced-finance/expenses', 'AdvancedFinanceController@storeExpense', ['auth', 'csrf']);
    $router->get('/advanced-finance/reports', 'AdvancedFinanceController@reports', ['auth']);
    $router->get('/advanced-finance/reports/export', 'AdvancedFinanceController@exportReport', ['auth']);
    
    // Logistics and Supply Chain Management
    $router->get('/logistics', 'LogisticsController@index', ['auth']);
    $router->get('/logistics/shipping', 'LogisticsController@shipping', ['auth']);
    $router->get('/logistics/shipping/create', 'LogisticsController@createShipment', ['auth']);
    $router->post('/logistics/shipping', 'LogisticsController@storeShipment', ['auth', 'csrf']);
    $router->post('/logistics/shipping/status', 'LogisticsController@updateShipmentStatus', ['auth', 'csrf']);
    $router->get('/logistics/inventory', 'LogisticsController@inventory', ['auth']);
    $router->post('/logistics/inventory', 'LogisticsController@updateInventory', ['auth', 'csrf']);
    $router->get('/logistics/suppliers', 'LogisticsController@suppliers', ['auth']);
    $router->get('/logistics/suppliers/create', 'LogisticsController@createSupplier', ['auth']);
    $router->post('/logistics/suppliers', 'LogisticsController@storeSupplier', ['auth', 'csrf']);
    $router->get('/logistics/suppliers/{id}/edit', 'LogisticsController@editSupplier', ['auth']);
    $router->post('/logistics/suppliers/{id}', 'LogisticsController@updateSupplier', ['auth', 'csrf']);
    $router->get('/logistics/warehouses', 'LogisticsController@warehouses', ['auth']);
    $router->get('/logistics/warehouses/create', 'LogisticsController@createWarehouse', ['auth']);
    $router->post('/logistics/warehouses', 'LogisticsController@storeWarehouse', ['auth', 'csrf']);
    $router->get('/logistics/analytics', 'LogisticsController@analytics', ['auth']);
    
    // Visual Design and Media Management
    $router->get('/visual-design', 'VisualDesignController@index', ['auth']);
    $router->get('/visual-design/images', 'VisualDesignController@imageManager', ['auth']);
    $router->post('/visual-design/images', 'VisualDesignController@uploadImage', ['auth', 'csrf']);
    $router->post('/visual-design/images/delete', 'VisualDesignController@deleteImage', ['auth', 'csrf']);
    $router->get('/visual-design/banner-creator', 'VisualDesignController@bannerCreator', ['auth']);
    $router->get('/visual-design/banners', 'VisualDesignController@bannerCreator', ['auth']);
    $router->post('/visual-design/banners', 'VisualDesignController@createBanner', ['auth', 'csrf']);
    $router->get('/visual-design/ar-vr', 'VisualDesignController@arVrManager', ['auth']);
    $router->post('/visual-design/ar-vr', 'VisualDesignController@createARVRProject', ['auth', 'csrf']);
    $router->get('/visual-design/optimization', 'VisualDesignController@imageOptimization', ['auth']);
    $router->post('/visual-design/optimization', 'VisualDesignController@updateOptimizationSettings', ['auth', 'csrf']);
    $router->get('/visual-design/analytics', 'VisualDesignController@analytics', ['auth']);
    
    // Customer Relationship Management (CRM)
    $router->get('/crm', 'CRMController@index', ['auth']);
    $router->get('/crm/tickets', 'CRMController@tickets', ['auth']);
    $router->get('/crm/tickets/create', 'CRMController@createTicket', ['auth']);
    $router->post('/crm/tickets', 'CRMController@storeTicket', ['auth', 'csrf']);
    $router->get('/crm/tickets/view', 'CRMController@viewTicket', ['auth']);
    $router->post('/crm/tickets/reply', 'CRMController@replyTicket', ['auth', 'csrf']);
    $router->post('/crm/tickets/status', 'CRMController@updateTicketStatus', ['auth', 'csrf']);
    $router->get('/crm/customers', 'CRMController@customers', ['auth']);
    $router->get('/crm/customers/profile', 'CRMController@customerProfile', ['auth']);
    $router->get('/crm/feedback', 'CRMController@feedback', ['auth']);
    $router->post('/crm/feedback/respond', 'CRMController@respondToFeedback', ['auth', 'csrf']);
    $router->get('/crm/live-chat', 'CRMController@liveChat', ['auth']);
    $router->post('/crm/live-chat/message', 'CRMController@sendChatMessage', ['auth', 'csrf']);
    $router->get('/crm/automation', 'CRMController@automation', ['auth']);
    $router->post('/crm/automation', 'CRMController@createAutomationRule', ['auth', 'csrf']);
    $router->get('/crm/analytics', 'CRMController@analytics', ['auth']);
    $router->get('/crm/bulk-message', 'CRMController@bulkMessage', ['auth']);
    $router->post('/crm/bulk-message', 'CRMController@sendBulkMessage', ['auth', 'csrf']);
});

// Search routes
$router->get('/search', 'SearchController@index');

// Payment routes
$router->group('/payment', function($router) {
    $router->post('/process/{orderId}', 'PaymentController@process', ['auth', 'csrf']);
    $router->get('/callback', 'PaymentController@callback');
    $router->get('/success', 'PaymentController@success');
    $router->get('/fail', 'PaymentController@fail');
    $router->post('/refund/{orderId}', 'PaymentController@refund', ['auth', 'csrf']);
});

// Advanced appointment routes
$router->group('/appointments/advanced', function($router) {
    $router->post('/generate-slots/{vetId}', 'AdvancedAppointmentController@generateSlots', ['vet', 'csrf']);
    $router->post('/block-slots/{vetId}', 'AdvancedAppointmentController@blockSlots', ['vet', 'csrf']);
    $router->post('/unblock-slots/{vetId}', 'AdvancedAppointmentController@unblockSlots', ['vet', 'csrf']);
    $router->get('/slots/{vetId}', 'AdvancedAppointmentController@getSlots');
    $router->post('/book', 'AdvancedAppointmentController@bookAdvancedAppointment', ['auth', 'csrf']);
    $router->post('/no-show/{appointmentId}', 'AdvancedAppointmentController@markNoShow', ['vet', 'csrf']);
    $router->post('/cancel/{appointmentId}', 'AdvancedAppointmentController@cancelWithRules', ['auth', 'csrf']);
});

// Map routes
$router->group('/api/map', function($router) {
    $router->get('/vets', 'MapController@vets');
    $router->get('/emergency-vets', 'MapController@emergencyVets');
    $router->get('/lost-pets', 'MapController@lostPets');
    $router->get('/search-nearby', 'MapController@searchNearby');
    $router->get('/directions', 'MapController@getDirections');
    $router->get('/geocode', 'MapController@geocode');
    $router->get('/reverse-geocode', 'MapController@reverseGeocode');
});

// Messaging routes
$router->group('/messaging', function($router) {
    $router->get('/', 'MessagingController@index', ['auth']);
    $router->get('/conversation/{id}', 'MessagingController@show', ['auth']);
    $router->post('/message', 'MessagingController@store', ['auth', 'csrf']);
    $router->post('/upload-attachment', 'MessagingController@uploadAttachment', ['auth', 'csrf']);
    $router->post('/product-inquiry', 'MessagingController@startProductInquiry', ['auth', 'csrf']);
    $router->post('/vet-consultation', 'MessagingController@startVetConsultation', ['auth', 'csrf']);
    $router->post('/mark-read/{id}', 'MessagingController@markAsRead', ['auth', 'csrf']);
    $router->post('/close/{id}', 'MessagingController@closeConversation', ['auth', 'csrf']);
    $router->get('/unread-count', 'MessagingController@getUnreadCount', ['auth']);
    $router->get('/recent-messages', 'MessagingController@getRecentMessages', ['auth']);
});

// Coupon routes
$router->group('/coupons', function($router) {
    $router->post('/validate', 'CouponController@validateCoupon');
    $router->get('/available', 'CouponController@getAvailableCoupons');
});

// Admin coupon management
$router->group('/admin/coupons', function($router) {
    $router->get('/', 'CouponController@index', ['admin']);
    $router->get('/create', 'CouponController@create', ['admin']);
    $router->post('/', 'CouponController@store', ['admin', 'csrf']);
    $router->get('/{id}/edit', 'CouponController@edit', ['admin']);
    $router->post('/{id}', 'CouponController@update', ['admin', 'csrf']);
    $router->delete('/{id}', 'CouponController@destroy', ['admin', 'csrf']);
    $router->post('/{id}/toggle-status', 'CouponController@toggleStatus', ['admin', 'csrf']);
    $router->get('/{id}/usage', 'CouponController@usage', ['admin']);
});

// Favorites and follows routes
$router->get('/favorites', 'FavoritesController@index', ['auth']);
$router->group('/favorites', function($router) {
    $router->get('/', 'FavoritesController@index', ['auth']);
    $router->post('/toggle/{itemType}/{itemId}', 'FavoritesController@toggle', ['auth', 'csrf']);
    $router->get('/check/{itemType}/{itemId}', 'FavoritesController@check', ['auth']);
    $router->get('/popular/{itemType}', 'FavoritesController@getPopular');
});

$router->group('/follows', function($router) {
    $router->get('/', 'FavoritesController@follows', ['auth']);
    $router->post('/toggle/{followableType}/{followableId}', 'FavoritesController@toggleFollow', ['auth', 'csrf']);
    $router->get('/check/{followableType}/{followableId}', 'FavoritesController@checkFollow', ['auth']);
    $router->get('/popular/{followableType}', 'FavoritesController@getPopularFollowables');
    $router->get('/notifications', 'FavoritesController@followNotifications', ['auth']);
    $router->post('/notifications/{id}/read', 'FavoritesController@markFollowNotificationAsRead', ['auth', 'csrf']);
    $router->post('/notifications/mark-all-read', 'FavoritesController@markAllFollowNotificationsAsRead', ['auth', 'csrf']);
    $router->get('/stats', 'FavoritesController@getFollowStats', ['auth']);
});

// Vendor dashboard V2 routes
$router->group('/vendor/v2', function($router) {
    $router->get('/dashboard', 'VendorDashboardV2Controller@dashboard', ['vendor']);
    $router->get('/analytics', 'VendorDashboardV2Controller@analytics', ['vendor']);
    $router->get('/reports', 'VendorDashboardV2Controller@reports', ['vendor']);
    $router->get('/export-report', 'VendorDashboardV2Controller@exportReport', ['vendor']);
    $router->get('/chart-data', 'VendorDashboardV2Controller@getChartData', ['vendor']);
    $router->get('/top-customers', 'VendorDashboardV2Controller@getTopCustomers', ['vendor']);
    $router->get('/product-performance', 'VendorDashboardV2Controller@getProductPerformance', ['vendor']);
});

// Admin dashboard V2 routes
$router->group('/admin/v2', function($router) {
    $router->get('/dashboard', 'AdminDashboardV2Controller@dashboard', ['admin']);
    $router->get('/analytics', 'AdminDashboardV2Controller@analytics', ['admin']);
    $router->get('/reports', 'AdminDashboardV2Controller@reports', ['admin']);
    $router->get('/export-report', 'AdminDashboardV2Controller@exportReport', ['admin']);
    $router->get('/chart-data', 'AdminDashboardV2Controller@getChartData', ['admin']);
    $router->get('/system-health', 'AdminDashboardV2Controller@getSystemHealth', ['admin']);
    $router->get('/audit-logs', 'AdminDashboardV2Controller@getAuditLogs', ['admin']);
});

// Analytics routes
$router->group('/analytics', function($router) {
    $router->get('/', 'AnalyticsController@dashboard');
    $router->get('/dashboard', 'AnalyticsController@dashboard');
    $router->get('/user-behavior', 'AnalyticsController@userBehavior', ['auth']);
    $router->get('/ecommerce', 'AnalyticsController@ecommerce', ['auth']);
    $router->get('/performance', 'AnalyticsController@performance', ['auth']);
    $router->get('/export', 'AnalyticsController@export', ['auth']);
    $router->get('/realtime', 'AnalyticsController@realtime', ['auth']);
    $router->get('/summary', 'AnalyticsController@summary', ['auth']);
    
    // Analytics tracking (AJAX)
    $router->post('/track-page-view', 'AnalyticsController@trackPageView');
    $router->post('/track-action', 'AnalyticsController@trackAction');
    $router->post('/track-ecommerce', 'AnalyticsController@trackEcommerce');
});

// AI routes
$router->group('/ai', function($router) {
    // AI Assistant Index
    $router->get('/', function() {
        \Core\View::render('ai/index', [], [
            'title' => 'AI Asistan',
            'site_name' => 'PetShop Marketplace',
            'site_description' => '7/24 akıllı destek ile evcil hayvanınızın ihtiyaçlarını karşılayın'
        ]);
    });
    
    // Recommendations
    $router->get('/recommendations', 'AIController@recommendations');
    $router->get('/recommendations/products', 'AIController@getProductRecommendations', ['auth']);
    $router->get('/recommendations/vets', 'AIController@getVetRecommendations', ['auth']);
    $router->get('/recommendations/breeding', 'AIController@getBreedingRecommendations');
    
    // Image recognition
    $router->post('/detect-breed', 'AIController@detectPetBreed');
    $router->post('/find-lost-pets', 'AIController@findSimilarLostPets');
    $router->post('/recognize-product', 'AIController@recognizeProduct');
    
    // Smart search
    $router->get('/search', 'AIController@smartSearch');
    $router->post('/search', 'AIController@smartSearch');
    $router->get('/search/suggestions', 'AIController@getSearchSuggestions');
    $router->post('/search/voice', 'AIController@voiceSearch');
    
        // Chatbot - Admin training routes first (more specific)
        $router->get('/chatbot/training', 'AIController@chatbotTraining');
        $router->get('/chatbot/training/history', 'AIController@getTrainingHistory');
        $router->post('/chatbot/train', 'AIController@trainChatbot');
        $router->get('/chatbot/faqs', 'AIController@getAllFAQs');
        $router->get('/chatbot/patterns', 'AIController@getAllPatterns');
        $router->post('/chatbot/faq/delete', 'AIController@deleteFAQ');
        $router->post('/chatbot/pattern/delete', 'AIController@deletePattern');
        
        // Chatbot - General routes
        $router->get('/chatbot', 'AIController@chatbot');
        $router->post('/chatbot', 'AIController@chatbot');
        $router->get('/chatbot/history', 'AIController@getChatbotHistory', ['auth']);
        $router->get('/chatbot/faq', 'AIController@getFAQ');
        $router->post('/chatbot/faq', 'AIController@addFAQ');
    
    // AI analytics
    $router->get('/analytics', 'AIController@getAnalytics', ['auth']);
});

// Social features routes
$router->group('/social', function($router) {
    // User profiles
    $router->get('/profile', 'SocialController@profile');
    $router->get('/profile/{id}', 'SocialController@profile');
    $router->get('/profile/edit', 'SocialController@editProfile', ['auth']);
    $router->post('/profile/edit', 'SocialController@editProfile', ['auth', 'csrf']);
    
    // Forum
    $router->get('/forum', 'SocialController@forum');
    $router->get('/forum/post/{id}', 'SocialController@forumPost');
    $router->get('/forum/create', 'SocialController@createForumPost', ['auth']);
    $router->post('/forum/create', 'SocialController@createForumPost', ['auth', 'csrf']);
    $router->post('/forum/reply/{id}', 'SocialController@replyForumPost', ['auth', 'csrf']);
    
    // Events
    $router->get('/events', 'SocialController@events');
    $router->get('/events/create', 'SocialController@createEvent', ['auth']);
    $router->post('/events/create', 'SocialController@createEvent', ['auth', 'csrf']);
    $router->post('/events/register/{id}', 'SocialController@registerForEvent', ['auth']);
    
    // Groups
    $router->get('/groups', 'SocialController@groups');
    $router->get('/groups/create', 'SocialController@createGroup', ['auth']);
    $router->post('/groups/create', 'SocialController@createGroup', ['auth', 'csrf']);
    $router->post('/groups/join/{id}', 'SocialController@joinGroup', ['auth']);
    
    // Social feed
    $router->get('/feed', 'SocialController@feed');
    $router->get('/feed/create', 'SocialController@createSocialPost', ['auth']);
    $router->post('/feed/create', 'SocialController@createSocialPost', ['auth', 'csrf']);
    $router->post('/feed/like/{id}', 'SocialController@togglePostLike', ['auth']);
    $router->post('/feed/share/{id}', 'SocialController@sharePost', ['auth', 'csrf']);
    
    // Analytics
    $router->get('/analytics', 'SocialController@analytics', ['admin']);
});

// Notification routes
$router->get('/notifications', 'NotificationController@index');
$router->group('/notifications', function($router) {
    $router->get('/unread-count', 'NotificationController@getUnreadCount', ['auth']);
    $router->post('/mark-read/{id}', 'NotificationController@markAsRead', ['auth']);
    $router->post('/mark-all-read', 'NotificationController@markAllAsRead', ['auth']);
    $router->post('/register-token', 'NotificationController@registerDeviceToken', ['auth']);
    $router->post('/unregister-token', 'NotificationController@unregisterDeviceToken', ['auth']);
    $router->get('/preferences', 'NotificationController@getPreferences', ['auth']);
    $router->post('/preferences', 'NotificationController@updatePreferences', ['auth', 'csrf']);
    $router->get('/analytics', 'NotificationController@getAnalytics', ['admin']);
});

// API routes for AJAX requests
$router->group('/api', function($router) {
    $router->get('/categories', 'ApiController@categories');
    $router->get('/products/search', 'ApiController@searchProducts');
    $router->post('/cart/add', 'ApiController@addToCart');
    $router->get('/cart/count', 'ApiController@cartCount');
    $router->get('/appointments/available-slots', 'ApiController@availableSlots', ['auth']);
});

// V4 Features routes
$router->group('/blockchain', function($router) {
    $router->get('/nft', 'BlockchainController@nft');
    $router->get('/crypto-payments', 'BlockchainController@cryptoPayments');
    $router->post('/mint-nft', 'BlockchainController@mintNft', ['auth', 'csrf']);
});

$router->group('/vr-ar', function($router) {
    $router->get('/experience', 'VRARController@experience');
    $router->get('/3d-models', 'VRARController@models3d');
    $router->get('/virtual-adoption', 'VRARController@virtualAdoption');
});

$router->group('/iot', function($router) {
    $router->get('/devices', 'IoTController@devices');
    $router->get('/dashboard', 'IoTController@dashboard');
    $router->post('/connect-device', 'IoTController@connectDevice', ['auth', 'csrf']);
});

// 404 handler
$router->get('{path}', function() {
    http_response_code(404);
    View::render('errors.404');
});
