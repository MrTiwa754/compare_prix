<?php
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p1 = str_replace(',', '.', trim($_POST['prix1'] ?? ''));
    $p2 = str_replace(',', '.', trim($_POST['prix2'] ?? ''));
    $p3 = str_replace(',', '.', trim($_POST['prix3'] ?? ''));

    $errors = [];
    if ($p1 === '' || !is_numeric($p1)) $errors[] = "Prix 1 invalide.";
    if ($p2 === '' || !is_numeric($p2)) $errors[] = "Prix 2 invalide.";
    if ($p3 === '' || !is_numeric($p3)) $errors[] = "Prix 3 invalide.";

    if (empty($errors)) {
        $prix1 = (float)$p1;
        $prix2 = (float)$p2;
        $prix3 = (float)$p3;
        $max = max($prix1, $prix2, $prix3);

        $labels = [];
        $eps = 1e-9;
        if (abs($prix1 - $max) < $eps) $labels[] = "1er produit (" . number_format($prix1,2,',',' ') . ")";
        if (abs($prix2 - $max) < $eps) $labels[] = "2e produit (" . number_format($prix2,2,',',' ') . ")";
        if (abs($prix3 - $max) < $eps) $labels[] = "3e produit (" . number_format($prix3,2,',',' ') . ")";

        if (count($labels) === 1) {
            $result = "Le produit le plus cher est : " . $labels[0];
        } else {
            $result = "Plusieurs produits ont le même prix maximum : " . implode(', ', $labels);
        }
    } else {
        $result = implode(' ', $errors);
    }
}
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Comparer 3 prix</title></head>
<body>
  <h1>Comparer 3 prix</h1>
  <form method="post">
    <label>Prix 1: <input name="prix1" step="0.01" value="<?=htmlspecialchars($_POST['prix1'] ?? '')?>"></label><br><br>
    <label>Prix 2: <input name="prix2" step="0.01" value="<?=htmlspecialchars($_POST['prix2'] ?? '')?>"></label><br><br>
    <label>Prix 3: <input name="prix3" step="0.01" value="<?=htmlspecialchars($_POST['prix3'] ?? '')?>"></label><br><br>
    <button type="submit">Comparer</button>
  </form>

  <?php if ($result !== ''): ?>
    <p><strong>Résultat :</strong> <?=htmlspecialchars($result)?></p>
  <?php endif; ?>
</body>
</html>
