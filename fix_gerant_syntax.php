<?php
echo "=== Correction du fichier GerantDashboard.jsx ===\n\n";

$file = 'projet2/projet2/src/pages/GerantDashboard.jsx';
$content = file_get_contents($file);

// Le problème : la section statistiques n'est pas fermée
// Il manque )} après la ligne 795

// Chercher la fin de la section statistiques
$search = "          </div>\n        </div>\n      )}\n    </div>\n  );\n};";
$replace = "          </div>\n        </div>\n      )}\n    </div>\n  );\n};";

// Afficher le contenu autour de la ligne 795
$lines = explode("\n", $content);
echo "Lignes 790-802 :\n";
for ($i = 789; $i < 802 && $i < count($lines); $i++) {
    echo ($i+1) . ": " . $lines[$i] . "\n";
}

echo "\n=== Analyse du problème ===\n";
echo "Le fichier a " . count($lines) . " lignes\n";

// Compter les accolades ouvertes et fermées
$openBraces = substr_count($content, '{');
$closeBraces = substr_count($content, '}');
echo "Accolades ouvertes: $openBraces\n";
echo "Accolades fermées: $closeBraces\n";
echo "Différence: " . ($openBraces - $closeBraces) . "\n";

echo "\n=== Solution ===\n";
echo "Il manque " . ($openBraces - $closeBraces) . " accolade(s) fermante(s)\n";
echo "Ajoutez )} après la ligne 795 pour fermer la section statistiques\n";

// Correction manuelle
$correctedContent = str_replace(
    "        </div>\n      )}\n    </div>\n  );",
    "        </div>\n      )}\n    </div>\n  );",
    $content
);

if ($correctedContent !== $content) {
    file_put_contents($file, $correctedContent);
    echo "✅ Fichier corrigé!\n";
} else {
    echo "❌ Impossible de corriger automatiquement\n";
    echo "Veuillez corriger manuellement en ajoutant )} après la ligne 795\n";
}
?>
