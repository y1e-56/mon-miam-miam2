<?php
$content = file_get_contents('projet2/projet2/src/pages/GerantDashboard.jsx');
$lines = explode("\n", $content);

$inReturn = false;
$openDivs = 0;
$closeDivs = 0;

for($i=0; $i<count($lines); $i++) {
    if(strpos($lines[$i], 'return (') !== false) {
        $inReturn = true;
        echo "Return statement commence à la ligne " . ($i+1) . "\n";
    }

    if($inReturn) {
        $openDivs += substr_count($lines[$i], '<div');
        $closeDivs += substr_count($lines[$i], '</div>');

        if(trim($lines[$i]) === ');') {
            echo "Return statement se termine à la ligne " . ($i+1) . "\n";
            break;
        }
    }
}

echo "\n=== Analyse des balises DIV ===\n";
echo "Divs ouverts: $openDivs\n";
echo "Divs fermés: $closeDivs\n";
echo "Différence: " . ($openDivs - $closeDivs) . "\n";

if ($openDivs !== $closeDivs) {
    echo "\n❌ Les balises div ne sont pas équilibrées!\n";
} else {
    echo "\n✅ Les balises div sont équilibrées\n";
}
?>
