<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/config.php';

$pdo = connectToDatabase();

$filterType = $_GET['type'] ?? 'all';
$filterStore = $_GET['store'] ?? 'all';
$searchQuery = $_GET['search'] ?? '';

$query = "SELECT * FROM vehicle_registrations WHERE 1=1";
$params = [];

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
    $query .= " AND (license_plate LIKE ? OR email LIKE ? OR location LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group registrations by license plate
$groupedRegistrations = [];
foreach ($registrations as $reg) {
    $plate = strtoupper($reg['license_plate']);
    if (!isset($groupedRegistrations[$plate])) {
        $groupedRegistrations[$plate] = [];
    }
    $groupedRegistrations[$plate][] = $reg;
}

$storesQuery = $pdo->query("SELECT DISTINCT store FROM vehicle_registrations ORDER BY store");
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
    <title>Vehicle Registration History - Dutch Bikes And Scooters</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Kleuren */
        :root{
            --dbs-red:#c61f26;
            --dbs-dark-red:#a8181e;
            --dbs-blue:#2d6ea3;
        }

        /* Hero achtergrond */
        .hero {
            background: linear-gradient(
                rgba(45,110,163,0.85),
                rgba(45,110,163,0.85)
            ),
            url('https://irp.cdn-website.com/fcfe634b/dms3rep/multi/HEAD+%283%29.svg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        /* Buttons */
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
            background: linear-gradient(135deg, #2d6ea3 0%, #1e5a8a 100%); 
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
        
        .card-images img { 
            transition: transform 0.2s;
        }
        
        .card-images img:hover { 
            transform: scale(1.1); 
        }

        .stat-card .value { 
            color: var(--dbs-blue); 
        }

        select:focus {
            outline: none;
            border-color: var(--dbs-blue);
            box-shadow: 0 0 0 3px rgba(45,110,163,0.2);
        }

        /* Modal Styles */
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
            padding: 0;
            overflow: hidden;
        }

        .modal-left img {
            width: 100%;
            height: 100%;
            object-fit: scale-down;
        }

        .modal-left .vehicle-icon {
            font-size: 150px;
            text-align: center;
        }

        .modal-right {
            width: 60%;
            padding: 32px;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .modal-body {
                flex-direction: column;
                overflow-y: auto;
                max-height: calc(90vh - 100px);
            }

            .modal-left {
                width: 100%;
                height: 220px;
                flex-shrink: 0;
            }

            .modal-left img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .modal-right {
                width: 100%;
                padding: 16px;
                overflow-y: unset;
            }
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
    z-index: 9999;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    max-width: 300px;
}

.damage-tooltip button {
    margin-top: 8px;
    width: 100%;
}
    .damage-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 6px solid transparent;
        border-top-color: rgba(0,0,0,0.9);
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
        }

        .damage-list-mobile {
            display: none;
        }

        @media (max-width: 768px) {
            .damage-list-mobile {
                display: block;
            }
            .damage-map-wrapper {
                display: block;
            }
        }
    </style>
</head>

<body class="font-sans text-gray-800">


<!-- ================= HEADER ================= -->
<?php include __DIR__ . '/../components/header.php'; ?>
<!-- ================= HERO ================= -->
<section class="hero py-20 mt-[8vh]">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Header sectie -->
        <div class="text-white mb-8">
            <h1 class="text-5xl font-bold leading-tight mb-4">
                Registratie Overzicht
            </h1>
            <p class="text-lg opacity-90">
                Bekijk en beheer alle voertuigregistraties
            </p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-2xl p-6 mb-6">
            <div class="flex gap-6 flex-wrap">
                <div class="flex-1 min-w-[200px]">
                    <label class="block font-semibold mb-2 text-sm text-gray-800">Zoeken</label>
                    <input type="text" id="searchInput" value="<?= htmlspecialchars($searchQuery) ?>"
                           placeholder="Zoek op kenteken, email of locatie..."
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
                            <option value="<​?= htmlspecialchars($store) ?>" <?= $filterStore === $store ? 'selected' : '' ?>>
                                <?= htmlspecialchars($store) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex items-end">
                    <button onclick="applyFilters()" class="btn-red text-white px-6 py-3 rounded-lg font-semibold transition-all">
                        Zoeken
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats -->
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

        <!-- Cards Grid -->
        <?php if (empty($groupedRegistrations)): ?>
            <div class="bg-white rounded-2xl shadow-2xl p-20 text-center">
                <div class="text-6xl mb-4">📭</div>
                <div class="text-xl text-gray-500">Geen registraties gevonden</div>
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
                        <div class="card-image" style="<?= $isScooter ? "background: url('" . rtrim($basePath, '/') . "/uploads/nypscooter.jpg') center/cover; background-size: cover;" : "background: url('" . rtrim($basePath, '/') . "/uploads/nypfiets.jpg') center/cover; background-size: cover;" ?>">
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
                                <span class="text-sm text-blue-600 font-semibold">Klik voor alle registraties →</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Damage Tooltip -->
<div id="damageTooltip" class="damage-tooltip"></div>

<!-- Modal -->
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
                <img id="modalVehicleImage" src="" alt="Vehicle">
                <div class="vehicle-icon" id="modalVehicleIcon"></div>
            </div>
            <div class="modal-right" id="modalRegistrations">
                <!-- Registrations will be loaded here -->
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

    // Allow Enter key to trigger search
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
        const modalVehicleImage = document.getElementById('modalVehicleImage');
        const modalRegistrations = document.getElementById('modalRegistrations');

        // Set title and icon
        modalTitle.textContent = plate;
        modalSubtitle.textContent = `${typeLabel} - ${registrations.length} Registratie${registrations.length > 1 ? 's' : ''}`;
        modalVehicleIcon.textContent = emoji;

        // Set image based on vehicle type
        if (typeLabel === 'Scooter') {
            modalVehicleImage.src = '<?= rtrim($basePath, '/') ?>/uploads/nypscooter.jpg';
            modalVehicleImage.style.display = 'block';
            modalVehicleIcon.style.display = 'none';
        } else {
            modalVehicleImage.src = '<?= rtrim($basePath, '/') ?>/uploads/nypfiets.jpg';
            modalVehicleImage.style.display = 'block';
            modalVehicleIcon.style.display = 'none';
        }

        // Build registrations HTML
        let html = '';
        registrations.forEach((reg, index) => {
            const images = reg.images ? JSON.parse(reg.images) : [];
            const customerTypeLabel = reg.customer_type === 'Private' ? 'Particulier' : 'Zakelijk';
            const customerTypeClass = reg.customer_type === 'Private' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700';
            const damagePoints = reg.damage_points ? JSON.parse(reg.damage_points) : [];
            const isBike = typeLabel === 'Fiets';

            html += `
                <div class="registration-item">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Registratie #${registrations.length - index}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-bold ${customerTypeClass}">
                            ${customerTypeLabel}
                        </span>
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
                        <div>
                            <span class="font-semibold text-gray-700">Email:</span>
                            <span class="text-gray-900 block text-xs">${reg.email}</span>
                        </div>
                        <div>
                            <span class="font-semibold text-gray-700">Telefoon:</span>
                            <span class="text-gray-900 block">${reg.phone || 'N/A'}</span>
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

                        <!-- Desktop: visual map -->
                        <div class="damage-map-wrapper bg-gray-100 rounded-lg p-4 mt-2">
                            <div style="position: relative; display: inline-block; width: 100%; max-width: 400px;">
                                <img src="<?= rtrim($basePath, '/') ?>/uploads/${typeLabel === 'Scooter' ? 'nypscooter' : 'nypfiets'}.jpg" alt="${typeLabel}" style="width: 100%; display: block; border-radius: 8px;">
                                ${damagePoints.map((point, idx) => `
                                    <div style="position: absolute; left: ${point.x}%; top: ${point.y}%; width: 28px; height: 28px; background: red; border: 2px solid white; border-radius: 50%; transform: translate(-50%, -50%); box-shadow: 0 2px 8px rgba(0,0,0,0.5); cursor: pointer; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; z-index: 10;"
                                         onclick="event.stopPropagation(); toggleTooltip(event, '${(point.description || 'Geen beschrijving').replace(/'/g, "\\'")}', ${reg.id}, ${idx})">${idx + 1}</div>
                                `).join('')}
                            </div>
                        </div>

                        <!-- Mobile: input fields -->
                        <div class="damage-list-mobile mt-2 space-y-2">
                            ${damagePoints.map((point, idx) => `
                                <div class="flex items-center gap-2">
                                    <span style="min-width:28px; height:28px; background:red; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:12px;">${idx + 1}</span>
                                    <input type="text" readonly value="${(point.description || 'Geen beschrijving').replace(/"/g, '&quot;')}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-50 text-gray-800" />
                                </div>
                            `).join('')}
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
    }

let currentTooltip = null;

function toggleTooltip(event, text, registrationId, pointIndex) {
    event.stopPropagation();
    const tooltip = document.getElementById('damageTooltip');
    const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

    if (tooltip.style.display === 'block' && currentTooltip === `${registrationId}-${pointIndex}`) {
        tooltip.style.display = 'none';
        currentTooltip = null;
    } else {
        let content = `<div><strong>Beschrijving:</strong><br>${text}</div>`;

        if (isLoggedIn) {
            content += `<button onclick="removeDamagePoint(${registrationId}, ${pointIndex})"
                               class="btn-red text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">
                            Verwijderen
                        </button>`;
        }

        tooltip.innerHTML = content;
        tooltip.style.visibility = 'hidden';
        tooltip.style.display = 'block';

        // Use requestAnimationFrame to ensure the tooltip is rendered before measuring
        requestAnimationFrame(() => {
            // Get the damage marker position
            const markerRect = event.target.getBoundingClientRect();
            const tooltipRect = tooltip.getBoundingClientRect();
            const viewportWidth = window.innerWidth;
            const viewportHeight = window.innerHeight;

            // Center tooltip horizontally above the marker
            let left = markerRect.left + (markerRect.width / 2) - (tooltipRect.width / 2);

            // Position tooltip above the marker with some spacing
            let top = markerRect.top - tooltipRect.height - 10;

            // Ensure tooltip stays within viewport bounds horizontally
            if (left < 10) {
                left = 10;
            } else if (left + tooltipRect.width > viewportWidth - 10) {
                left = viewportWidth - tooltipRect.width - 10;
            }

            // Ensure tooltip stays within viewport bounds vertically
            if (top < 10) {
                // If not enough space above, show below the marker
                top = markerRect.bottom + 10;
            }

            tooltip.style.left = left + 'px';
            tooltip.style.top = top + 'px';
            tooltip.style.visibility = 'visible';
        });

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
    function closeModal() {
        const modal = document.getElementById('vehicleModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('vehicleModal');
        if (event.target === modal) {
            closeModal();
        }
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
</script>
</body>
</html>