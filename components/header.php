<?php
$isHistoryPage = isset($slug) && ($slug === 'history' || $slug === 'my-vehicles');
?>

<style>
:root{
    --dbs-red:#c61f26;
    --dbs-dark-red:#a8181e;
    --dbs-blue:#2d6ea3;
}

.btn-red {
    background-color: var(--dbs-red);
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: 9999px;
    font-weight: 600;
    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
    transition: all 0.3s ease;
}

.btn-red:hover {
    background-color: var(--dbs-dark-red);
    box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
}

.hero {
    background: linear-gradient(
        rgba(45,110,163,0.85),
        rgba(45,110,163,0.85)
    ),
    url('https://irp.cdn-website.com/fcfe634b/dms3rep/multi/HEAD+%283%29.svg');
}

.hamburger.active span:nth-child(1) {
    transform: rotate(-45deg) translate(-5px, 6px);
}

.hamburger.active span:nth-child(2) {
    opacity: 0;
}

.hamburger.active span:nth-child(3) {
    transform: rotate(45deg) translate(-5px, -6px);
}

@media (max-width: 768px) {
    #topbar {
        display: none !important;
    }

    .mobile-actions .btn-red span {
        display: none;
    }

    .mobile-actions .btn-red::after {
        content: '📝';
    }

    .account-icon-desktop {
        display: none !important;
    }

    .service-button {
        display: none !important;
    }
}

@media (min-width: 769px) {
    .account-menu-mobile {
        display: none !important;
    }
}
</style>

<div id="topbar" class="bg-[var(--dbs-red)] text-white text-sm py-2 px-6 flex md:flex-row flex-col md:gap-0 gap-2 justify-between items-center md:text-left text-center transition-all duration-300 md:py-2 md:px-6 py-3 px-4" <?= $isHistoryPage ? 'style="display: none;"' : '' ?>>
    <div>📧 info@dutchbikesandscooters.nl</div>
    <div>📞 010 - 123 4567</div>
</div>

<header id="header" class="bg-white shadow-md fixed w-full transition-all duration-300 z-50 mb-[10vh] text-[var(--dbs-blue)]" style="height: 10vh; <?= $isHistoryPage ? 'top: 0;' : '' ?>">
    <div class="max-w-7xl mx-auto flex justify-between items-center md:px-6 px-4 transition-all duration-300 h-full" id="header-content">
        <div class="flex items-center gap-3 md:max-w-none max-w-[60px]">
            <div class="text-2xl font-bold text-[var(--dbs-red)] w-24">
                <a href="<?= $basePath ?>/">
                    <img src="https://dbs.hiddewierper.me/uploads/logo.jpg" alt="Dutch Bikes and Scooters Logo">
                </a>
            </div>
        </div>

        <!-- Hamburger Menu Button - Moved to right on mobile -->
        <button class="flex md:hidden flex-col cursor-pointer p-2 ml-auto" id="hamburger" aria-label="Toggle menu">
            <span class="w-[25px] h-[3px] bg-[var(--dbs-blue)] my-[3px] transition-all duration-300"></span>
            <span class="w-[25px] h-[3px] bg-[var(--dbs-blue)] my-[3px] transition-all duration-300"></span>
            <span class="w-[25px] h-[3px] bg-[var(--dbs-blue)] my-[3px] transition-all duration-300"></span>
        </button>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex gap-8 font-medium">
            <a href="#" class="hover:text-dbs-blue/80">Home</a>
            <a href="#" class="hover:text-dbs-blue/80">Over ons</a>
            <a href="#" class="hover:text-dbs-blue/80">Fietsen</a>
            <a href="#" class="hover:text-dbs-blue/80">Brommers</a>
            <a href="#" class="hover:text-dbs-blue/80">Contact</a>
        </nav>

        <div class="flex items-center md:gap-4 gap-2">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $basePath ?>/my-vehicles" class="account-icon-desktop flex items-center gap-2 text-[var(--dbs-blue)] hover:text-[var(--dbs-dark-red)] transition font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="hidden md:inline"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
                </a>
            <?php else: ?>
                <a href="<?= $basePath ?>/login" class="account-icon-desktop flex items-center gap-2 text-[var(--dbs-blue)] hover:text-[var(--dbs-dark-red)] transition font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="hidden md:inline">Mijn Voertuigen</span>
                </a>
            <?php endif; ?>

            <a href="<?= $basePath ?>/register-vehicle" class="service-button bg-[var(--dbs-red)] hover:bg-[var(--dbs-dark-red)] text-white px-6 py-2 rounded-full font-semibold shadow hover:shadow-lg transition hidden md:inline-block">
                Serviceverzoek indienen
            </a>
        </div>
    </div>
</header>

<!-- Mobile Menu Backdrop -->
<div class="fixed inset-0 bg-black/50 z-30 opacity-0 pointer-events-none transition-opacity duration-300" id="mobile-backdrop"></div>

<!-- Mobile Menu -->
<div class="hidden fixed top-[10vh] left-0 w-full z-40 max-h-0 overflow-hidden transition-all duration-300 ease-in-out" id="mobile-menu">
    <div class="bg-white mx-4 mt-4 rounded-2xl shadow-2xl overflow-hidden">
        <nav class="flex flex-col">
            <a href="#" class="p-5 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200 border-b border-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Home</span>
            </a>
            <a href="#" class="p-5 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200 border-b border-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Over ons</span>
            </a>
            <a href="#" class="p-5 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200 border-b border-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                </svg>
                <span>Fietsen</span>
            </a>
            <a href="#" class="p-5 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200 border-b border-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
                <span>Brommers</span>
            </a>
            <a href="#" class="p-5 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Contact</span>
            </a>
        </nav>

        <!-- Mobile Menu Footer -->
        <div class="p-5 bg-gradient-to-r from-[var(--dbs-red)]/5 to-[var(--dbs-blue)]/5 border-t border-gray-100 space-y-4">
            <!-- Account Section for Mobile -->
            <div class="account-menu-mobile">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= $basePath ?>/my-vehicles" class="p-4 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
                    </a>
                <?php else: ?>
                    <a href="<?= $basePath ?>/login" class="p-4 flex items-center gap-4 text-[var(--dbs-blue)] font-medium hover:bg-gradient-to-r hover:from-[var(--dbs-red)]/10 hover:to-transparent transition-all duration-200 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Mijn Voertuigen</span>
                    </a>
                <?php endif; ?>
            </div>

            <a href="<?= $basePath ?>" class="block w-full bg-[var(--dbs-red)] hover:bg-[var(--dbs-dark-red)] text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-200 text-center">
                📝 Serviceverzoek indienen
            </a>
        </div>
    </div>
</div>

<script>
    const isHistoryPage = <?= json_encode($isHistoryPage) ?>;
    let lastScrollTop = 0;
    const topbar = document.getElementById('topbar');
    const header = document.getElementById('header');
    const headerContent = document.getElementById('header-content');
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileBackdrop = document.getElementById('mobile-backdrop');

    function openMobileMenu() {
        hamburger.classList.add('active');
        mobileMenu.classList.remove('max-h-0', 'hidden');
        mobileMenu.classList.add('block', 'max-h-[600px]');
        mobileBackdrop.classList.remove('pointer-events-none', 'opacity-0');
        mobileBackdrop.classList.add('opacity-100');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenu() {
        hamburger.classList.remove('active');
        mobileMenu.classList.remove('block', 'max-h-[600px]');
        mobileMenu.classList.add('max-h-0');
        mobileBackdrop.classList.remove('opacity-100');
        mobileBackdrop.classList.add('pointer-events-none', 'opacity-0');
        document.body.style.overflow = '';
        setTimeout(() => mobileMenu.classList.add('hidden'), 300);
    }

    // Hamburger menu toggle
    hamburger.addEventListener('click', function(e) {
        e.stopPropagation();
        if (mobileMenu.classList.contains('max-h-0')) {
            openMobileMenu();
        } else {
            closeMobileMenu();
        }
    });

    // Close mobile menu when clicking backdrop
    mobileBackdrop.addEventListener('click', function() {
        closeMobileMenu();
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!hamburger.contains(event.target) && !mobileMenu.contains(event.target)) {
            closeMobileMenu();
        }
    });

    // Close mobile menu when window is resized to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeMobileMenu();
        }
    });

    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        // Hide topbar on first pixel scroll (only on non-history pages and desktop)
        if (!isHistoryPage && window.innerWidth > 768) {
            if (scrollTop > 0) {
                topbar.style.transform = 'translateY(-100%)';
                topbar.style.opacity = '0';
                header.style.top = '0';
                // Adjust mobile menu position
                mobileMenu.style.top = '10vh';
            } else {
                topbar.style.transform = 'translateY(0)';
                topbar.style.opacity = '1';
                header.style.top = topbar.offsetHeight + 'px';
                // Adjust mobile menu position
                mobileMenu.style.top = (10 + (topbar.offsetHeight / window.innerHeight * 100)) + 'vh';
            }
        }

        // Make header smaller after 50px scroll (on all pages)
        if (scrollTop > 50) {
            header.style.height = '7vh';
            mobileMenu.style.top = '7vh';
        } else {
            header.style.height = '10vh';
            mobileMenu.style.top = '10vh';
        }

        lastScrollTop = scrollTop;
    });

    window.addEventListener('load', function() {
        if (!isHistoryPage && window.innerWidth > 768) {
            header.style.top = topbar.offsetHeight + 'px';
        }
    });
</script>