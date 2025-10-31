<?php
$content = file_get_contents('projet2/projet2/src/pages/GerantDashboard.jsx');
$lines = explode("\n", $content);

$secondReturn = false;
$openDivs = 0;
$closeDivs = 0;
$openParens = 0;
$closeParens = 0;

for($i=0; $i<count($lines); $i++) {
    // Chercher le second return (après la ligne 146)
    if($i > 145 && strpos($lines[$i], 'return (') !== false) {
        $secondReturn = true;
        $startLine = $i + 1;
        echo "Second return statement commence à la ligne $startLine\n";
    }

    if($secondReturn) {
        $openDivs += substr_count($lines[$i], '<div');
        $closeDivs += substr_count($lines[$i], '</div>');
        $openParens += substr_count($lines[$i], '(');
        $closeParens += substr_count($lines[$i], ')');

        if(trim($lines[$i]) === ');') {
            echo "Second return statement se termine à la ligne " . ($i+1) . "\n";
            break;
        }
    }
}

echo "\n=== Analyse du second return ===\n";
echo "Divs ouverts: $openDivs\n";
echo "Divs fermés: $closeDivs\n";
echo "Différence divs: " . ($openDivs - $closeDivs) . "\n\n";

echo "Parenthèses ouvertes: $openParens\n";
echo "Parenthèses fermées: $closeParens\n";
echo "Différence parenthèses: " . ($openParens - $closeParens) . "\n";
?>
