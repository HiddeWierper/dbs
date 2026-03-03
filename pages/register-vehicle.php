<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Voertuig Registreren - Dutch Bikes And Scooters</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.damage-marker {
    position: absolute;
    width: 30px;
    height: 30px;
    background: red;
    border: 3px solid white;
    border-radius: 50%;
    transform: translate(-50%, -50%);
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    animation: pulse 1.5s infinite;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 14px;
}

@keyframes pulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -50%) scale(1.1); }
}

.bike-damage-container {
    position: relative;
    cursor: crosshair;
    display: inline-block;
}

.bike-damage-container img {
    max-width: 100%;
    display: block;
}
</style>
</head>

<body class="font-sans text-gray-800">

<?php include __DIR__ . '/../components/header.php'; ?>

<?php if (isset($_SESSION['success_message'])): ?>
<div id="successAlert" class="fixed top-20 right-6 z-50 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg shadow-lg">
    <?= htmlspecialchars($_SESSION['success_message']) ?>
</div>
<script>
    setTimeout(function() {
        const alert = document.getElementById('successAlert');
        if (alert) {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(function() { alert.remove(); }, 500);
        }
    }, 3000);
</script>
<?php
    unset($_SESSION['success_message']);
endif;
?>

<section class="hero py-20">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 items-center px-6">

        <div class="text-white">
            <h1 class="text-5xl font-bold leading-tight mb-6">
                Registreer uw<br>voertuig
            </h1>
            <p class="mb-6 opacity-90">
                Vul het formulier in om uw fiets of scooter te registreren bij Dutch Bikes and Scooters. Wij zorgen voor een snelle en efficiënte afhandeling.
            </p>
            <ul class="space-y-3 opacity-90">
                <li class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Schade direct aangeven op het voertuig
                </li>
                <li class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Foto's uploaden voor documentatie
                </li>
                <li class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Snel overzicht in uw voertuiggeschiedenis
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8 text-black">

            <h2 class="text-2xl font-bold mb-6">Registratieformulier</h2>

            <div id="message" class="hidden p-4 rounded-lg mb-5 text-sm"></div>

            <form id="vehicleForm" enctype="multipart/form-data">

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">Klanttype *</label>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="customer_type" value="Private" required>
                            Particulier
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="customer_type" value="Business" required>
                            Zakelijk
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">Locatie *</label>
                    <input type="text" name="location" required
                           class="form-input w-full border rounded-lg px-4 py-3">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">Winkel *</label>
                    <input type="text" name="store" required
                           class="form-input w-full border rounded-lg px-4 py-3">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">Kenteken / Fietsnummer *</label>
                    <input type="text" id="licensePlateInput" name="license_plate" required
                           class="form-input w-full border rounded-lg px-4 py-3">
                </div>

                <div id="damageMarkerSection" class="mb-4 hidden">
                    <label class="block font-semibold mb-2 text-sm">Klik op het voertuig om schade aan te geven</label>
                    <div class="bike-damage-container bg-gray-100 rounded-lg p-4" id="bikeImageContainer">
                        <img src="<?php echo $basePath; ?>/uploads/nypfiets.jpg" alt="Voertuig" id="bikeImage">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Klik op de locaties waar schade is</p>
                </div>

                <div id="damageDescriptionsContainer" class="mb-4"></div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">E-mailadres *</label>
                    <input type="email" name="email" required
                        class="form-input w-full border rounded-lg px-4 py-3">
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2 text-sm">Upload afbeeldingen *</label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50 transition-all cursor-pointer hover:bg-gray-100 hover:border-[var(--dbs-blue)]">
                        <input type="file" id="images" name="images[]" accept="image/jpeg,image/jpg,image/png,image/webp" multiple class="absolute w-full h-full top-0 left-0 opacity-0 cursor-pointer">
                        <div class="text-gray-600 font-semibold">📷 Klik om afbeeldingen te uploaden</div>
                        <div class="text-xs text-gray-500 mt-2">Alleen JPG, JPEG, PNG, WEBP • Max 10MB per bestand</div>
                    </div>
                    <div id="fileList" class="mt-4 text-sm text-gray-800"></div>
                </div>

                <button type="submit" id="submitBtn"
                        class="w-full btn-red text-white py-3 rounded-full font-semibold shadow hover:shadow-lg transition disabled:opacity-60 disabled:cursor-not-allowed">
                    Voertuig registreren
                </button>
            </form>
        </div>
    </div>
</section>

<script>
    const form = document.getElementById('vehicleForm');
    const fileInput = document.getElementById('images');
    const fileList = document.getElementById('fileList');
    const messageDiv = document.getElementById('message');
    const submitBtn = document.getElementById('submitBtn');
    const licensePlateInput = document.getElementById('licensePlateInput');
    const damageMarkerSection = document.getElementById('damageMarkerSection');
    const bikeImageContainer = document.getElementById('bikeImageContainer');
    const bikeImage = document.getElementById('bikeImage');

    const basePath = '<?= $basePath ?>';
    let selectedFiles = [];
    let damagePoints = [];
    let isLoadingDamagePoints = false;

    licensePlateInput.addEventListener('input', async function() {
        const value = this.value.trim().toUpperCase();
        const hasValue = value.length > 0;
        const firstChar = value.charAt(0);
        const isScooter = firstChar === 'F' || firstChar === 'D';

        if (hasValue) {
            damageMarkerSection.classList.remove('hidden');

            const bikeImg = document.getElementById('bikeImage');
            if (isScooter) {
                bikeImg.src = basePath + '/uploads/nypscooter.jpg';
                bikeImg.alt = 'Scooter';
            } else {
                bikeImg.src = basePath + '/uploads/nypfiets.jpg';
                bikeImg.alt = 'Fiets';
            }

            if (value.length >= 3 && !isLoadingDamagePoints) {
                isLoadingDamagePoints = true;
                await loadExistingDamagePoints(value);
                isLoadingDamagePoints = false;
            }
        } else {
            damageMarkerSection.classList.add('hidden');
            damagePoints = [];
            document.querySelectorAll('.damage-marker').forEach(marker => marker.remove());
            updateDamageDescriptions();
        }
    });

    async function loadExistingDamagePoints(licensePlate) {
        try {
            const response = await fetch(basePath + `/api/get_damage_points.php?license_plate=${encodeURIComponent(licensePlate)}`);
            const result = await response.json();

            if (result.success && result.damagePoints.length > 0) {
                document.querySelectorAll('.damage-marker').forEach(marker => marker.remove());
                damagePoints = result.damagePoints;

                damagePoints.forEach((point, index) => {
                    const marker = document.createElement('div');
                    marker.className = 'damage-marker';
                    marker.style.left = point.x + '%';
                    marker.style.top = point.y + '%';
                    marker.textContent = index + 1;
                    marker.title = 'Klik om te verwijderen';
                    marker.dataset.index = index;

                    marker.addEventListener('click', function(e) {
                        e.stopPropagation();
                        removeDamagePoint(index);
                    });

                    bikeImageContainer.appendChild(marker);
                });

                updateDamageDescriptions();
            }
        } catch (error) {
            console.error('Error loading damage points:', error);
        }
    }

    bikeImageContainer.addEventListener('click', function(e) {
        if (e.target === bikeImage) {
            const rect = bikeImage.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            addDamageMarker(x, y);
        }
    });

    function addDamageMarker(x, y) {
        const index = damagePoints.length;
        damagePoints.push({ x, y, description: '' });

        const marker = document.createElement('div');
        marker.className = 'damage-marker';
        marker.style.left = x + '%';
        marker.style.top = y + '%';
        marker.textContent = index + 1;
        marker.title = 'Klik om te verwijderen';
        marker.dataset.index = index;

        marker.addEventListener('click', function(e) {
            e.stopPropagation();
            const markerIndex = parseInt(marker.dataset.index);
            removeDamagePoint(markerIndex);
        });

        bikeImageContainer.appendChild(marker);
        updateDamageDescriptions();
    }

    function removeDamagePoint(index) {
        damagePoints.splice(index, 1);
        document.querySelectorAll('.damage-marker').forEach(marker => marker.remove());
        damagePoints.forEach((point, i) => {
            const newMarker = document.createElement('div');
            newMarker.className = 'damage-marker';
            newMarker.style.left = point.x + '%';
            newMarker.style.top = point.y + '%';
            newMarker.textContent = i + 1;
            newMarker.title = 'Klik om te verwijderen';
            newMarker.dataset.index = i;
            newMarker.addEventListener('click', function(e) {
                e.stopPropagation();
                removeDamagePoint(i);
            });
            bikeImageContainer.appendChild(newMarker);
        });
        updateDamageDescriptions();
    }

    function updateDamageDescriptions() {
        const container = document.getElementById('damageDescriptionsContainer');
        container.innerHTML = '';

        damagePoints.forEach((point, index) => {
            const div = document.createElement('div');
            div.className = 'mb-4';
            div.innerHTML = `
                <label class="block font-semibold mb-2 text-sm">Schadelocatie ${index + 1}:</label>
                <input type="text"
                    placeholder="Voer hier mankementen in"
                    class="form-input w-full border rounded-lg px-4 py-3"
                    data-damage-index="${index}"
                    value="${point.description || ''}">
            `;
            container.appendChild(div);

            const input = div.querySelector('input');
            input.addEventListener('input', function() {
                damagePoints[index].description = this.value;
            });
        });
    }

    fileInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        const maxSize = 10 * 1024 * 1024;

        files.forEach(file => {
            if (!allowedTypes.includes(file.type)) {
                showMessage(`Ongeldig bestandstype: ${file.name}`, 'error');
                return;
            }
            if (file.size > maxSize) {
                showMessage(`Bestand te groot: ${file.name}`, 'error');
                return;
            }
            if (!selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
                selectedFiles.push(file);
            }
        });
        updateFileList();
    });

    function updateFileList() {
        fileList.innerHTML = '';
        if (selectedFiles.length === 0) return;

        const ul = document.createElement('ul');
        ul.className = 'space-y-2';

        selectedFiles.forEach((file, index) => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between bg-gray-100 px-4 py-2 rounded-lg';
            li.innerHTML = `
                <span class="text-sm text-gray-700">${file.name} (${(file.size / 1024).toFixed(2)} KB)</span>
                <button type="button" onclick="removeFile(${index})" class="text-red-600 font-bold hover:text-red-800">✕</button>
            `;
            ul.appendChild(li);
        });

        fileList.appendChild(ul);
    }

    window.removeFile = function(index) {
        selectedFiles.splice(index, 1);
        updateFileList();
    };

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        if (selectedFiles.length === 0) {
            showMessage('Upload minstens één afbeelding', 'error');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Verzenden...';

        const formData = new FormData(form);
        formData.delete('images[]');
        selectedFiles.forEach(file => {
            formData.append('images[]', file);
        });

        formData.append('damage_points', JSON.stringify(damagePoints));

        try {
            const response = await fetch(basePath + '/api/dbs.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showMessage(result.message || 'Registratie succesvol!', 'success');
                form.reset();
                selectedFiles = [];
                damagePoints = [];
                updateFileList();
                damageMarkerSection.classList.add('hidden');
                document.querySelectorAll('.damage-marker').forEach(marker => marker.remove());
            } else {
                showMessage(result.message || 'Er is iets misgegaan', 'error');
            }
        } catch (error) {
            showMessage('Fout bij het verzenden: ' + error.message, 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Voertuig registreren';
        }
    });

    function showMessage(text, type) {
        messageDiv.textContent = text;
        messageDiv.className = `p-4 rounded-lg mb-5 text-sm ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
        messageDiv.classList.remove('hidden');
        setTimeout(() => {
            messageDiv.classList.add('hidden');
        }, 5000);
    }

    const urlParams = new URLSearchParams(window.location.search);
    const prefillPlate = urlParams.get('prefill_plate');

    if (prefillPlate) {
        licensePlateInput.value = prefillPlate;
        licensePlateInput.dispatchEvent(new Event('input'));
        document.getElementById('vehicleForm').scrollIntoView({ behavior: 'smooth' });
    }
</script>

</body>
</html>