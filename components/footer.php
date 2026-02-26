<?php
$configPath = __DIR__ . '/../config/config.json';
$config = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];
$sitename = $config['sitename'] ?? 'Dutch Bikes And Scooters';
?>

<footer class="bg-gray-900 text-white py-8 mt-auto">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <p class="text-sm text-gray-400">
                    © <?= date('Y') ?> <?= htmlspecialchars($sitename) ?>. Alle rechten voorbehouden.
                </p>
            </div>
            <div class="flex gap-6">
                <a href="/privacy" class="text-sm text-gray-400 hover:text-white hover:underline transition-all">
                    Privacybeleid
                </a>
                <a href="/terms" class="text-sm text-gray-400 hover:text-white hover:underline transition-all">
                    Algemene Voorwaarden
                </a>
            </div>
        </div>
    </div>
</footer>