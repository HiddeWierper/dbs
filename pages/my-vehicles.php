<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_email'])) {
    header('Location: ' . $basePath . '/login');
    exit;
}

$userEmail = $_SESSION['user_email'];
$pdo = connectToDatabase();

$filterType = $_GET['type'] ?? 'all';
$filterStore = $_GET['store'] ?? 'all';
$searchQuery = $_GET['search'] ?? '';

$query = "SELECT * FROM vehicle_registrations WHERE email = ?";
$params = [$userEmail];

if ($filterType === 'scooters') {
    $query .= " AND (UPPER(SUBSTR(license_plate, 1, 1)) = 'F' OR UPPER(SUBSTR(license_plate, 1, 1)) = 'D')";
} elseif ($filterType === 'bikes') {
    $query .= " AND UPPER(SUBSTR(license_plate, 1, 1)) NOT IN ('F', 'D')";
}

if ($filterStore !== 'all') {
    $query .= " AND store = ?";
    $params[] = $filterStore;
}

if (!empty($searchQuery)) {
    $query .= " AND (license_plate LIKE ? OR location LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$groupedRegistrations = [];
foreach ($registrations as $reg) {
    $plate = strtoupper($reg['license_plate']);
    if (!isset($groupedRegistrations[$plate])) {
        $groupedRegistrations[$plate] = [];
    }
    $groupedRegistrations[$plate][] = $reg;
}

$storesQuery = $pdo->prepare("SELECT DISTINCT store FROM vehicle_registrations WHERE email = ? ORDER BY store");
$storesQuery->execute([$userEmail]);
$stores = $storesQuery->fetchAll(PDO::FETCH_COLUMN);

$totalCount = count($registrations);
$scooterCount = count(array_filter($registrations, function($r) {
    $first = strtoupper(substr($r['license_plate'], 0, 1));
    return in_array($first, ['F', 'D']);
}));
$bikeCount = $totalCount - $scooterCount;
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mijn Voertuigen - Dutch Bikes And Scooters</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root{
            --dbs-red:#c61f26;
            --dbs-dark-red:#a8181e;
            --dbs-blue:#2d6ea3;
        }

        .hero {
            background: linear-gradient(rgba(45,110,163,0.85), rgba(45,110,163,0.85)),
            url('https://irp.cdn-website.com/fcfe634b/dms3rep/multi/HEAD+%283%29.svg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        .btn-red{
            background: var(--dbs-red);
        }
        .btn-red:hover{
            background: var(--dbs-dark-red);
        }

        .card { 
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 8px 24px rgba(0,0,0,0.12); 
        }
        
        .card-image { 
            width: 100%; 
            height: 200px; 
            background: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 80px;
            position: relative;

        }
        
        .card-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: white;
            color: var(--dbs-blue);
        }

        .stat-card .value { 
            color: var(--dbs-blue); 
        }

        select:focus {
            outline: none;
            border-color: var(--dbs-blue);
            box-shadow: 0 0 0 3px rgba(45,110,163,0.2);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.7);
            animation: fadeIn 0.3s;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 1200px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
            animation: slideIn 0.3s;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--dbs-blue) 0%, #1e5a8a 100%);
            color: white;
            padding: 24px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            color: white;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .modal-close:hover {
            transform: scale(1.2);
        }

        .modal-body {
            display: flex;
            max-height: calc(90vh - 100px);
            overflow: hidden;
        }

        .modal-left {
            width: 40%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-right {
            width: 60%;
            padding: 32px;
            overflow-y: auto;
        }

        .registration-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--dbs-blue);
        }

        .registration-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .card {
            cursor: pointer;
        }

        .damage-marker {
            position: absolute;
            width: 24px;
            height: 24px;
            background: red;
            border: 2px solid white;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 12px;
            z-index: 10;
        }

        .bike-damage-display {
            position: relative;
            display: inline-block;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        .bike-damage-display img {
            width: 100%;
            display: block;
            border-radius: 8px;
            position: relative;
        }

        .damage-tooltip {
            position: fixed;
            background: white;
            border: 2px solid #ddd;
            color: #333;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            white-space: nowrap;
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-width: 300px;
        }

        .damage-tooltip button {
            margin-top: 8px;
            width: 100%;
        }
    </style>
</head>

<body class="font-sans text-gray-800">

<?php include __DIR__ . '/../components/header.php'; ?>

<section class="hero py-20 mt-[8vh]">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-white mb-8">
            <h1 class="text-5xl font-bold leading-tight mb-4">
                Mijn Voertuigen
            </h1>
            <p class="text-lg opacity-90">
                Bekijk en beheer al jouw geregistreerde voertuigen
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-6 mb-6">
            <div class="flex gap-6 flex-wrap items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block font-semibold mb-2 text-sm text-gray-800">Zoeken</label>
                    <input type="text" id="searchInput" value="<?= htmlspecialchars($searchQuery) ?>"
                           placeholder="Zoek op kenteken of locatie..."
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-sm text-black transition-all">
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block font-semibold mb-2 text-sm text-gray-800">Voertuigtype</label>
                    <select id="typeFilter" onchange="applyFilters()" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-sm text-black transition-all">
                        <option value="all" <?= $filterType === 'all' ? 'selected' : '' ?>>Alle Voertuigen</option>
                        <option value="scooters" <?= $filterType === 'scooters' ? 'selected' : '' ?>>Scooters (F/D)</option>
                        <option value="bikes" <?= $filterType === 'bikes' ? 'selected' : '' ?>>Fietsen</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block font-semibold mb-2 text-sm text-gray-800">Winkel</label>
                    <select id="storeFilter" onchange="applyFilters()" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-sm text-black transition-all">
                        <option value="all">Alle Winkels</option>
                        <?php foreach ($stores as $store): ?>
                            <option value="<?= htmlspecialchars($store) ?>" <?= $filterStore === $store ? 'selected' : '' ?>>
                                <?= htmlspecialchars($store) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex gap-3">
                    <button onclick="applyFilters()" class="btn-red text-white px-6 py-3 rounded-lg font-semibold transition-all">
                        Zoeken
                    </button>
                    <a href="<?= $basePath ?>/" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-all">
                        + Nieuwe Registratie
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-2xl p-6 text-center">
                <div class="text-sm font-semibold text-gray-600 mb-2">Unieke Voertuigen</div>
                <div class="text-4xl font-bold stat-card"><span class="value"><?= count($groupedRegistrations) ?></span></div>
            </div>
            <div class="bg-white rounded-2xl shadow-2xl p-6 text-center">
                <div class="text-sm font-semibold text-gray-600 mb-2">Totaal Registraties</div>
                <div class="text-4xl font-bold stat-card"><span class="value"><?= $totalCount ?></span></div>
            </div>
            <div class="bg-white rounded-2xl shadow-2xl p-6 text-center">
                <div class="text-sm font-semibold text-gray-600 mb-2">Scooters (F/D)</div>
                <div class="text-4xl font-bold stat-card"><span class="value"><?= $scooterCount ?></span></div>
            </div>
            <div class="bg-white rounded-2xl shadow-2xl p-6 text-center">
                <div class="text-sm font-semibold text-gray-600 mb-2">Fietsen</div>
                <div class="text-4xl font-bold stat-card"><span class="value"><?= $bikeCount ?></span></div>
            </div>
        </div>

        <?php if (empty($groupedRegistrations)): ?>
            <div class="bg-white rounded-2xl shadow-2xl p-20 text-center">
                <div class="text-6xl mb-4">📭</div>
                <div class="text-xl text-gray-800 mb-4">Je hebt nog geen voertuigen geregistreerd</div>
                <a href="<?= $basePath ?>/" class="btn-red text-white px-6 py-3 rounded-full font-semibold inline-block">
                    Registreer je eerste voertuig
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($groupedRegistrations as $plate => $plateRegistrations): ?>
                    <?php
                    $firstReg = $plateRegistrations[0];
                    $firstChar = strtoupper(substr($plate, 0, 1));
                    $isScooter = in_array($firstChar, ['F', 'D']);
                    $emoji = $isScooter ? '🛵' : '🚲';
                    $typeLabel = $isScooter ? 'Scooter' : 'Fiets';
                    $registrationCount = count($plateRegistrations);
                    ?>
                    <div class="card bg-white rounded-2xl shadow-2xl overflow-hidden" onclick='openModal(<?= json_encode($plate) ?>, <?= json_encode($plateRegistrations) ?>, "<?= $emoji ?>", "<?= $typeLabel ?>")'>
                        <div class="card-image">
                            <img src="<?= rtrim($basePath, '/') ?>/uploads/<?= $isScooter ? 'nypscooter.jpg' : 'nypfiets.jpg' ?>" alt="<?= $typeLabel ?>" style="width: 100%; height: 100%; object-fit: scale-down;">
                            <span class="card-badge"><?= $typeLabel ?></span>
                        </div>
                        <div class="p-6">
                            <div class="text-2xl font-bold text-center mb-4 text-gray-800">
                                <?= htmlspecialchars($plate) ?>
                            </div>

                            <div class="text-center mb-4">
                                <span class="px-4 py-2 rounded-full text-sm font-bold bg-blue-100 text-blue-700">
                                    <?= $registrationCount ?> Registratie<?= $registrationCount > 1 ? 's' : '' ?>
                                </span>
                            </div>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between items-center pb-2 border-b border-gray-200">
                                    <span class="font-semibold text-gray-700">Laatste registratie:</span>
                                </div>
                                <div class="flex justify-between pb-2 border-b border-gray-200">
                                    <span class="font-semibold text-gray-700">Winkel:</span>
                                    <span class="text-gray-900"><?= htmlspecialchars($firstReg['store']) ?></span>
                                </div>
                                <div class="flex justify-between pb-2 border-b border-gray-200">
                                    <span class="font-semibold text-gray-700">Locatie:</span>
                                    <span class="text-gray-900"><?= htmlspecialchars($firstReg['location']) ?></span>
                                </div>
                            </div>

                            <div class="text-center text-xs text-gray-500 mt-4 pt-4 border-t border-gray-200">
                                📅 <?= date('d/m/Y H:i', strtotime($firstReg['created_at'])) ?>
                            </div>

                            <div class="text-center mt-4">
                                <span class="text-sm text-blue-600 font-semibold">Klik voor details →</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<div id="vehicleModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle" class="text-3xl font-bold"></h2>
                <p id="modalSubtitle" class="text-sm opacity-90 mt-1"></p>
            </div>
            <span class="modal-close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="modal-left">
                <div class="vehicle-icon" id="modalVehicleIcon"></div>
            </div>
            <div class="modal-right" id="modalRegistrations">
            </div>
        </div>
    </div>
</div>

<script>
    function applyFilters() {
        const type = document.getElementById('typeFilter').value;
        const store = document.getElementById('storeFilter').value;
        const search = document.getElementById('searchInput').value;
        window.location.href = `?type=${type}&store=${store}&search=${encodeURIComponent(search)}`;
    }

    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    function openModal(plate, registrations, emoji, typeLabel) {
        const modal = document.getElementById('vehicleModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalSubtitle = document.getElementById('modalSubtitle');
        const modalVehicleIcon = document.getElementById('modalVehicleIcon');
        const modalRegistrations = document.getElementById('modalRegistrations');
        const modalLeft = modal.querySelector('.modal-left');

        modalTitle.textContent = plate;
        modalSubtitle.textContent = `${typeLabel} - ${registrations.length} Registratie${registrations.length > 1 ? 's' : ''}`;
        modalVehicleIcon.textContent = emoji;

        const imageSrc = typeLabel === 'Scooter' ? '<?= rtrim($basePath, '/') ?>/uploads/nypscooter.jpg' : '<?= rtrim($basePath, '/') ?>/uploads/nypfiets.jpg';
        modalLeft.style.background = 'none';
        modalLeft.innerHTML = `<img src="${imageSrc}" alt="${typeLabel}" style="width: 100%; height: 100%; object-fit: scale-down; border-radius: 0;">`;
        modalVehicleIcon.style.display = 'none';

        const isBike = typeLabel === 'Fiets';

        // Collect all existing damage points from previous registrations
        const allExistingDamage = [];
        registrations.forEach(reg => {
            const damagePoints = reg.damage_points ? JSON.parse(reg.damage_points) : [];
            damagePoints.forEach(point => {
                allExistingDamage.push({
                    x: point.x,
                    y: point.y,
                    description: point.description,
                    date: reg.created_at
                });
            });
        });

        let html = `
            <div class="mb-4 pb-4 border-b-2 border-gray-300">
                <button onclick="showNewRegistrationForm('${plate}', ${isBike})"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold w-full text-center">
                    + Nieuwe Registratie voor ${plate}
                </button>
            </div>

            <div id="newRegistrationForm" class="registration-item hidden mb-4">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Nieuwe Registratie</h3>

                <form id="newRegForm" class="text-black" enctype="multipart/form-data">
                    <input type="hidden" name="license_plate" value="${plate}">
                    <input type="hidden" name="customer_type" value="Private">
                    <input type="hidden" name="location" value="<?= htmlspecialchars($firstReg['location']) ?>">
                    <input type="hidden" name="store" value="<?= htmlspecialchars($firstReg['store']) ?>">

                    <div class="mb-4">
                        <label class="block font-semibold mb-2 text-sm">E-mailadres *</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" required
                               class="w-full border rounded-lg px-4 py-3">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2 text-sm">
                            ${allExistingDamage.length > 0 ?
                                `Bestaande schadelocaties (${allExistingDamage.length}) - Klik op een punt om te verwijderen of klik op het voertuig om nieuwe schade toe te voegen` :
                                'Klik op het voertuig om schade aan te geven'}
                        </label>
                        <div class="bike-damage-container bg-gray-100 rounded-lg p-4" id="newBikeImageContainer" style="position: relative; display: inline-block; cursor: crosshair;">
                            <img src="<?= rtrim($basePath, '/') ?>/uploads/${typeLabel === 'Scooter' ? 'nypscooter' : 'nypfiets'}.jpg" alt="${typeLabel}" id="newBikeImage" style="max-width: 100%; display: block;">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            ${allExistingDamage.length > 0 ?
                                'Oranje punten = bestaande schade (klik om te verwijderen) | Rode punten = nieuwe schade' :
                                'Klik op de locaties waar schade is'}
                        </p>
                    </div>

                    <div id="newDamageDescriptionsContainer"></div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2 text-sm">Upload afbeeldingen *</label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50 cursor-pointer hover:bg-gray-100">
                            <input type="file" id="newImages" name="images[]" accept="image/jpeg,image/jpg,image/png,image/webp" multiple class="absolute w-full h-full top-0 left-0 opacity-0 cursor-pointer">
                            <div class="text-gray-600 font-semibold">📷 Klik om afbeeldingen te uploaden</div>
                            <div class="text-xs text-gray-500 mt-2">Alleen JPG, JPEG, PNG, WEBP • Max 10MB per bestand</div>
                        </div>
                        <div id="newFileList" class="mt-4 text-sm text-gray-800"></div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" id="newSubmitBtn"
                                class="flex-1 btn-red text-white py-3 rounded-lg font-semibold">
                            Registreren
                        </button>
                        <button type="button" onclick="hideNewRegistrationForm()"
                                class="flex-1 bg-gray-400 hover:bg-gray-500 text-white py-3 rounded-lg font-semibold">
                            Annuleren
                        </button>
                    </div>
                </form>

                <div id="newRegMessage" class="hidden mt-4 p-4 rounded-lg"></div>
            </div>
        `;

        registrations.forEach((reg, index) => {
            const images = reg.images ? JSON.parse(reg.images) : [];
            const customerTypeLabel = reg.customer_type === 'Private' ? 'Particulier' : 'Zakelijk';
            const customerTypeClass = reg.customer_type === 'Private' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700';
            const damagePoints = reg.damage_points ? JSON.parse(reg.damage_points) : [];

            html += `
                <div class="registration-item">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Registratie #${registrations.length - index}</h3>
                        <div class="flex gap-2 items-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold ${customerTypeClass}">
                                ${customerTypeLabel}
                            </span>
                            <button onclick="deleteRegistration(${reg.id})"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-full text-xs font-bold">
                                🗑️ Verwijderen
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm mb-4">
                        <div>
                            <span class="font-semibold text-gray-700">Winkel:</span>
                            <span class="text-gray-900 block">${reg.store}</span>
                        </div>
                        <div>
                            <span class="font-semibold text-gray-700">Locatie:</span>
                            <span class="text-gray-900 block">${reg.location}</span>
                        </div>
                    </div>

                    ${images.length > 0 ? `
                        <div class="mb-3">
                            <span class="font-semibold text-gray-700 text-sm">Foto's:</span>
                            <div class="flex gap-2 mt-2 flex-wrap">
                                ${images.map(img => `
                                    <img src="<?= rtrim($basePath, '/') ?>/${img}" alt="Vehicle"
                                         class="w-16 h-16 object-cover rounded-lg cursor-pointer border-2 border-gray-200 hover:border-blue-500 transition"
                                         onclick="window.open(this.src, '_blank')">
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}

                    ${damagePoints.length > 0 ? `
                        <div class="mb-3">
                            <span class="font-semibold text-gray-700 text-sm">Schadelocaties (${damagePoints.length}):</span>
                            <div class="bg-gray-100 rounded-lg p-4 mt-2">
                                <div style="position: relative; display: inline-block; width: 100%; max-width: 400px;">
                                    <img src="<?= rtrim($basePath, '/') ?>/uploads/${typeLabel === 'Scooter' ? 'nypscooter' : 'nypfiets'}.jpg" alt="${typeLabel}" style="width: 100%; display: block; border-radius: 8px;">
                                    ${damagePoints.map((point, idx) => `
                                        <div style="position: absolute; left: ${point.x}%; top: ${point.y}%; width: 24px; height: 24px; background: red; border: 2px solid white; border-radius: 50%; transform: translate(-50%, -50%); box-shadow: 0 2px 8px rgba(0,0,0,0.3); cursor: pointer; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; z-index: 10;"
                                            onclick="event.stopPropagation(); toggleTooltip(event, '${(point.description || 'Geen beschrijving').replace(/'/g, "\\'")}', ${reg.id}, ${idx})">${idx + 1}</div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                    ` : ''}

                    <div class="text-xs text-gray-500 mt-3 pt-3 border-t border-gray-300">
                        📅 Geregistreerd op: ${new Date(reg.created_at).toLocaleString('nl-NL')}
                    </div>
                </div>
            `;
        });

        modalRegistrations.innerHTML = html;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';

        setTimeout(() => {
            setupNewRegistrationDamageMarkers(allExistingDamage);
            setupNewRegistrationForm();
        }, 100);
    }

    let newDamagePoints = [];
    let newSelectedFiles = [];

    function showNewRegistrationForm(plate, isBike) {
        document.getElementById('newRegistrationForm').classList.remove('hidden');
        document.getElementById('newRegistrationForm').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideNewRegistrationForm() {
        document.getElementById('newRegistrationForm').classList.add('hidden');
        newDamagePoints = [];
        newSelectedFiles = [];
        document.getElementById('newRegForm').reset();
        document.getElementById('newFileList').innerHTML = '';
        if (document.getElementById('newBikeImageContainer')) {
            document.querySelectorAll('#newBikeImageContainer .damage-marker').forEach(m => m.remove());
        }
    }

function setupNewRegistrationDamageMarkers(existingDamage) {
    const container = document.getElementById('newBikeImageContainer');
    const image = document.getElementById('newBikeImage');

    if (!container || !image) return;

    window.allExistingDamage = existingDamage || [];

    if (window.allExistingDamage.length > 0) {
        window.allExistingDamage.forEach((point, index) => {
            const marker = document.createElement('div');
            marker.style.position = 'absolute';
            marker.style.left = point.x + '%';
            marker.style.top = point.y + '%';
            marker.style.width = '24px';
            marker.style.height = '24px';
            marker.style.background = 'orange';
            marker.style.border = '2px solid white';
            marker.style.borderRadius = '50%';
            marker.style.transform = 'translate(-50%, -50%)';
            marker.style.boxShadow = '0 2px 8px rgba(0,0,0,0.3)';
            marker.style.cursor = 'pointer';
            marker.style.display = 'flex';
            marker.style.alignItems = 'center';
            marker.style.justifyContent = 'center';
            marker.style.color = 'white';
            marker.style.fontWeight = 'bold';
            marker.style.fontSize = '12px';
            marker.style.zIndex = '10';
            marker.textContent = 'O' + (index + 1);
            marker.title = point.description || 'Bestaande schade - klik om te bekijken';
            marker.dataset.isExisting = 'true';
            marker.dataset.index = index;
            
            marker.addEventListener('click', function(e) {
                e.stopPropagation();
                if (confirm(`${point.description || 'Geen beschrijving'}\n\nWil je deze bestaande schade verwijderen?`)) {
                    window.allExistingDamage.splice(index, 1);
                    marker.remove();
                }
            });
            
            container.appendChild(marker);
        });
    }

    container.addEventListener('click', function(e) {
        if (e.target === image) {
            const rect = image.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            
            addNewDamageMarker(x, y);
        }
    });
}

    function addNewDamageMarker(x, y) {
        const container = document.getElementById('newBikeImageContainer');
        const index = newDamagePoints.length;
        newDamagePoints.push({ x, y, description: '' });

        const marker = document.createElement('div');
        marker.className = 'damage-marker';
        marker.style.position = 'absolute';
        marker.style.left = x + '%';
        marker.style.top = y + '%';
        marker.style.background = 'red';
        marker.textContent = 'N' + (index + 1);
        marker.title = 'Nieuwe schade - Klik om te verwijderen';
        marker.dataset.index = index;
        marker.dataset.isExisting = 'false';

        marker.addEventListener('click', function(e) {
            e.stopPropagation();
            removeNewDamagePoint(parseInt(marker.dataset.index));
        });

        container.appendChild(marker);
        updateNewDamageDescriptions();
    }

    function removeNewDamagePoint(index) {
        newDamagePoints.splice(index, 1);
        const container = document.getElementById('newBikeImageContainer');
        container.querySelectorAll('.damage-marker[data-is-existing="false"]').forEach(marker => marker.remove());

        newDamagePoints.forEach((point, i) => {
            const marker = document.createElement('div');
            marker.className = 'damage-marker';
            marker.style.position = 'absolute';
            marker.style.left = point.x + '%';
            marker.style.top = point.y + '%';
            marker.style.background = 'red';
            marker.textContent = 'N' + (i + 1);
            marker.title = 'Nieuwe schade - Klik om te verwijderen';
            marker.dataset.index = i;
            marker.dataset.isExisting = 'false';
            marker.addEventListener('click', function(e) {
                e.stopPropagation();
                removeNewDamagePoint(i);
            });
            container.appendChild(marker);
        });

        updateNewDamageDescriptions();
    }

    function updateNewDamageDescriptions() {
        const container = document.getElementById('newDamageDescriptionsContainer');
        if (!container) return;

        container.innerHTML = '';

        // Show existing damage descriptions (read-only)
        if (window.allExistingDamage && window.allExistingDamage.length > 0) {
            const existingDiv = document.createElement('div');
            existingDiv.className = 'mb-4 p-4 bg-orange-50 rounded-lg border-2 border-orange-200';
            existingDiv.innerHTML = `
                <h4 class="font-bold text-sm text-orange-800 mb-3">Bestaande schadelocaties:</h4>
                ${window.allExistingDamage.map((point, idx) => `
                    <div class="mb-2 text-sm">
                        <strong class="text-orange-700">E${idx + 1}:</strong>
                        <span class="text-gray-700">${point.description || 'Geen beschrijving'}</span>
                    </div>
                `).join('')}
            `;
            container.appendChild(existingDiv);
        }

        // Show new damage input fields
        if (newDamagePoints.length > 0) {
            const newDiv = document.createElement('div');
            newDiv.className = 'mb-4';
            newDiv.innerHTML = `<h4 class="font-bold text-sm text-red-800 mb-3">Nieuwe schadelocaties:</h4>`;
            container.appendChild(newDiv);

            newDamagePoints.forEach((point, index) => {
                const div = document.createElement('div');
                div.className = 'mb-4';
                div.innerHTML = `
                    <label class="block font-semibold mb-2 text-sm">Nieuwe schadelocatie N${index + 1}:</label>
                    <input type="text"
                           placeholder="Voer hier mankementen in"
                           class="w-full border rounded-lg px-4 py-3"
                           data-damage-index="${index}"
                           value="${point.description || ''}">
                `;
                container.appendChild(div);

                const input = div.querySelector('input');
                input.addEventListener('input', function() {
                    newDamagePoints[index].description = this.value;
                });
            });
        }
    }

    function setupNewRegistrationForm() {
        const fileInput = document.getElementById('newImages');
        const fileList = document.getElementById('newFileList');
        const form = document.getElementById('newRegForm');

        if (!fileInput || !form) return;

        fileInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            const maxSize = 10 * 1024 * 1024;

            files.forEach(file => {
                if (!allowedTypes.includes(file.type)) {
                    showNewRegMessage(`Ongeldig bestandstype: ${file.name}`, 'error');
                    return;
                }
                if (file.size > maxSize) {
                    showNewRegMessage(`Bestand te groot: ${file.name}`, 'error');
                    return;
                }
                if (!newSelectedFiles.find(f => f.name === file.name && f.size === file.size)) {
                    newSelectedFiles.push(file);
                }
            });
            updateNewFileList();
        });

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            if (newSelectedFiles.length === 0) {
                showNewRegMessage('Upload minstens één afbeelding', 'error');
                return;
            }

            const submitBtn = document.getElementById('newSubmitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Verzenden...';

            const formData = new FormData(form);
            formData.delete('images[]');
            newSelectedFiles.forEach(file => {
                formData.append('images[]', file);
            });
            formData.append('damage_points', JSON.stringify(newDamagePoints));

            try {
                const response = await fetch('<?= $basePath ?>/api/dbs.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showNewRegMessage('Registratie succesvol!', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showNewRegMessage(result.message || 'Er is iets misgegaan', 'error');
                }
            } catch (error) {
                showNewRegMessage('Fout bij het verzenden: ' + error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Registreren';
            }
        });
    }

    function updateNewFileList() {
        const fileList = document.getElementById('newFileList');
        fileList.innerHTML = '';

        if (newSelectedFiles.length === 0) return;

        const ul = document.createElement('ul');
        ul.className = 'space-y-2';

        newSelectedFiles.forEach((file, index) => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between bg-gray-100 px-4 py-2 rounded-lg';
            li.innerHTML = `
                <span class="text-sm text-gray-700">${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
                <button type="button" onclick="removeNewFile(${index})" class="text-red-600 font-bold hover:text-red-800">✕</button>
            `;
            ul.appendChild(li);
        });

        fileList.appendChild(ul);
    }

    function removeNewFile(index) {
        newSelectedFiles.splice(index, 1);
        updateNewFileList();
    }

    function showNewRegMessage(text, type) {
        const messageDiv = document.getElementById('newRegMessage');
        messageDiv.textContent = text;
        messageDiv.className = `mt-4 p-4 rounded-lg ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
        messageDiv.classList.remove('hidden');
        setTimeout(() => {
            messageDiv.classList.add('hidden');
        }, 5000);
    }

    async function deleteRegistration(registrationId) {
        if (!confirm('Weet je zeker dat je deze registratie wilt verwijderen?')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('registration_id', registrationId);

            const response = await fetch('<?= $basePath ?>/api/delete_registration.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert('Registratie verwijderd');
                location.reload();
            } else {
                alert('Fout: ' + result.message);
            }
        } catch (error) {
            alert('Fout bij het verwijderen: ' + error.message);
        }
    }

    function closeModal() {
        const modal = document.getElementById('vehicleModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('vehicleModal');
        if (event.target === modal) {
            closeModal();
        }
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    let currentTooltip = null;

    function toggleTooltip(event, text, registrationId, pointIndex) {
        event.stopPropagation();
        const tooltip = document.getElementById('damageTooltip');
        
        if (tooltip.style.display === 'block' && currentTooltip === `${registrationId}-${pointIndex}`) {
            tooltip.style.display = 'none';
            currentTooltip = null;
        } else {
            let content = `<div><strong>Beschrijving:</strong><br>${text}</div>`;
            content += `<button onclick="removeDamagePoint(${registrationId}, ${pointIndex})" 
                               class="btn-red text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">
                            Verwijderen
                        </button>`;
            
            tooltip.innerHTML = content;
            tooltip.style.display = 'block';
            tooltip.style.left = (event.pageX + 10) + 'px';
            tooltip.style.top = (event.pageY + 10) + 'px';
            currentTooltip = `${registrationId}-${pointIndex}`;
        }
    }

    async function removeDamagePoint(registrationId, pointIndex) {
        if (!confirm('Weet je zeker dat je dit schadepunt wilt verwijderen?')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('registration_id', registrationId);
            formData.append('point_index', pointIndex);

            const response = await fetch('<?= $basePath ?>/api/remove_damage_point.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert('Schadepunt verwijderd');
                location.reload();
            } else {
                alert('Fout: ' + result.message);
            }
        } catch (error) {
            alert('Fout bij het verwijderen: ' + error.message);
        }
    }

    document.addEventListener('click', function(event) {
        const tooltip = document.getElementById('damageTooltip');
        if (tooltip && !event.target.classList.contains('damage-marker') && !event.target.closest('.damage-tooltip')) {
            tooltip.style.display = 'none';
            currentTooltip = null;
        }
    });
</script>

</body>
</html>