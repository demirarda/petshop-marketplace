<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Analytics Dashboard</h1>
            <p class="text-gray-600 mt-2">Platform performansı ve kullanıcı davranışları hakkında detaylı analizler</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Sayfa Görüntülemeleri</p>
                        <p class="text-2xl font-bold text-gray-900" id="page-views-count">-</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Aktif Kullanıcılar</p>
                        <p class="text-2xl font-bold text-gray-900" id="active-users-count">-</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Toplam Siparişler</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-orders-count">-</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Toplam Gelir</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-revenue">-</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- User Behavior Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kullanıcı Davranışları</h3>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <canvas id="user-behavior-chart"></canvas>
                </div>
            </div>

            <!-- E-commerce Performance -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">E-ticaret Performansı</h3>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <canvas id="ecommerce-chart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Top Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">En Popüler Ürünler</h3>
                <div id="top-products-list" class="space-y-3">
                    <!-- Products will be loaded here -->
                </div>
            </div>

            <!-- Top Categories -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">En Popüler Kategoriler</h3>
                <div id="top-categories-list" class="space-y-3">
                    <!-- Categories will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Time Period Selector -->
        <div class="flex justify-center mb-8">
            <div class="inline-flex rounded-lg border border-gray-200">
                <button class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-l-lg period-btn" data-period="7d">
                    7 Gün
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border-l border-gray-200 period-btn" data-period="30d">
                    30 Gün
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border-l border-gray-200 rounded-r-lg period-btn" data-period="90d">
                    90 Gün
                </button>
            </div>
        </div>

        <!-- Detailed Analytics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Detaylı Analizler</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600" id="bounce-rate">-</p>
                    <p class="text-sm text-gray-500">Bounce Rate</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600" id="conversion-rate">-</p>
                    <p class="text-sm text-gray-500">Conversion Rate</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-purple-600" id="avg-session-duration">-</p>
                    <p class="text-sm text-gray-500">Avg Session Duration</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentPeriod = '30d';
    let userBehaviorChart = null;
    let ecommerceChart = null;

    // Period button event listeners
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            document.querySelectorAll('.period-btn').forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-white', 'text-gray-700');
            });
            this.classList.add('bg-blue-600', 'text-white');
            this.classList.remove('bg-white', 'text-gray-700');
            
            currentPeriod = this.dataset.period;
            loadAnalyticsData();
        });
    });

    // Load analytics data
    function loadAnalyticsData() {
        fetch(`/analytics/summary?period=${currentPeriod}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateDashboard(data.analytics);
                }
            })
            .catch(error => {
                console.error('Error loading analytics:', error);
                // Show mock data for demo
                showMockData();
            });
    }

    // Update dashboard with real data
    function updateDashboard(analytics) {
        document.getElementById('page-views-count').textContent = analytics.page_views || 0;
        document.getElementById('active-users-count').textContent = analytics.active_users || 0;
        document.getElementById('total-orders-count').textContent = analytics.total_orders || 0;
        document.getElementById('total-revenue').textContent = '₺' + (analytics.total_revenue || 0).toLocaleString();
        
        document.getElementById('bounce-rate').textContent = (analytics.bounce_rate || 0) + '%';
        document.getElementById('conversion-rate').textContent = (analytics.conversion_rate || 0) + '%';
        document.getElementById('avg-session-duration').textContent = analytics.avg_session_duration || '0m';

        // Update charts
        updateCharts(analytics);
        updateTopContent(analytics);
    }

    // Show mock data for demo
    function showMockData() {
        const mockData = {
            page_views: 12543,
            active_users: 892,
            total_orders: 234,
            total_revenue: 45678,
            bounce_rate: 35.2,
            conversion_rate: 2.8,
            avg_session_duration: '4m 32s',
            user_behavior: {
                labels: ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'],
                data: [120, 190, 300, 500, 200, 300, 450]
            },
            ecommerce: {
                labels: ['Ürünler', 'Kategoriler', 'Sepet', 'Ödeme'],
                data: [65, 59, 80, 81]
            },
            top_products: [
                { name: 'Köpek Maması', views: 1200 },
                { name: 'Kedi Kumu', views: 980 },
                { name: 'Oyuncak', views: 750 }
            ],
            top_categories: [
                { name: 'Mamalar', views: 3200 },
                { name: 'Oyuncaklar', views: 2100 },
                { name: 'Bakım', views: 1800 }
            ]
        };
        
        updateDashboard(mockData);
    }

    // Update charts
    function updateCharts(data) {
        // User Behavior Chart
        const userBehaviorCtx = document.getElementById('user-behavior-chart').getContext('2d');
        if (userBehaviorChart) {
            userBehaviorChart.destroy();
        }
        userBehaviorChart = new Chart(userBehaviorCtx, {
            type: 'line',
            data: {
                labels: data.user_behavior?.labels || ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'],
                datasets: [{
                    label: 'Sayfa Görüntülemeleri',
                    data: data.user_behavior?.data || [0, 0, 0, 0, 0, 0, 0],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // E-commerce Chart
        const ecommerceCtx = document.getElementById('ecommerce-chart').getContext('2d');
        if (ecommerceChart) {
            ecommerceChart.destroy();
        }
        ecommerceChart = new Chart(ecommerceCtx, {
            type: 'doughnut',
            data: {
                labels: data.ecommerce?.labels || ['Ürünler', 'Kategoriler', 'Sepet', 'Ödeme'],
                datasets: [{
                    data: data.ecommerce?.data || [0, 0, 0, 0],
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(16, 185, 129)',
                        'rgb(245, 158, 11)',
                        'rgb(139, 92, 246)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Update top content lists
    function updateTopContent(data) {
        // Top Products
        const topProductsContainer = document.getElementById('top-products-list');
        topProductsContainer.innerHTML = '';
        if (data.top_products) {
            data.top_products.forEach((product, index) => {
                const productDiv = document.createElement('div');
                productDiv.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg';
                productDiv.innerHTML = `
                    <div class="flex items-center">
                        <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">${index + 1}</span>
                        <span class="font-medium text-gray-900">${product.name}</span>
                    </div>
                    <span class="text-sm text-gray-500">${product.views} görüntüleme</span>
                `;
                topProductsContainer.appendChild(productDiv);
            });
        }

        // Top Categories
        const topCategoriesContainer = document.getElementById('top-categories-list');
        topCategoriesContainer.innerHTML = '';
        if (data.top_categories) {
            data.top_categories.forEach((category, index) => {
                const categoryDiv = document.createElement('div');
                categoryDiv.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg';
                categoryDiv.innerHTML = `
                    <div class="flex items-center">
                        <span class="w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">${index + 1}</span>
                        <span class="font-medium text-gray-900">${category.name}</span>
                    </div>
                    <span class="text-sm text-gray-500">${category.views} görüntüleme</span>
                `;
                topCategoriesContainer.appendChild(categoryDiv);
            });
        }
    }

    // Initial load
    loadAnalyticsData();
});
</script>
