<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $error = 'Vul alle velden in';
        } else {
            $pdo = connectToDatabase();
            $user = authenticateUser($pdo, $email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['picture'] = $user['picture'];
                $_SESSION['google_login'] = false;
                
                header('Location: ' . $basePath . '/');
                exit;
            } else {
                $error = 'Onjuist e-mailadres of wachtwoord';
            }
        }
    } elseif (isset($_POST['register'])) {
        $email = $_POST['reg_email'] ?? '';
        $password = $_POST['reg_password'] ?? '';
        $name = $_POST['reg_name'] ?? '';
        $confirmPassword = $_POST['reg_confirm_password'] ?? '';
        
        if (empty($email) || empty($password) || empty($name) || empty($confirmPassword)) {
            $error = 'Vul alle velden in';
        } elseif ($password !== $confirmPassword) {
            $error = 'Wachtwoorden komen niet overeen';
        } elseif (strlen($password) < 6) {
            $error = 'Wachtwoord moet minimaal 6 tekens zijn';
        } else {
            $pdo = connectToDatabase();
            $userId = registerUser($pdo, $email, $password, $name);
            
            if ($userId) {
                $success = 'Account succesvol aangemaakt! Je kunt nu inloggen.';
            } else {
                $error = 'E-mailadres is al in gebruik';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inloggen - Dutch Bikes And Scooters</title>
</head>

<body class="font-sans text-gray-800">

<?php include __DIR__ . '/../components/header.php'; ?>

<section class="hero py-20 flex items-center justify-center">
    <div class="w-full max-w-md mx-auto px-6">
        <div class="bg-white rounded-lg shadow-xl p-8">
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <div class="mb-6">
                <div class="flex border-b">
                    <button onclick="showTab('login')" id="loginTab" class="flex-1 py-2 px-4 text-center font-semibold border-b-2 border-[var(--dbs-red)] text-[var(--dbs-red)]">
                        Inloggen
                    </button>
                    <button onclick="showTab('register')" id="registerTab" class="flex-1 py-2 px-4 text-center font-semibold text-gray-500 hover:text-gray-700">
                        Registreren
                    </button>
                </div>
            </div>

            <div id="loginForm">
                <h1 class="text-3xl font-bold mb-4 text-gray-800">Welkom terug</h1>
                
                <form method="POST" class="mb-6">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">E-mail</label>
                        <input type="email" name="email" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Wachtwoord</label>
                        <input type="password" name="password" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none">
                    </div>
                    <button type="submit" name="login" class="btn-red w-full px-6 py-3 text-white font-medium rounded-full hover:shadow-lg transition">
                        Inloggen
                    </button>
                </form>

                <div class="relative mb-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Of</span>
                    </div>
                </div>

                <a href="<?php echo $basePath; ?>/google_login"
                  onclick="window.open(this.href, 'googleLogin', 'width=500,height=600,scrollbars=yes,resizable=yes'); return false;"
                  class="w-full flex items-center justify-center px-6 py-3 bg-white border-2 border-gray-300 text-gray-700 font-medium rounded-full hover:bg-gray-50 transition">
                  <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                  </svg>
                  Inloggen met Google
                </a>
            </div>

            <div id="registerForm" class="hidden">
                <h1 class="text-3xl font-bold mb-4 text-gray-800">Account aanmaken</h1>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Naam</label>
                        <input type="text" name="reg_name" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">E-mail</label>
                        <input type="email" name="reg_email" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Wachtwoord</label>
                        <input type="password" name="reg_password" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Bevestig wachtwoord</label>
                        <input type="password" name="reg_confirm_password" required class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none">
                    </div>
                    <button type="submit" name="register" class="btn-red w-full px-6 py-3 text-white font-medium rounded-full hover:shadow-lg transition">
                        Registreren
                    </button>
                </form>
            </div>

            <div class="text-center mt-6">
              <p class="text-sm text-gray-500">
                Door in te loggen ga je akkoord met onze voorwaarden<br>
                en accepteer je ons privacybeleid.
              </p>
            </div>
        </div>
    </div>
</section>

<script>
function showTab(tab) {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const loginTab = document.getElementById('loginTab');
    const registerTab = document.getElementById('registerTab');
    
    if (tab === 'login') {
        loginForm.classList.remove('hidden');
        registerForm.classList.add('hidden');
        loginTab.classList.add('border-[var(--dbs-red)]', 'text-[var(--dbs-red)]');
        loginTab.classList.remove('text-gray-500');
        registerTab.classList.remove('border-[var(--dbs-red)]', 'text-[var(--dbs-red)]');
        registerTab.classList.add('text-gray-500');
    } else {
        loginForm.classList.add('hidden');
        registerForm.classList.remove('hidden');
        registerTab.classList.add('border-[var(--dbs-red)]', 'text-[var(--dbs-red)]');
        registerTab.classList.remove('text-gray-500');
        loginTab.classList.remove('border-[var(--dbs-red)]', 'text-[var(--dbs-red)]');
        loginTab.classList.add('text-gray-500');
    }
}
</script>

</body>
</html>