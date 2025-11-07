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
        showToast('Test hatası: ' + error.message', 'error');
    }
}

// Show FAQ Examples
function showFAQExamples() {
    const examples = [
        { category: 'köpek', question: 'Yavru köpek ne kadar mama yemeli?', answer: 'Yavru köpekler günde 4-6 küçük öğün beslenmelidir...', keywords: 'yavru, köpek, mama, beslenme' },
        { category: 'kedi', question: 'Kedim tuvalet eğitimi nasıl yapılır?', answer: 'Kedi tuvalet eğitimi için kum kabı her zaman temiz olmalıdır...', keywords: 'kedi, tuvalet, eğitim, kum' }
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

