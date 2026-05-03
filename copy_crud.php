<?php
$sourceDir = __DIR__ . '/resources/views/admin/berita';
$entities = ['kategori' => 'Kategori'];

foreach ($entities as $folder => $name) {
    $targetDir = __DIR__ . '/resources/views/admin/' . $folder;
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    
    foreach (['index.blade.php', 'create.blade.php', 'update.blade.php'] as $file) {
        $content = file_get_contents("$sourceDir/$file");
        $content = str_replace('admin/berita', "admin/$folder", $content);
        $content = str_replace('Berita', $name, $content);
        $content = str_replace('berita', $folder, $content);
        file_put_contents("$targetDir/$file", $content);
    }
}
echo "Done";
