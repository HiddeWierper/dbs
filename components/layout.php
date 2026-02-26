<?php
  $configPath = __DIR__ . '/../config/config.json';
  $config = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];
  $sitename = $config['sitename'] ?? 'Site Name';
  $enableAccountLink = true;  // this will turn the account link where the profile or the username stands to a logout link 
  $colors = require __DIR__ . '/../config/colors.php';
?>

<?php
function getCurrentPage() {
    // Get the current URL path
    $currentPath = $_SERVER['REQUEST_URI'];

    // Remove query parameters if any
    $currentPath = strtok($currentPath, '?');

    // Get the last part of the URL path
    $pathParts = explode('/', trim($currentPath, '/'));
    $lastPart = end($pathParts);

    // If empty or just a slash, return 'index'
    if (empty($lastPart) || $lastPart === '/') {
        return 'index';
    }

    // Remove .php extension if present
    return basename($lastPart, '.php');
}

$slug = getCurrentPage();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($basePath === '/') {
    $basePath = '';
}


?>

<script>
    window.siteConfig = {
        sitename: <?= json_encode($sitename) ?>,
        basepath: <?= json_encode($config['basepath'] ?? '/') ?>,
        colors: <?= json_encode($colors) ?>
    };
</script>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google-site-verification" content="b3r6aa8C-VUb9A84jlmqcn7yHot1LhXMs9Ds0ZkNqjA" />
  <title><?= htmlspecialchars($sitename, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="./public/css/output.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
  <style>
    :root {
      --color-primary: <?= $colors['primary'] ?>;
      --color-secondary: <?= $colors['secondary'] ?>;
      --color-dark-bg-primary: <?= $colors['dark_bg_primary'] ?>;
      --color-dark-bg-secondary: <?= $colors['dark_bg_secondary'] ?>;
      --color-light-bg: <?= $colors['light_bg'] ?>;
      --color-light-bg-secondary: <?= $colors['light_bg_secondary'] ?>;
      --color-dark-bg-900: <?= $colors['dark_bg_900'] ?>;
      --color-dark-bg-800: <?= $colors['dark_bg_800'] ?>;
      --color-dark-bg-700: <?= $colors['dark_bg_700'] ?>;
      --color-text-dark: <?= $colors['text_dark'] ?>;
      --color-text-light: <?= $colors['text_light'] ?>;
      --color-text-gray-700: <?= $colors['text_gray_700'] ?>;
      --color-text-gray-300: <?= $colors['text_gray_300'] ?>;
      --color-border-gray-300: <?= $colors['border_gray_300'] ?>;
      --color-border-gray-600: <?= $colors['border_gray_600'] ?>;
      --color-border-gray-700: <?= $colors['border_gray_700'] ?>;
      --color-border-gray-200: <?= $colors['border_gray_200'] ?>;
      --color-error: <?= $colors['error'] ?>;
      --color-success: <?= $colors['success'] ?>;
      
      --current-bg: var(--color-light-bg-secondary);
      --current-text: var(--color-text-dark);
    }
    
    html.dark {
      --current-bg: var(--color-dark-bg-900);
      --current-text: var(--color-text-light);
    }
    
    body {
      background-color: var(--current-bg);
      color: var(--current-text);
    }
  </style>
</head>


<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<body data-basePath="<?= $basePath ?>" class="transition-colors duration-300 roboto m-0 p-0 overflow-x-hidden">
  
<?php if ($slug !== 'login'): ?>
<button id="shortcutsHelper" class="z-50 fixed top-4 right-4 p-2 rounded-full transition-all duration-300 cursor-pointer hover:scale-105" style="display: none; color: var(--color-primary);" onmouseover="this.style.backgroundColor='color-mix(in srgb, var(--color-primary) 10%, transparent)'" onmouseout="this.style.backgroundColor='transparent'" title="Keyboard Shortcuts (Shift + ?)">
  <i class="material-icons text-xl transition-transform duration-300">help_outline</i>
</button>
<button id="darkModeToggle" class="z-50 fixed top-4 p-2 rounded-full transition-colors right-[63px]" style="display: none; color: var(--color-primary);">
      <i class="day-icons text-xl"></i>
    </button>
    <?php if (isset($_SESSION['user_id'])): ?>
  <?php if ($enableAccountLink): ?>
    <a href="<?= $slug === 'account' ? $basePath . '/' : $basePath. '/account' ?>" title="Account"
       class="group w-[125px] z-50 fixed flex justify-center top-4 right-28 p-2 pr-0 rounded-full transition-all duration-300 cursor-pointer" style="display: none; color: var(--color-primary);" onmouseover="this.style.backgroundColor='color-mix(in srgb, var(--color-primary) 10%, transparent)'" onmouseout="this.style.backgroundColor='transparent'">
      <span class="font-medium absolute opacity-100 group-hover:opacity-0 transition-opacity duration-300"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
      <span class="font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300"><?= $slug === 'account' ? 'Home' : 'Account' ?></span>
    </a>
  <?php else: ?>
    <a href="<?= $basePath. '/logout' ?>" title="Logout"
       class="group w-[125px] z-50 fixed flex justify-center top-4 right-28 p-2 pr-0 rounded-full transition-all duration-300 cursor-pointer" style="display: none; color: var(--color-primary);" onmouseover="this.style.backgroundColor='color-mix(in srgb, var(--color-primary) 10%, transparent)'" onmouseout="this.style.backgroundColor='transparent'">
      <span class="font-medium absolute opacity-100 group-hover:opacity-0 transition-opacity duration-300"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
      <span class="font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300">Logout</span>
    </a>
  <?php endif; ?>
<?php else: ?>
  <a href="<?= $basePath. '/login' ?>"
     class="z-50 fixed top-4 right-28 p-2 rounded-full transition-all duration-300 cursor-pointer hover:scale-105" style="display: none; color: var(--color-primary);" onmouseover="this.style.backgroundColor='color-mix(in srgb, var(--color-primary) 10%, transparent)'" onmouseout="this.style.backgroundColor='transparent'">
    <i class="fa-solid w-[26px] h-[26px] flex! justify-center items-center fa-user transition-transform duration-300"></i>
  </a>
<?php endif; ?>
<?php endif; ?>
  <main>
    <?php include $page_content; ?>
    <div class="fixed bottom-4 left-4 z-50 ">
  <span id="versionBadge"
        class="px-3 py-1 rounded-full font-mono font-bold text-xs tracking-widest transition-all duration-300 <?php echo (isset($_SESSION['user_id']) && isset($_SESSION['google_user'])) ? 'cursor-pointer pointer-events-auto hover:scale-105' : ''; ?>"
        style="background: color-mix(in srgb, var(--color-primary) 13%, transparent); color: var(--color-primary); box-shadow: 0 2px 8px 0 color-mix(in srgb, var(--color-primary) 7%, transparent);"
        <?php echo (isset($_SESSION['google_login']) && $_SESSION['google_login'] === true) ? 'contenteditable="true" title="Click to edit version"' : ''; ?>>
    <?php echo htmlspecialchars($version); ?>
  </span>
</div>
  </main>

  <?php
  require_once 'footer.php'
  ?>
<?php
  require_once 'alerts/success_alert.php';
  require_once 'alerts/error_alert.php';
  require_once 'alerts/danger_alert.php';
?>
  <script src="./public/js/script.js"></script>
  <script src="./public/js/darkmode.js"></script>
  <script src="./public/js/template.js"></script>
  <script src="./public/js/alert.js"></script>
</body>
</html>