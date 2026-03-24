<?php
$files = [
    'about' => 'À propos',
    'director' => 'Mot du Directeur',
    'levels' => 'Niveaux',
    'results' => 'Résultats'
];

foreach ($files as $name => $title) {
    if (!file_exists($name . '.html')) continue;
    $content = file_get_contents($name . '.html');
    
    // Find where breadcrumb starts
    $startPos = strpos($content, '<!-- BREADCRUMB -->');
    // Find where footer starts
    $endPos = strpos($content, '<!-- FOOTER -->');
    
    if ($startPos !== false && $endPos !== false) {
        $body = substr($content, $startPos, $endPos - $startPos);
        
        $newContent = "<?php\n\$page_title = \"$title\";\ninclude 'includes/header.php';\n?>\n\n";
        $newContent .= $body;
        $newContent .= "<?php include 'includes/footer.php'; ?>\n";
        
        file_put_contents($name . '.php', $newContent);
        echo "Migrated $name.html to $name.php\n";
    }
}
?>
