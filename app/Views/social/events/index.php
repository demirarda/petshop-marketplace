<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Etkinlikler</h1>
        <a href="/social/events/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Etkinlik Oluştur
        </a>
    </div>

    <!-- Events Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($events as $event): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            <div class="p-6">
                <div class="flex justify-between items-start mb-3">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <?= htmlspecialchars($event['title']) ?>
                    </h3>
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        Açık
                    </span>
                </div>
                
                <p class="text-gray-600 mb-4">
                    <?= htmlspecialchars($event['description']) ?>
                </p>
                
                <div class="space-y-2 text-sm text-gray-500">
                    <div class="flex items-center">
                        <span class="mr-2">📍</span>
                        <?= htmlspecialchars($event['location']) ?>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-2">📅</span>
                        <?= date('d.m.Y', strtotime($event['event_date'])) ?>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-2">🕒</span>
                        <?= $event['start_time'] ?>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-2">👥</span>
                        <?= $event['attendee_count'] ?>/<?= $event['max_attendees'] ?> katılımcı
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: <?= ($event['attendee_count'] / $event['max_attendees']) * 100 ?>%"></div>
                    </div>
                </div>
                
                <div class="mt-4 flex space-x-2">
                    <button class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700">
                        Katıl
                    </button>
                    <button class="bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300">
                        Detay
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Upcoming Events -->
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Yaklaşan Etkinlikler</h2>
        <div class="bg-blue-50 rounded-lg p-6">
            <p class="text-blue-800">
                🎉 <strong>Pet Festival 2025</strong> - 25 Ekim 2025<br>
                📍 Atatürk Parkı, İstanbul<br>
                🕒 10:00 - 18:00
            </p>
        </div>
    </div>

    <!-- Past Events -->
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Geçmiş Etkinlikler</h2>
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">Veteriner Hekim Semineri</span>
                    <span class="text-sm text-gray-500">15 Eylül 2025</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">Köpek Eğitimi Workshop</span>
                    <span class="text-sm text-gray-500">8 Eylül 2025</span>
                </div>
            </div>
        </div>
    </div>
</div>
