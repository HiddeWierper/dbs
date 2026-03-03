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
<title>Dutch Bikes And Scooters</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans text-gray-800">

<?php include __DIR__ . '/../components/header.php'; ?>

<section class="hero py-20">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 items-center px-6">

        <div class="text-white">
            <h1 class="text-5xl font-bold leading-tight mb-6">
                Vind de fiets die<br>bij jou past!
            </h1>
            <p class="mb-6 opacity-90">
                Welkom bij Dutch Bikes and Scooters
            </p>

            <div class="flex gap-4">
                <a href="<?= $basePath ?>/register-vehicle" class="btn-red text-white px-6 py-3 rounded-full font-semibold shadow hover:shadow-lg">
                    Serviceverzoek indienen
                </a>
                <a href="#" class="bg-white text-gray-800 px-6 py-3 rounded-full font-semibold shadow hover:bg-gray-100">
                    Fietsen bekijken
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8 text-black">

            <h2 class="text-2xl font-bold mb-2">Neem contact op</h2>
            <p class="text-gray-500 text-sm mb-6">Heeft u een vraag of opmerking? Wij helpen u graag verder.</p>

            <div id="contactMessage" class="hidden p-4 rounded-lg mb-5 text-sm"></div>

            <form id="contactForm">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block font-semibold mb-2 text-sm">Naam *</label>
                        <input type="text" name="name" required placeholder="Uw volledige naam"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-sm">Telefoonnummer</label>
                        <input type="tel" name="phone" placeholder="Uw telefoonnummer"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">E-mailadres *</label>
                    <input type="email" name="email" required placeholder="uw@email.nl"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2 text-sm">Onderwerp *</label>
                    <input type="text" name="subject" required placeholder="Waar gaat uw bericht over?"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition">
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2 text-sm">Bericht *</label>
                    <textarea name="message" required rows="4" placeholder="Schrijf hier uw bericht..."
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition resize-none"></textarea>
                </div>

                <button type="submit" id="contactSubmitBtn"
                        class="w-full btn-red text-white py-3 rounded-full font-semibold shadow hover:shadow-lg transition disabled:opacity-60 disabled:cursor-not-allowed">
                    Bericht versturen
                </button>
            </form>
        </div>
    </div>
    <div class="partner-companies w-full flex justify-between flex-col">
        <div class="mt-16 mb-12">
          <h2 class="text-lg font-bold flex justify-center">Partners met meerdere bedrijven</h2>
        </div>
        <div>
            <ul class="w-full flex justify-evenly">
                <li class="flex justify-center items-center h-auto"><a href=""><img class="h-12 hover:scale-110" src="https://lirp.cdn-website.com/fcfe634b/dms3rep/multi/opt/2-738a3451-300w.png" alt=""></a></li>
                <li class="flex justify-center items-center h-auto"><a href=""><img class="h-12 hover:scale-110" src="https://lirp.cdn-website.com/fcfe634b/dms3rep/multi/opt/1-d5e09503-300w.png" alt=""></a></li>
                <li class="flex justify-center items-center h-auto"><a href=""><img class="h-12 hover:scale-110" src="https://lirp.cdn-website.com/fcfe634b/dms3rep/multi/opt/2-738a3451-300w.png" alt=""></a></li>
                <li class="flex justify-center items-center h-auto"><a href=""><img class="h-12 hover:scale-110" src="https://lirp.cdn-website.com/fcfe634b/dms3rep/multi/opt/1-d5e09503-300w.png" alt=""></a></li>
                <li class="flex justify-center items-center h-auto"><a href=""><img class="h-12 hover:scale-110" src="https://lirp.cdn-website.com/fcfe634b/dms3rep/multi/opt/2-738a3451-300w.png" alt=""></a></li>   
            </ul>
        </div>
    </div>
</section>

<section class="bg-[#FAF9f6] text-black pt-12">
  <div class="w-full flex justify-center items-center flex-col">
    <h1 class="text-4xl">Waarom kiezen voor ons?</h1>
    <h3>Wij staan voor u klaar</h3>
  </div>

  <div class="flex justify-center items-center flex-wrap gap-8 px-8 pb-12">
    <div class="card w-72 rounded-2xl bg-white p-6 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 border border-gray-100">
      <div class="text-3xl mb-3">📦</div>
      <h2 class="text-lg font-semibold mb-2 text-gray-800">Flexibele Leaseopties voor Bezorgdiensten</h2>
      <p class="text-gray-500 text-sm leading-relaxed">Dutch Bikes and Scooters begrijpt de unieke behoeften van bezorgdiensten. Daarom bieden we flexibele leaseopties aan die zijn afgestemd op jouw bedrijfsvoering.</p>
    </div>
    <div class="card w-80 rounded-2xl bg-white p-8 shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
      <div class="text-4xl mb-4">🛵</div>
      <h2 class="text-xl font-bold mb-3 text-gray-800">Uitgebreid Assortiment van Topmerken</h2>
      <p class="text-gray-500 text-sm leading-relaxed">Als officiële dealer van Moteo (brommers) en Giant (fietsen), biedt Dutch Bikes and Scooters een breed scala aan hoogwaardige scooters en fietsen.</p>
    </div>
    <div class="card w-72 rounded-2xl bg-white p-6 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 border border-gray-100">
      <div class="text-3xl mb-3">🔧</div>
      <h2 class="text-lg font-semibold mb-2 text-gray-800">Compleet Servicepakket voor Bedrijven en Particulieren</h2>
      <p class="text-gray-500 text-sm leading-relaxed">Naast de verkoop van scooters en fietsen, biedt Dutch Bikes and Scooters ook een uitgebreid servicepakket. Van onderhoud en reparaties tot advies en ondersteuning, wij zorgen ervoor dat jouw voertuig in topconditie blijft.</p>
    </div>
  </div>
</section>

<script>
    const contactForm = document.getElementById('contactForm');
    const contactSubmitBtn = document.getElementById('contactSubmitBtn');
    const contactMessage = document.getElementById('contactMessage');

    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        contactSubmitBtn.disabled = true;
        contactSubmitBtn.textContent = 'Verzenden...';

        const formData = new FormData(contactForm);

        try {
            const response = await fetch('<?= $basePath ?>/api/contact.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showContactMessage(result.message || 'Uw bericht is verzonden!', 'success');
                contactForm.reset();
            } else {
                showContactMessage(result.message || 'Er is iets misgegaan', 'error');
            }
        } catch (error) {
            showContactMessage('Fout bij het verzenden: ' + error.message, 'error');
        } finally {
            contactSubmitBtn.disabled = false;
            contactSubmitBtn.textContent = 'Bericht versturen';
        }
    });

    function showContactMessage(text, type) {
        contactMessage.textContent = text;
        contactMessage.className = `p-4 rounded-lg mb-5 text-sm ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
        contactMessage.classList.remove('hidden');
        setTimeout(() => {
            contactMessage.classList.add('hidden');
        }, 5000);
    }
</script>

</body>
</html>