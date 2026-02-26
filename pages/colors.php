<?php
$colorsPath = __DIR__ . '/../config/colors.php';
$colors = require $colorsPath;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newColors = [
        'primary' => $_POST['primary'] ?? '#00faa0',
        'secondary' => $_POST['secondary'] ?? '#9f9ab1',
        'dark_bg_primary' => $_POST['dark_bg_primary'] ?? '#3a3a52',
        'dark_bg_secondary' => $_POST['dark_bg_secondary'] ?? '#2a2a42',
        'light_bg' => $_POST['light_bg'] ?? '#fff',
        'light_bg_secondary' => $_POST['light_bg_secondary'] ?? '#f9fafb',
        'dark_bg_900' => $_POST['dark_bg_900'] ?? '#111827',
        'dark_bg_800' => $_POST['dark_bg_800'] ?? '#1f2937',
        'dark_bg_700' => $_POST['dark_bg_700'] ?? '#374151',
        'text_dark' => $_POST['text_dark'] ?? '#3a3a52',
        'text_light' => $_POST['text_light'] ?? '#fff',
        'text_gray_700' => $_POST['text_gray_700'] ?? '#374151',
        'text_gray_300' => $_POST['text_gray_300'] ?? '#d1d5db',
        'border_gray_300' => $_POST['border_gray_300'] ?? '#d1d5db',
        'border_gray_600' => $_POST['border_gray_600'] ?? '#4b5563',
        'border_gray_700' => $_POST['border_gray_700'] ?? '#374151',
        'border_gray_200' => $_POST['border_gray_200'] ?? '#e5e7eb',
        'error' => $_POST['error'] ?? '#ef4444',
        'success' => $_POST['success'] ?? '#00faa0',
    ];
    
    $content = "<?php\nreturn " . var_export($newColors, true) . ";\n";
    file_put_contents($colorsPath, $content);
    
    $_SESSION['success'] = 'Colors updated successfully!';
    header('Location: ' . $basePath . '/colors');
    exit;
}
?>

<style>
  .color-settings-card {
    background-color: var(--color-light-bg);
  }
  html.dark .color-settings-card {
    background-color: var(--color-dark-bg-800) !important;
  }
  html.dark h1, html.dark h2 {
    color: var(--color-text-light) !important;
  }
  html.dark label {
    color: var(--color-text-gray-300) !important;
  }
  html.dark .input-field {
    background-color: var(--color-dark-bg-700) !important;
    border-color: var(--color-border-gray-600) !important;
    color: var(--color-text-light) !important;
  }
  html.dark .section-divider {
    border-color: var(--color-border-gray-700) !important;
  }
</style>

<div class="min-h-screen p-8">
    <div class="max-w-6xl mx-auto">
        <div class="color-settings-card rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold mb-8" style="color: var(--color-text-dark);">Color Settings</h1>
            
            <form method="POST" class="space-y-8">
                
                <div>
                    <h2 class="text-xl font-semibold mb-4" style="color: var(--color-text-dark);">Primary Colors</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Primary Color</label>
                            <div class="flex gap-2">
                                <input type="color" name="primary" value="<?= $colors['primary'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['primary'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Secondary Color</label>
                            <div class="flex gap-2">
                                <input type="color" name="secondary" value="<?= $colors['secondary'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['secondary'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-4" style="color: var(--color-text-dark);">Dark Mode Backgrounds</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Dark BG Primary</label>
                            <div class="flex gap-2">
                                <input type="color" name="dark_bg_primary" value="<?= $colors['dark_bg_primary'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['dark_bg_primary'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Dark BG Secondary</label>
                            <div class="flex gap-2">
                                <input type="color" name="dark_bg_secondary" value="<?= $colors['dark_bg_secondary'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['dark_bg_secondary'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Dark BG 900</label>
                            <div class="flex gap-2">
                                <input type="color" name="dark_bg_900" value="<?= $colors['dark_bg_900'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['dark_bg_900'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Dark BG 800</label>
                            <div class="flex gap-2">
                                <input type="color" name="dark_bg_800" value="<?= $colors['dark_bg_800'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['dark_bg_800'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Dark BG 700</label>
                            <div class="flex gap-2">
                                <input type="color" name="dark_bg_700" value="<?= $colors['dark_bg_700'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['dark_bg_700'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-4" style="color: var(--color-text-dark);">Light Mode Backgrounds</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Light BG</label>
                            <div class="flex gap-2">
                                <input type="color" name="light_bg" value="<?= $colors['light_bg'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['light_bg'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Light BG Secondary</label>
                            <div class="flex gap-2">
                                <input type="color" name="light_bg_secondary" value="<?= $colors['light_bg_secondary'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['light_bg_secondary'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-4" style="color: var(--color-text-dark);">Text Colors</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Text Dark</label>
                            <div class="flex gap-2">
                                <input type="color" name="text_dark" value="<?= $colors['text_dark'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['text_dark'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Text Light</label>
                            <div class="flex gap-2">
                                <input type="color" name="text_light" value="<?= $colors['text_light'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['text_light'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Text Gray 700</label>
                            <div class="flex gap-2">
                                <input type="color" name="text_gray_700" value="<?= $colors['text_gray_700'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['text_gray_700'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Text Gray 300</label>
                            <div class="flex gap-2">
                                <input type="color" name="text_gray_300" value="<?= $colors['text_gray_300'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['text_gray_300'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-4" style="color: var(--color-text-dark);">Border Colors</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Border Gray 200</label>
                            <div class="flex gap-2">
                                <input type="color" name="border_gray_200" value="<?= $colors['border_gray_200'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['border_gray_200'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Border Gray 300</label>
                            <div class="flex gap-2">
                                <input type="color" name="border_gray_300" value="<?= $colors['border_gray_300'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['border_gray_300'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Border Gray 600</label>
                            <div class="flex gap-2">
                                <input type="color" name="border_gray_600" value="<?= $colors['border_gray_600'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['border_gray_600'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Border Gray 700</label>
                            <div class="flex gap-2">
                                <input type="color" name="border_gray_700" value="<?= $colors['border_gray_700'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['border_gray_700'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-4" style="color: var(--color-text-dark);">Status Colors</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Error Color</label>
                            <div class="flex gap-2">
                                <input type="color" name="error" value="<?= $colors['error'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['error'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--color-text-gray-700);">Success Color</label>
                            <div class="flex gap-2">
                                <input type="color" name="success" value="<?= $colors['success'] ?>" class="h-10 w-20 rounded cursor-pointer">
                                <input type="text" value="<?= $colors['success'] ?>" class="input-field flex-1 px-3 py-2 border rounded" style="background-color: var(--color-light-bg); border-color: var(--color-border-gray-300); color: var(--color-text-dark);" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-6 section-divider" style="border-top: 1px solid var(--color-border-gray-200);">
                    <button type="button" id="syncColors" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Sync from auth.dayteam.nl
                    </button>
                    <button type="submit" class="px-6 py-2 rounded-lg font-medium text-white transition-colors" style="background-color: var(--color-primary);">
                        Save Colors
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[type="color"]').forEach(colorInput => {
    const textInput = colorInput.parentElement.querySelector('input[type="text"]');
    colorInput.addEventListener('input', (e) => {
        textInput.value = e.target.value;
    });
});

document.getElementById('syncColors').addEventListener('click', async () => {
    try {
        const response = await fetch('DAY-template/api/sync-colors');
        const result = await response.json();

        if (result.success) {
            alert('Colors synced successfully!');
            location.reload();
        } else {
            alert('Sync failed: ' + result.error);
        }
    } catch (error) {
        alert('Sync failed: ' + error.message);
    }
});
</script>