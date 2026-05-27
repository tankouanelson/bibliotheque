<?php
// download_covers.php
// Ouvre cette page UNE FOIS pour télécharger toutes les couvertures
// Ensuite supprime ce fichier

$covers = [
    'vieux_negre.jpg'      => 'https://covers.openlibrary.org/b/isbn/2708700324-L.jpg',
    'une_vie_de_boy.jpg'   => 'https://covers.openlibrary.org/b/isbn/2708700162-L.jpg',
    'mission_terminee.jpg' => 'https://covers.openlibrary.org/b/isbn/2070368157-L.jpg',
    'enfant_noir.jpg'      => 'https://covers.openlibrary.org/b/isbn/2070368068-L.jpg',
    'aventure_ambigue.jpg' => 'https://covers.openlibrary.org/b/isbn/2081212897-L.jpg',
    'si_longue_lettre.jpg' => 'https://covers.openlibrary.org/b/isbn/2708703277-L.jpg',
    'bouts_de_bois.jpg'    => 'https://covers.openlibrary.org/b/isbn/2266003763-L.jpg',
    'allah.jpg'            => 'https://covers.openlibrary.org/b/isbn/2020418711-L.jpg',
    'amkoullel.jpg'        => 'https://covers.openlibrary.org/b/isbn/2742721630-L.jpg',
    'monde_effondre.jpg'   => 'https://covers.openlibrary.org/b/isbn/0385474547-L.jpg',
    'algorithmes.jpg'      => 'https://covers.openlibrary.org/b/isbn/0262033844-L.jpg',
    'reseaux.jpg'          => 'https://covers.openlibrary.org/b/isbn/9782744074806-L.jpg',
    'cybersecurite.jpg'    => 'https://covers.openlibrary.org/b/isbn/9780134444284-L.jpg',
];

$dir = __DIR__ . '/assets/covers/';
if (!is_dir($dir)) mkdir($dir, 0755, true);

echo "<h2>Téléchargement des couvertures...</h2><pre>";

$ctx = stream_context_create([
    'http' => [
        'timeout' => 15,
        'header'  => "User-Agent: Mozilla/5.0\r\n",
    ]
]);

foreach ($covers as $filename => $url) {
    $path = $dir . $filename;
    $data = @file_get_contents($url, false, $ctx);
    
    if ($data && strlen($data) > 500) {
        file_put_contents($path, $data);
        echo "✅ $filename (" . round(strlen($data)/1024, 1) . " Ko)\n";
    } else {
        echo "❌ $filename — échec ($url)\n";
    }
}

echo "</pre><h3>✅ Terminé ! <a href=\'portail.php\'>Aller au portail</a></h3>";
echo "<p style=\'color:red\'>Supprime ce fichier download_covers.php après utilisation !</p>";
?>