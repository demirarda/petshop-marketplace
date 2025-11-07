<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Asistan - PetShop Marketplace</title>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Public+Sans:wght@400;500;700;900" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <script>
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                primary: "#10B981",
                "background-light": "#F9FAFB",
                "background-dark": "#1F2937",
                "card-light": "#FFFFFF",
                "card-dark": "#374151",
                "text-light": "#111827",
                "text-dark": "#F9FAFB",
                "accent-light": "#34D399",
                "accent-dark": "#059669"
              },
              fontFamily: {
                display: ["Public Sans"],
              },
              borderRadius: {
                DEFAULT: "0.25rem",
                lg: "0.5rem",
                xl: "0.75rem",
                full: "9999px"
              },
            },
          },
        };
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-2">
                        <div class="h-8 w-8 rounded-lg bg-primary flex items-center justify-center">
                            <i class="fas fa-paw text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900 dark:text-white">PetShop</span>
                    </a>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-primary">Ana Sayfa</a>
                    <a href="/products/catalog" class="text-gray-600 hover:text-primary">Ürünler</a>
                    <a href="/appointments" class="text-gray-600 hover:text-primary">Randevular</a>
                    <a href="/lost-pets" class="text-gray-600 hover:text-primary">Kayıp Petler</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-purple-100 to-purple-200 rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-robot text-purple-600 text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">AI Asistan</h1>
            <p class="text-xl text-gray-600 dark:text-gray-300">7/24 akıllı destek ile evcil hayvanınızın ihtiyaçlarını karşılayın</p>
        </div>

        <!-- Features -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-brain text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Akıllı Öneriler</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">Pet'inizin yaşı, ırkı ve sağlık durumuna göre kişiselleştirilmiş öneriler alın.</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-utensils text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Beslenme Takibi</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">AI destekli mama takibi ile pet'inizin beslenme ihtiyaçlarını optimize edin.</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-heartbeat text-yellow-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Sağlık İzleme</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">Pet'inizin sağlık durumunu takip edin ve erken uyarılar alın.</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-comments text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">7/24 Destek</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">Her zaman yanınızda olan AI asistanınızla anında yardım alın.</p>
            </div>
        </div>

        <!-- Chat Interface -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">AI Asistan ile Sohbet</h3>
            <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 mb-4 h-64 overflow-y-auto bg-gray-50 dark:bg-gray-700">
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-robot text-purple-600 text-sm"></i>
                        </div>
                        <div class="bg-white dark:bg-gray-600 rounded-lg p-3 max-w-xs">
                            <p class="text-sm text-gray-900 dark:text-white">Merhaba! Pet'iniz hakkında nasıl yardımcı olabilirim?</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex space-x-2">
                <input type="text" placeholder="Mesajınızı yazın..." 
                       class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Hızlı Erişim</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="/profile/pets" class="bg-white dark:bg-gray-800 rounded-lg p-4 text-center hover:shadow-md transition-shadow">
                    <i class="fas fa-paw text-primary text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Pet'lerim</p>
                </a>
                <a href="/profile/food-tracking" class="bg-white dark:bg-gray-800 rounded-lg p-4 text-center hover:shadow-md transition-shadow">
                    <i class="fas fa-utensils text-primary text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Mama Takibi</p>
                </a>
                <a href="/appointments" class="bg-white dark:bg-gray-800 rounded-lg p-4 text-center hover:shadow-md transition-shadow">
                    <i class="fas fa-calendar text-primary text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Randevular</p>
                </a>
                <a href="/products/catalog" class="bg-white dark:bg-gray-800 rounded-lg p-4 text-center hover:shadow-md transition-shadow">
                    <i class="fas fa-shopping-cart text-primary text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">Ürünler</p>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gray-400">&copy; 2024 PetShop Marketplace. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>
</body>
</html>
