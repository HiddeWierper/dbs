<?php
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacybeleid - Dutch Bikes And Scooters</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans text-gray-800">

<?php include __DIR__ . '/../components/header.php'; ?>

<section class="min-h-screen bg-gray-100 py-24">
    <div class="max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-4xl font-bold mb-6 text-gray-800">Privacybeleid</h1>
            
            <div class="space-y-6 text-gray-700">
                <p class="text-sm text-gray-500">Laatst bijgewerkt: <?= date('d-m-Y') ?></p>
                
                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">1. Inleiding</h2>
                    <p>Dutch Bikes and Scooters respecteert uw privacy en zet zich in voor de bescherming van uw persoonlijke gegevens. Dit privacybeleid legt uit hoe wij uw gegevens verzamelen, gebruiken en beschermen.</p>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">2. Welke gegevens verzamelen wij?</h2>
                    <p>Wij verzamelen de volgende gegevens:</p>
                    <ul class="list-disc list-inside mt-2 ml-4">
                        <li>Naam en contactgegevens (e-mailadres, telefoonnummer)</li>
                        <li>Kenteken- en voertuiginformatie</li>
                        <li>Locatie- en winkelgegevens</li>
                        <li>Foto's van voertuigen</li>
                        <li>Account informatie bij registratie</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">3. Hoe gebruiken wij uw gegevens?</h2>
                    <p>Uw gegevens worden gebruikt voor:</p>
                    <ul class="list-disc list-inside mt-2 ml-4">
                        <li>Het verwerken van serviceverzoeken</li>
                        <li>Het beheren van uw account</li>
                        <li>Het versturen van bevestigingsmails</li>
                        <li>Het verbeteren van onze dienstverlening</li>
                        <li>Het naleven van wettelijke verplichtingen</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">4. Beveiliging van gegevens</h2>
                    <p>Wij nemen passende technische en organisatorische maatregelen om uw persoonlijke gegevens te beschermen tegen verlies, misbruik, ongeoorloofde toegang, openbaarmaking, wijziging of vernietiging.</p>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">5. Uw rechten</h2>
                    <p>U heeft het recht om:</p>
                    <ul class="list-disc list-inside mt-2 ml-4">
                        <li>Inzage te krijgen in uw gegevens</li>
                        <li>Uw gegevens te laten corrigeren</li>
                        <li>Uw gegevens te laten verwijderen</li>
                        <li>Bezwaar te maken tegen verwerking</li>
                        <li>Uw gegevens over te dragen</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">6. Cookies</h2>
                    <p>Onze website maakt gebruik van cookies om uw ervaring te verbeteren en functionaliteit te waarborgen. U kunt cookies uitschakelen via uw browserinstellingen.</p>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">7. Delen met derden</h2>
                    <p>Wij delen uw gegevens niet met derden, behalve wanneer dit noodzakelijk is voor de uitvoering van onze diensten of wanneer dit wettelijk verplicht is.</p>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">8. Contact</h2>
                    <p>Voor vragen over dit privacybeleid kunt u contact met ons opnemen via:</p>
                    <ul class="list-none mt-2 ml-4">
                        <li>📧 E-mail: info@dutchbikesandscooters.nl</li>
                        <li>📞 Telefoon: 010 - 123 4567</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold mb-3 text-gray-800">9. Wijzigingen</h2>
                    <p>Wij behouden ons het recht voor om dit privacybeleid te wijzigen. De meest recente versie is altijd beschikbaar op onze website.</p>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t">
                <a href="/" class="btn-red text-white px-6 py-3 rounded-full font-semibold inline-block">
                    Terug naar home
                </a>
            </div>
        </div>
    </div>
</section>

</body>
</html>