<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Chatbot Eğitimi' ?> - PetShop Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#DC2626",
                        "background-light": "#F9FAFB",
                        "background-dark": "#1F2937",
                    },
                    fontFamily: {
                        display: ["Public Sans"],
                    },
                },
            },
        };
    </script>
    <style>
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #DC2626;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
    <!-- Toast Notification Container -->
    <div id="toast-container"></div>

    <div class="min-h-screen">
        <!-- Header with Navigation -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center gap-4">
                        <a href="/admin" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Chatbot Eğitimi</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="/ai/chatbot" target="_blank" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-red-600">
                            <i class="fas fa-comments mr-2"></i>Chatbot'u Test Et
                        </a>
                        <button onclick="loadStatistics()" class="px-4 py-2 text-sm font-medium bg-red-600 text-white rounded-lg hover:bg-red-700">
                            <i class="fas fa-chart-bar mr-2"></i>İstatistikler
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Statistics Cards -->
            <div id="statistics" class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 hidden">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Toplam FAQ</p>
                            <p id="stat-faqs" class="text-2xl font-bold text-gray-900 dark:text-white mt-1">-</p>
                        </div>
                        <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                            <i class="fas fa-question-circle text-blue-600 dark:text-blue-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Toplam Pattern</p>
                            <p id="stat-patterns" class="text-2xl font-bold text-gray-900 dark:text-white mt-1">-</p>
                        </div>
                        <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                            <i class="fas fa-code text-green-600 dark:text-green-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Toplam Kullanım</p>
                            <p id="stat-usage" class="text-2xl font-bold text-gray-900 dark:text-white mt-1">-</p>
                        </div>
                        <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                            <i class="fas fa-chart-line text-yellow-600 dark:text-yellow-400 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Eğitim Sayısı</p>
                            <p id="stat-trainings" class="text-2xl font-bold text-gray-900 dark:text-white mt-1">-</p>
                        </div>
                        <div class="p-3 bg-red-100 dark:bg-red-900 rounded-full">
                            <i class="fas fa-graduation-cap text-red-600 dark:text-red-400 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex space-x-8 px-6" aria-label="Tabs">
                        <button onclick="showTab('faq')" id="tab-faq" class="tab-button py-4 px-1 border-b-2 font-medium text-sm text-red-600 border-red-600">
                            <i class="fas fa-question-circle mr-2"></i>FAQ Ekleme
                        </button>
                        <button onclick="showTab('pattern')" id="tab-pattern" class="tab-button py-4 px-1 border-b-2 font-medium text-sm text-gray-500 dark:text-gray-400 border-transparent hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300">
                            <i class="fas fa-code mr-2"></i>Pattern Ekleme
                        </button>
                        <button onclick="showTab('list')" id="tab-list" class="tab-button py-4 px-1 border-b-2 font-medium text-sm text-gray-500 dark:text-gray-400 border-transparent hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300">
                            <i class="fas fa-list mr-2"></i>Mevcut Veriler
                        </button>
                        <button onclick="showTab('history')" id="tab-history" class="tab-button py-4 px-1 border-b-2 font-medium text-sm text-gray-500 dark:text-gray-400 border-transparent hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300">
                            <i class="fas fa-history mr-2"></i>Eğitim Geçmişi
                        </button>
                    </nav>
                </div>
            </div>

            <!-- FAQ Tab -->
            <div id="content-faq" class="tab-content">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                            <i class="fas fa-plus-circle text-red-600 mr-2"></i>Yeni FAQ Ekle
                        </h2>
                        <button onclick="showFAQExamples()" class="text-sm text-gray-600 dark:text-gray-400 hover:text-red-600">
                            <i class="fas fa-lightbulb mr-1"></i>Örnekler
                        </button>
                    </div>
                    <form id="faq-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <i class="fas fa-folder mr-1"></i>Kategori
                                </label>
                                <select name="category" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="general">Genel</option>
                                    <option value="sipariş">Sipariş</option>
                                    <option value="kargo">Kargo</option>
                                    <option value="iade">İade</option>
                                    <option value="veteriner">Veteriner</option>
                                    <option value="ürün">Ürün</option>
                                    <option value="köpek">Köpek Bakımı</option>
                                    <option value="kedi">Kedi Bakımı</option>
                                    <option value="kuş">Kuş Bakımı</option>
                                    <option value="balık">Balık Bakımı</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <i class="fas fa-key mr-1"></i>Anahtar Kelimeler
                                </label>
                                <input type="text" name="keywords" 
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                       placeholder="köpek, mama, beslenme, seçim">
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>Virgülle ayırın - Bu kelimeler soru eşleştirmesini geliştirir
                                </p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-question mr-1"></i>Soru
                            </label>
                            <input type="text" name="question" required 
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                   placeholder="Örn: Köpek maması nasıl seçilir?">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-comment-dots mr-1"></i>Cevap
                            </label>
                            <textarea name="answer" required rows="6"
                                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 resize-none"
                                      placeholder="Detaylı cevabı buraya yazın..."></textarea>
                            <div class="mt-2 flex items-center justify-between">
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-lightbulb mr-1"></i>Emoji kullanabilir ve \n ile satır atlayabilirsiniz
                                </p>
                                <span id="answer-length" class="text-xs text-gray-400">0 karakter</span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" id="faq-submit-btn" class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                                <i class="fas fa-plus mr-2"></i>FAQ Ekle ve Eğit
                            </button>
                            <button type="button" onclick="testFAQ()" class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
                                <i class="fas fa-flask mr-2"></i>Test Et
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Pattern Tab -->
            <div id="content-pattern" class="tab-content hidden">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold mb-6 text-gray-900 dark:text-white">
                        <i class="fas fa-code text-red-600 mr-2"></i>Yeni Pattern Ekle
                    </h2>
                    <form id="pattern-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <i class="fas fa-tag mr-1"></i>Intent Adı
                                </label>
                                <input type="text" name="intent_name" required list="intent-suggestions"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                       placeholder="Örn: product_search, pet_care_dog">
                                <datalist id="intent-suggestions">
                                    <option value="product_search">
                                    <option value="pet_care_dog">
                                    <option value="pet_care_cat">
                                    <option value="vet_appointment">
                                    <option value="vet_emergency">
                                    <option value="how_to_order">
                                    <option value="order_status">
                                </datalist>
                                <p class="text-xs text-gray-500 mt-1">Intent, pattern'in hangi kategoriye ait olduğunu belirtir</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <i class="fas fa-sort-numeric-down mr-1"></i>Öncelik (0-100)
                                </label>
                                <input type="number" name="priority" value="0" min="0" max="100"
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                <p class="text-xs text-gray-500 mt-1">Yüksek öncelik önce kontrol edilir</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-search mr-1"></i>Pattern (Eşleşecek Metin)
                            </label>
                            <input type="text" name="pattern" required 
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                   placeholder="Örn: köpek maması, kedi bakımı">
                            <p class="text-xs text-gray-500 mt-1">Bu metin kullanıcı mesajında geçtiğinde pattern eşleşir</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <i class="fas fa-reply mr-1"></i>Cevap
                            </label>
                            <textarea name="response" required rows="4"
                                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 resize-none"
                                      placeholder="Bu pattern eşleştiğinde verilecek cevap..."></textarea>
                        </div>
                        <button type="submit" id="pattern-submit-btn" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                            <i class="fas fa-plus mr-2"></i>Pattern Ekle ve Eğit
                        </button>
                    </form>
                </div>
            </div>

            <!-- List Tab -->
            <div id="content-list" class="tab-content hidden">
                <div class="space-y-6">
                    <!-- Search and Filter -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <input type="text" id="search-faqs" placeholder="FAQ ara..." 
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <select id="filter-category" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="">Tüm Kategoriler</option>
                                    <option value="general">Genel</option>
                                    <option value="köpek">Köpek</option>
                                    <option value="kedi">Kedi</option>
                                </select>
                            </div>
                            <div>
                                <button onclick="loadFAQs()" class="w-full px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600">
                                    <i class="fas fa-sync-alt mr-2"></i>Yenile
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- FAQs List -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                                <i class="fas fa-question-circle text-red-600 mr-2"></i>Mevcut FAQs
                            </h2>
                            <span id="faq-count" class="badge bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">0 FAQ</span>
                        </div>
                        <div id="faqs-list" class="space-y-4">
                            <div class="text-center py-8">
                                <div class="loading-spinner mx-auto"></div>
                                <p class="text-gray-500 mt-4">Yükleniyor...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Patterns List -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                                <i class="fas fa-code text-red-600 mr-2"></i>Mevcut Patterns
                            </h2>
                            <span id="pattern-count" class="badge bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">0 Pattern</span>
                        </div>
                        <div id="patterns-list" class="space-y-4">
                            <div class="text-center py-8">
                                <div class="loading-spinner mx-auto"></div>
                                <p class="text-gray-500 mt-4">Yükleniyor...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Tab -->
            <div id="content-history" class="tab-content hidden">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                            <i class="fas fa-history text-red-600 mr-2"></i>Eğitim Geçmişi
                        </h2>
                        <button onclick="loadHistory()" class="px-4 py-2 text-sm bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600">
                            <i class="fas fa-sync-alt mr-2"></i>Yenile
                        </button>
                    </div>
                    <div id="history-list" class="space-y-4">
                        <div class="text-center py-8">
                            <div class="loading-spinner mx-auto"></div>
                            <p class="text-gray-500 mt-4">Yükleniyor...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toast Notification System
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast bg-${type === 'success' ? 'green' : 'red'}-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            `;
            document.getElementById('toast-container').appendChild(toast);
            setTimeout(() => toast.remove(), 5000);
        }

        // Tab Management
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-button').forEach(el => {
                el.classList.remove('text-red-600', 'border-red-600');
                el.classList.add('text-gray-500', 'dark:text-gray-400', 'border-transparent');
            });

            // Show selected tab
            document.getElementById('content-' + tabName).classList.remove('hidden');
            const button = document.getElementById('tab-' + tabName);
            button.classList.add('text-red-600', 'border-red-600');
            button.classList.remove('text-gray-500', 'dark:text-gray-400', 'border-transparent');

            // Load data if needed
            if (tabName === 'list') {
                loadFAQs();
                loadPatterns();
            } else if (tabName === 'history') {
                loadHistory();
            }
        }

        // Answer length counter
        document.addEventListener('DOMContentLoaded', () => {
            const answerTextarea = document.querySelector('textarea[name="answer"]');
            const answerLength = document.getElementById('answer-length');
            if (answerTextarea && answerLength) {
                answerTextarea.addEventListener('input', () => {
                    answerLength.textContent = answerTextarea.value.length + ' karakter';
                });
            }
        });

        // FAQ Form
        document.getElementById('faq-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('faq-submit-btn');
            const originalHtml = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading-spinner mx-auto"></div> Kaydediliyor...';
            
            const formData = new FormData(e.target);
            const data = {
                type: 'faq',
                category: formData.get('category'),
                question: formData.get('question'),
                answer: formData.get('answer'),
                keywords: formData.get('keywords') ? formData.get('keywords').split(',').map(k => k.trim()).filter(k => k) : []
            };

            try {
                const response = await fetch('/ai/chatbot/train', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('FAQ başarıyla eklendi!', 'success');
                    e.target.reset();
                    document.getElementById('answer-length').textContent = '0 karakter';
                    if (document.getElementById('tab-list').classList.contains('text-red-600')) {
                        loadFAQs();
                    }
                    loadStatistics();
                } else {
                    showToast('Hata: ' + (result.error || 'Bilinmeyen hata'), 'error');
                }
            } catch (error) {
                showToast('Hata: ' + error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            }
        });

        // Pattern Form
        document.getElementById('pattern-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('pattern-submit-btn');
            const originalHtml = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading-spinner mx-auto"></div> Kaydediliyor...';
            
            const formData = new FormData(e.target);
            const data = {
                type: 'pattern',
                intent_name: formData.get('intent_name'),
                pattern: formData.get('pattern'),
                response: formData.get('response'),
                priority: parseInt(formData.get('priority'))
            };

            try {
                const response = await fetch('/ai/chatbot/train', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast('Pattern başarıyla eklendi!', 'success');
                    e.target.reset();
                    if (document.getElementById('tab-list').classList.contains('text-red-600')) {
                        loadPatterns();
                    }
                    loadStatistics();
                } else {
                    showToast('Hata: ' + (result.error || 'Bilinmeyen hata'), 'error');
                }
            } catch (error) {
                showToast('Hata: ' + error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            }
        });

        // Load FAQs
        async function loadFAQs() {
            const list = document.getElementById('faqs-list');
            list.innerHTML = '<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="text-gray-500 mt-4">Yükleniyor...</p></div>';
            
            try {
                const response = await fetch('/ai/chatbot/faqs');
                const result = await response.json();
                
                if (result.success && result.faqs.length > 0) {
                    const searchTerm = document.getElementById('search-faqs')?.value.toLowerCase() || '';
                    const filterCategory = document.getElementById('filter-category')?.value || '';
                    
                    let filteredFAQs = result.faqs.filter(faq => {
                        const matchSearch = !searchTerm || 
                            faq.question.toLowerCase().includes(searchTerm) ||
                            faq.answer.toLowerCase().includes(searchTerm);
                        const matchCategory = !filterCategory || faq.category === filterCategory;
                        return matchSearch && matchCategory;
                    });
                    
                    document.getElementById('faq-count').textContent = `${filteredFAQs.length} FAQ`;
                    
                    list.innerHTML = filteredFAQs.map(faq => {
                        const keywords = faq.keywords ? JSON.parse(faq.keywords) : [];
                        return `
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-5 hover:shadow-md transition">
                                <div class="flex justify-between items-start gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="badge bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300">${faq.category}</span>
                                            ${keywords.length > 0 ? `<span class="badge bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs">
                                                <i class="fas fa-key mr-1"></i>${keywords.length} anahtar kelime
                                            </span>` : ''}
                                        </div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">${escapeHtml(faq.question)}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">${escapeHtml(faq.answer)}</p>
                                        <div class="flex items-center gap-4 text-xs text-gray-500">
                                            <span><i class="fas fa-chart-line mr-1"></i>Kullanım: ${faq.usage_count} kez</span>
                                            <span><i class="fas fa-calendar mr-1"></i>${formatDate(faq.created_at)}</span>
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <button onclick="editFAQ(${faq.id})" class="px-3 py-2 text-sm bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-800 transition">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteFAQ(${faq.id})" class="px-3 py-2 text-sm bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded hover:bg-red-200 dark:hover:bg-red-800 transition">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    list.innerHTML = '<div class="text-center py-12"><i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i><p class="text-gray-500">Henüz FAQ eklenmemiş</p></div>';
                    document.getElementById('faq-count').textContent = '0 FAQ';
                }
            } catch (error) {
                list.innerHTML = '<div class="text-center py-8"><p class="text-red-600"><i class="fas fa-exclamation-circle mr-2"></i>Yükleme hatası: ' + error.message + '</p></div>';
            }
        }

        // Load Patterns
        async function loadPatterns() {
            const list = document.getElementById('patterns-list');
            list.innerHTML = '<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="text-gray-500 mt-4">Yükleniyor...</p></div>';
            
            try {
                const response = await fetch('/ai/chatbot/patterns');
                const result = await response.json();
                
                if (result.success && result.patterns.length > 0) {
                    document.getElementById('pattern-count').textContent = `${result.patterns.length} Pattern`;
                    
                    list.innerHTML = result.patterns.map(pattern => `
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-5 hover:shadow-md transition">
                            <div class="flex justify-between items-start gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="badge bg-purple-100 dark:bg-purple-900 text-purple-700 dark:text-purple-300">${pattern.intent_name}</span>
                                        <span class="badge bg-orange-100 dark:bg-orange-900 text-orange-700 dark:text-orange-300">
                                            <i class="fas fa-sort-numeric-down mr-1"></i>Öncelik: ${pattern.priority}
                                        </span>
                                    </div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">
                                        <i class="fas fa-search text-gray-400 mr-2"></i>Pattern: ${escapeHtml(pattern.pattern)}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">${escapeHtml(pattern.response)}</p>
                                    <div class="flex items-center gap-4 text-xs text-gray-500">
                                        <span><i class="fas fa-chart-line mr-1"></i>Kullanım: ${pattern.usage_count} kez</span>
                                        <span><i class="fas fa-calendar mr-1"></i>${formatDate(pattern.created_at)}</span>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <button onclick="editPattern(${pattern.id})" class="px-3 py-2 text-sm bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-800 transition">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deletePattern(${pattern.id})" class="px-3 py-2 text-sm bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded hover:bg-red-200 dark:hover:bg-red-800 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `).join('');
                } else {
                    list.innerHTML = '<div class="text-center py-12"><i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i><p class="text-gray-500">Henüz pattern eklenmemiş</p></div>';
                    document.getElementById('pattern-count').textContent = '0 Pattern';
                }
            } catch (error) {
                list.innerHTML = '<div class="text-center py-8"><p class="text-red-600"><i class="fas fa-exclamation-circle mr-2"></i>Yükleme hatası: ' + error.message + '</p></div>';
            }
        }

        // Load History
        async function loadHistory() {
            const list = document.getElementById('history-list');
            list.innerHTML = '<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="text-gray-500 mt-4">Yükleniyor...</p></div>';
            
            try {
                const response = await fetch('/ai/chatbot/training/history');
                const result = await response.json();
                
                if (result.success && result.history.length > 0) {
                    list.innerHTML = result.history.map(h => {
                        const data = JSON.parse(h.data || '{}');
                        const typeIcon = h.training_type === 'faq' ? 'fa-question-circle' : 'fa-code';
                        const typeColor = h.training_type === 'faq' ? 'blue' : 'purple';
                        return `
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex items-start gap-4">
                                    <div class="p-3 bg-${typeColor}-100 dark:bg-${typeColor}-900 rounded-full">
                                        <i class="fas ${typeIcon} text-${typeColor}-600 dark:text-${typeColor}-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="badge bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">${h.training_type}</span>
                                            <span class="text-sm text-gray-500">${h.trainer_name || 'Sistem'}</span>
                                        </div>
                                        <p class="font-medium text-gray-900 dark:text-white">
                                            ${h.training_type === 'faq' ? escapeHtml(data.question || '') : escapeHtml(data.pattern || '')}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-2">
                                            <i class="fas fa-clock mr-1"></i>${formatDateTime(h.created_at)}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    list.innerHTML = '<div class="text-center py-12"><i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i><p class="text-gray-500">Henüz eğitim geçmişi yok</p></div>';
                }
            } catch (error) {
                list.innerHTML = '<div class="text-center py-8"><p class="text-red-600"><i class="fas fa-exclamation-circle mr-2"></i>Yükleme hatası: ' + error.message + '</p></div>';
            }
        }

        // Load Statistics
        async function loadStatistics() {
            try {
                const [faqsRes, patternsRes, historyRes] = await Promise.all([
                    fetch('/ai/chatbot/faqs'),
                    fetch('/ai/chatbot/patterns'),
                    fetch('/ai/chatbot/training/history')
                ]);
                
                const faqs = await faqsRes.json();
                const patterns = await patternsRes.json();
                const history = await historyRes.json();
                
                const totalUsage = (faqs.success ? faqs.faqs.reduce((sum, f) => sum + (f.usage_count || 0), 0) : 0) +
                                  (patterns.success ? patterns.patterns.reduce((sum, p) => sum + (p.usage_count || 0), 0) : 0);
                
                document.getElementById('stat-faqs').textContent = faqs.success ? faqs.faqs.length : '0';
                document.getElementById('stat-patterns').textContent = patterns.success ? patterns.patterns.length : '0';
                document.getElementById('stat-usage').textContent = totalUsage;
                document.getElementById('stat-trainings').textContent = history.success ? history.history.length : '0';
                
                document.getElementById('statistics').classList.remove('hidden');
            } catch (error) {
                console.error('Statistics load error:', error);
            }
        }

        // Delete Functions
        async function deleteFAQ(id) {
            if (!confirm('Bu FAQ\'yi silmek istediğinizden emin misiniz?')) return;
            
            try {
                const response = await fetch('/ai/chatbot/faq/delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ faq_id: id })
                });
                const result = await response.json();
                if (result.success) {
                    showToast('FAQ silindi!', 'success');
                    loadFAQs();
                    loadStatistics();
                } else {
                    showToast('Hata: Silme başarısız', 'error');
                }
            } catch (error) {
                showToast('Hata: ' + error.message, 'error');
            }
        }

        async function deletePattern(id) {
            if (!confirm('Bu pattern\'i silmek istediğinizden emin misiniz?')) return;
            
            try {
                const response = await fetch('/ai/chatbot/pattern/delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pattern_id: id })
                });
                const result = await response.json();
                if (result.success) {
                    showToast('Pattern silindi!', 'success');
                    loadPatterns();
                    loadStatistics();
                } else {
                    showToast('Hata: Silme başarısız', 'error');
                }
            } catch (error) {
                showToast('Hata: ' + error.message, 'error');
            }
        }

        // Edit Functions (placeholder - implement later)
        function editFAQ(id) {
            showToast('Düzenleme özelliği yakında eklenecek!', 'error');
        }

        function editPattern(id) {
            showToast('Düzenleme özelliği yakında eklenecek!', 'error');
        }

        // Test FAQ
        async function testFAQ() {
            const question = document.querySelector('input[name="question"]').value;
            if (!question) {
                showToast('Lütfen önce bir soru girin', 'error');
                return;
            }
            
            try {
                const response = await fetch('/ai/chatbot', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `message=${encodeURIComponent(question)}`
                });
                const result = await response.json();
                alert('Test Sonucu:\n\n' + result.response);
            } catch (error) {
                showToast('Test hatası: ' + error.message, 'error');
            }
        }

        // Show FAQ Examples
        function showFAQExamples() {
            const examples = [
                { category: 'köpek', question: 'Yavru köpek ne kadar mama yemeli?', answer: 'Yavru köpekler günde 4-6 küçük öğün beslenmelidir. Yüksek proteinli, yavru köpeklere özel formüle edilmiş mama tercih edin. Ağırlığa göre günlük mama miktarı hesaplanmalıdır.', keywords: 'yavru, köpek, mama, beslenme' },
                { category: 'kedi', question: 'Kedim tuvalet eğitimi nasıl yapılır?', answer: 'Kedi tuvalet eğitimi için kum kabı her zaman temiz olmalı, evin sakin bir yerinde bulunmalıdır. Kedileriniz kadar kum kabı bulundurun. Düzenli temizleyin.', keywords: 'kedi, tuvalet, eğitim, kum' }
            ];
            
            const randomExample = examples[Math.floor(Math.random() * examples.length)];
            document.querySelector('select[name="category"]').value = randomExample.category;
            document.querySelector('input[name="question"]').value = randomExample.question;
            document.querySelector('textarea[name="answer"]').value = randomExample.answer;
            document.querySelector('input[name="keywords"]').value = randomExample.keywords;
            
            showToast('Örnek veriler yüklendi!', 'success');
        }

        // Helper Functions
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('tr-TR', { day: 'numeric', month: 'long', year: 'numeric' });
        }

        function formatDateTime(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString('tr-TR');
        }

        // Search and Filter
        document.getElementById('search-faqs')?.addEventListener('input', loadFAQs);
        document.getElementById('filter-category')?.addEventListener('change', loadFAQs);

        // Load statistics on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadStatistics();
        });
    </script>
</body>
</html>
