<!-- Modern AI Chatbot Page -->
<div class="bg-white dark:bg-slate-900 font-display text-gray-800 dark:text-gray-200">
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <div class="flex h-full grow flex-col">
            <!-- Custom Header -->
            <header class="flex items-center justify-between whitespace-nowrap border-b border-gray-200 dark:border-slate-800 px-10 py-3">
                <div class="flex items-center gap-4 text-gray-900 dark:text-white">
                    <div class="h-8 w-8 text-red-500">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white"><?= $site_name ?? 'PetPal' ?></h2>
                </div>
                <div class="flex flex-1 justify-end gap-4 items-center">
                    <button class="flex cursor-pointer items-center justify-center rounded-full h-10 w-10 bg-white dark:bg-slate-900 hover:bg-gray-100 dark:hover:bg-slate-800 text-gray-600 dark:text-gray-400">
                        <span class="material-symbols-outlined text-2xl">help</span>
                    </button>
                    <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC7JgFJU5lqFm2DSFXQUJBTR3Q8II3ugHmY3YTw6PUz23q_wEHJec24xn5UJNivY7LROR6KafWO4ICnA0fB7rM_oVrCE-9MFAYdfbH27UCwgoxrdmnSGb1G52plWdu9VnHb7W2G4Cb70BnYXSRlbCGC5ZYVvdi2MSbzNYJ7wLZG-txLVA8AG4ZeHQZp4IvTv8scwdWuR6jzKjNXw72m5l-pngsfN87677hVxaLL8s6ZD-B1s3MlNRp5DCaxvlmWFpkHfgpUwI6kd04");'></div>
                </div>
            </header>

            <!-- Main Chat Area -->
            <div class="px-4 md:px-10 lg:px-40 flex flex-1 justify-center py-8 bg-slate-50 dark:bg-slate-950">
                <div class="w-full max-w-2xl flex flex-col gap-6">
                    <!-- Title -->
                    <div class="text-center">
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white"><?= $title ?? 'AI Asistan' ?></h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-2"><?= $site_description ?? 'Yapay zeka destekli müşteri hizmetleri asistanımızla sohbet edin' ?></p>
                    </div>

                    <!-- Chat Container -->
                    <div class="border rounded-xl shadow-sm bg-white dark:bg-slate-900 dark:border-slate-800 flex flex-col h-[600px]">
                        <!-- Chat Header -->
                        <div class="flex items-center gap-4 px-4 py-3 border-b dark:border-slate-800">
                            <div class="relative">
                                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full h-12 w-12" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAM02eZZI71Tmg4zoMM7sE1XY32CnJbjL_w6Byjt0BTkjQ4vqVTCsxQAS2WiDjUDfjlR67DLqV7d-qM-uFPLrjWz52MQJSUVcciBQ5YylOr_SVgdoUEII41JEZQz5SJalKJtRH83HP0f20BX2P0vzu49e0lANhng6MdtADGT6rBtN67HexkX0YoVDJ7q0sB2H3CjjI39u15QyMs3pDytdGiLrMfGm-OgovxImGo2akrwSRsoVmbEpjB2waWPjGFgDiTRhKfEGoiQIg");'></div>
                                <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 border-2 border-white dark:border-slate-900"></span>
                            </div>
                            <div class="flex flex-col">
                                <p class="font-semibold text-gray-900 dark:text-white"><?= $site_name ?? 'PetShop AI Asistan' ?></p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <?php if (isset($ai_status['available']) && $ai_status['available']): ?>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                            AI Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="w-2 h-2 bg-yellow-500 rounded-full"></span>
                                            Kural Tabanlı
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>

                        <!-- Messages Container -->
                        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4">
                            <!-- Welcome Message -->
                            <div class="flex items-end gap-3">
                                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full w-8 h-8 shrink-0" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCbX9gkngTVaaftSwg97BB8ZKbCaMvilaYmufhneUoSkK2C8ETSZSJ1qPUPeU2lUfnyF8OdiNhRSPZH-hfSJPX5JY2SF9gUXjCgQQk4ONYiXVVG-xnuIGRbE68QV3l7vZOFgsjqpY5mmaRy_A7rkCX-M0bBPQ_FKC8oHjGPydaVkUQ5IhGMeKDX2Op16OUJTel1nEAiqVua2ITLYI5YTPTUrRWqziBI0QOPe-0wMdUWD2kc7PamylsuUp0kX4uGTIXs14HvV9MxYWI");'></div>
                                <div class="flex flex-col gap-1 items-start">
                                    <p class="text-xs text-gray-500 dark:text-gray-400"><?= $site_name ?? 'PetShop AI Asistan' ?></p>
                                    <p class="rounded-lg px-4 py-2 bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-gray-200 max-w-xs">Merhaba! Ben <?= $site_name ?? 'PetShop AI asistanınız' ?>. Size nasıl yardımcı olabilirim? Ürünler, veterinerler, randevular veya diğer konularda sorularınızı sorabilirsiniz.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Input Area -->
                        <div class="p-4 border-t dark:border-slate-800">
                            <form id="chat-form" class="flex items-center gap-2">
                                <input type="text" id="message-input" 
                                       class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg bg-slate-100 dark:bg-slate-800 text-gray-800 dark:text-gray-200 focus:outline-0 focus:ring-2 focus:ring-red-500 h-12 placeholder:text-gray-500 dark:placeholder:text-gray-400 p-3 text-base border-transparent focus:border-red-500" 
                                       placeholder="Mesajınızı yazın..." 
                                       required>
                                <button type="submit" id="send-button" 
                                        class="flex min-w-[48px] h-12 w-12 cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-red-500 text-white text-sm font-bold tracking-[0.015em] hover:bg-red-600 transition-colors">
                                    <span class="material-symbols-outlined">send</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Quick Questions -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white px-4 pb-2">Hızlı Sorular</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4">
                            <button class="quick-question flex w-full items-center justify-center rounded-lg h-12 px-4 bg-red-500/10 dark:bg-red-500/20 text-red-500 hover:bg-red-500/20 dark:hover:bg-red-500/30 text-sm font-medium transition-colors" data-question="Ürünlerinizi nasıl sipariş edebilirim?">
                                <span>Ürünlerinizi nasıl sipariş edebilirim?</span>
                            </button>
                            <button class="quick-question flex w-full items-center justify-center rounded-lg h-12 px-4 bg-red-500/10 dark:bg-red-500/20 text-red-500 hover:bg-red-500/20 dark:hover:bg-red-500/30 text-sm font-medium transition-colors" data-question="Veteriner randevusu nasıl alabilirim?">
                                <span>Veteriner randevusu nasıl alabilirim?</span>
                            </button>
                            <button class="quick-question flex w-full items-center justify-center rounded-lg h-12 px-4 bg-red-500/10 dark:bg-red-500/20 text-red-500 hover:bg-red-500/20 dark:hover:bg-red-500/30 text-sm font-medium transition-colors" data-question="Ödeme yöntemleri nelerdir?">
                                <span>Ödeme yöntemleri nelerdir?</span>
                            </button>
                            <button class="quick-question flex w-full items-center justify-center rounded-lg h-12 px-4 bg-red-500/10 dark:bg-red-500/20 text-red-500 hover:bg-red-500/20 dark:hover:bg-red-500/30 text-sm font-medium transition-colors" data-question="Kargo süresi ne kadar?">
                                <span>Kargo süresi ne kadar?</span>
                            </button>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white px-4 pb-2">Sık Sorulan Sorular</h3>
                        <div class="flex flex-col p-4 gap-3">
                            <details class="flex flex-col rounded-lg border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 group" open="">
                                <summary class="flex cursor-pointer items-center justify-between gap-4 py-3 list-none">
                                    <p class="font-medium text-gray-800 dark:text-gray-200">Ürün siparişimi nasıl takip edebilirim?</p>
                                    <span class="material-symbols-outlined text-gray-600 dark:text-gray-400 group-open:rotate-180 transition-transform">expand_more</span>
                                </summary>
                                <p class="text-gray-600 dark:text-gray-400 pb-3">
                                    Siparişinizi takip etmek için "Hesabım" bölümünden "Siparişlerim" sayfasına gidin. Burada tüm siparişlerinizin durumunu görebilirsiniz.
                                </p>
                            </details>
                            <details class="flex flex-col rounded-lg border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 group">
                                <summary class="flex cursor-pointer items-center justify-between gap-4 py-3 list-none">
                                    <p class="font-medium text-gray-800 dark:text-gray-200">Veteriner randevumu iptal edebilir miyim?</p>
                                    <span class="material-symbols-outlined text-gray-600 dark:text-gray-400 group-open:rotate-180 transition-transform">expand_more</span>
                                </summary>
                                <p class="text-gray-600 dark:text-gray-400 pb-3">
                                    Evet, randevunuzu 24 saat öncesine kadar iptal edebilirsiniz. "Randevularım" sayfasından iptal işlemini gerçekleştirebilirsiniz.
                                </p>
                            </details>
                            <details class="flex flex-col rounded-lg border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 group">
                                <summary class="flex cursor-pointer items-center justify-between gap-4 py-3 list-none">
                                    <p class="font-medium text-gray-800 dark:text-gray-200">Hangi ödeme yöntemlerini kabul ediyorsunuz?</p>
                                    <span class="material-symbols-outlined text-gray-600 dark:text-gray-400 group-open:rotate-180 transition-transform">expand_more</span>
                                </summary>
                                <p class="text-gray-600 dark:text-gray-400 pb-3">
                                    Kredi kartı, banka kartı, kapıda ödeme ve banka havalesi yöntemlerini kabul ediyoruz. Ayrıca kripto para ödemeleri de desteklenmektedir.
                                </p>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const chatMessages = document.getElementById('chat-messages');
    const sendButton = document.getElementById('send-button');

    // Chat form submission
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = messageInput.value.trim();
        if (message) {
            sendMessage(message);
            messageInput.value = '';
        }
    });

    // Quick question buttons
    document.querySelectorAll('.quick-question').forEach(btn => {
        btn.addEventListener('click', function() {
            const question = this.dataset.question;
            sendMessage(question);
        });
    });

    // Send message function
    function sendMessage(message) {
        // Add user message to chat
        addMessage(message, 'user');
        
        // Show typing indicator
        showTypingIndicator();
        
        // Disable input
        sendButton.disabled = true;
        messageInput.disabled = true;
        
        // Send to AI endpoint
        fetch('/ai/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: 'message=' + encodeURIComponent(message)
        })
        .then(response => response.json())
        .then(data => {
            // Remove typing indicator
            removeTypingIndicator();
            
            if (data.response) {
                addMessage(data.response, 'bot');
                
                // Show AI status indicator if available
                if (data.ai_used !== undefined) {
                    showAIStatus(data.ai_used, data.response_time);
                }
            } else {
                addMessage('Üzgünüm, şu anda size yardımcı olamıyorum. Lütfen daha sonra tekrar deneyin.', 'bot');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            removeTypingIndicator();
            addMessage('Bir hata oluştu. Lütfen tekrar deneyin.', 'bot');
        })
        .finally(() => {
            // Re-enable input
            sendButton.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        });
    }

    // Add message to chat with new design
    function addMessage(message, sender) {
        const messageDiv = document.createElement('div');
        
        if (sender === 'user') {
            messageDiv.className = 'flex items-end gap-3 justify-end';
            messageDiv.innerHTML = `
                <div class="flex flex-col gap-1 items-end">
                    <p class="text-xs text-gray-500 dark:text-gray-400">You</p>
                    <p class="rounded-lg px-4 py-2 bg-red-500 text-white max-w-xs">${escapeHtml(message)}</p>
                </div>
                <div class="bg-red-500 rounded-full w-8 h-8 shrink-0 flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-sm">person</span>
                </div>
            `;
        } else {
            messageDiv.className = 'flex items-end gap-3';
            messageDiv.innerHTML = `
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full w-8 h-8 shrink-0" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCbX9gkngTVaaftSwg97BB8ZKbCaMvilaYmufhneUoSkK2C8ETSZSJ1qPUPeU2lUfnyF8OdiNhRSPZH-hfSJPX5JY2SF9gUXjCgQQk4ONYiXVVG-xnuIGRbE68QV3l7vZOFgsjqpY5mmaRy_A7rkCX-M0bBPQ_FKC8oHjGPydaVkUQ5IhGMeKDX2Op16OUJTel1nEAiqVua2ITLYI5YTPTUrRWqziBI0QOPe-0wMdUWD2kc7PamylsuUp0kX4uGTIXs14HvV9MxYWI");'></div>
                <div class="flex flex-col gap-1 items-start">
                    <p class="text-xs text-gray-500 dark:text-gray-400"><?= $site_name ?? 'PetShop AI Asistan' ?></p>
                    <p class="rounded-lg px-4 py-2 bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-gray-200 max-w-xs">${message}</p>
                </div>
            `;
        }
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Show typing indicator with new design
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.id = 'typing-indicator';
        typingDiv.className = 'flex items-end gap-3';
        typingDiv.innerHTML = `
            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full w-8 h-8 shrink-0" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCbX9gkngTVaaftSwg97BB8ZKbCaMvilaYmufhneUoSkK2C8ETSZSJ1qPUPeU2lUfnyF8OdiNhRSPZH-hfSJPX5JY2SF9gUXjCgQQk4ONYiXVVG-xnuIGRbE68QV3l7vZOFgsjqpY5mmaRy_A7rkCX-M0bBPQ_FKC8oHjGPydaVkUQ5IhGMeKDX2Op16OUJTel1nEAiqVua2ITLYI5YTPTUrRWqziBI0QOPe-0wMdUWD2kc7PamylsuUp0kX4uGTIXs14HvV9MxYWI");'></div>
            <div class="flex flex-col gap-1 items-start">
                <p class="text-xs text-gray-500 dark:text-gray-400"><?= $site_name ?? 'PetShop AI Asistan' ?></p>
                <div class="rounded-lg px-4 py-2 bg-gray-100 dark:bg-slate-800">
                    <div class="flex space-x-1">
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            </div>
        `;
        
        chatMessages.appendChild(typingDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Remove typing indicator
    function removeTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // Show AI status indicator
    function showAIStatus(aiUsed, responseTime) {
        if (!responseTime) return;
        
        const statusDiv = document.createElement('div');
        statusDiv.className = 'flex justify-center mt-2';
        statusDiv.innerHTML = `
            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                <span class="w-2 h-2 rounded-full ${aiUsed ? 'bg-green-500' : 'bg-yellow-500'}"></span>
                <span>${aiUsed ? 'AI' : 'Kural Tabanlı'} • ${responseTime}ms</span>
            </div>
        `;
        
        // Add to the last bot message
        const lastMessage = chatMessages.lastElementChild;
        if (lastMessage && lastMessage.querySelector('.flex.flex-col.gap-1.items-start')) {
            lastMessage.appendChild(statusDiv);
        }
    }

    // Escape HTML function
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Focus on input
    messageInput.focus();
});
</script>