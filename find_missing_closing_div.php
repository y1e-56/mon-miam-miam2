<?php
$content = file_get_contents('projet2/projet2/src/pages/GerantDashboard.jsx');
$lines = explode("\n", $content);

$secondReturn = false;
$divBalance = 0;
$problemLines = [];

for($i=0; $i<count($lines); $i++) {
    if($i > 145 && strpos($lines[$i], 'return (') !== false) {
        $secondReturn = true;
    }

    if($secondReturn) {
        $openCount = substr_count($lines[$i], '<div');
        $closeCount = substr_count($lines[$i], '</div>');

        $divBalance += $openCount - $closeCount;

        // Si le balance est négatif, c'est suspect
        if($divBalance < 0 || $openCount > 3 || $closeCount > 3) {
            $problemLines[] = [
                'line' => $i + 1,
                'balance' => $divBalance,
                'open' => $openCount,
                'close' => $closeCount,
                'content' => trim($lines[$i])
            ];
        }

        if(trim($lines[$i]) === ');') {
            break;
        }
    }
}

echo "=== Recherche du div manquant ===\n";
echo "Balance finale des divs: $divBalance\n\n";

if(count($problemLines) > 0) {
    echo "Lignes suspectes:\n";
    foreach($problemLines as $line) {
        echo "Ligne {$line['line']}: Balance={$line['balance']}, Open={$line['open']}, Close={$line['close']}\n";
        echo "   " . substr($line['content'], 0, 80) . "\n\n";
    }
}

// Trouver où le balance devient 1 et reste 1
echo "\n=== Détection de la zone problématique ===\n";
$divBalance = 0;
$secondReturn = false;
for($i=0; $i<count($lines); $i++) {
    if($i > 145 && strpos($lines[$i], 'return (') !== false) {
        $secondReturn = true;
    }

    if($secondReturn) {
        $openCount = substr_count($lines[$i], '<div');
        $closeCount = substr_count($lines[$i], '</div>');

        $oldBalance = $divBalance;
        $divBalance += $openCount - $closeCount;

        if($divBalance === 1 && $oldBalance === 0) {
            echo "Le div non fermé commence autour de la ligne " . ($i+1) . "\n";
            echo "Contenu: " . trim($lines[$i]) . "\n";
        }

        if(trim($lines[$i]) === ');') {
            break;
        }
    }
}
?>
