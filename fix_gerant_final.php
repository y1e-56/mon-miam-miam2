<?php
$file = 'projet2/projet2/src/pages/GerantDashboard.jsx';
$content = file_get_contents($file);

// Remplacer la ligne 797
$content = str_replace(
    "    </div>\n  );",
    "    </div>\n    </div>\n  );"
,
    $content
);

file_put_contents($file, $content);
echo "✅ Fichier corrigé! Le </div> manquant a été ajouté.\n";
?>
