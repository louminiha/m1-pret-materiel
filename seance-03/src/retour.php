<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // echo 'plo';
    header('Location: detail.php?id=' . (int) ($_GET['pret_id'] ?? 0));
    exit;
} else {
    // echo 'lolll';
    // on get le pret
    $pretId = $_POST['pret_id'] ?? null;
    if ($pretId === null || !is_numeric($pretId)) {
        header('Location: detail.php?id=' . (int) ($_GET['pret_id'] ?? 0));
        exit;
    }
    $sql = "SELECT * FROM prets WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":id", $pretId, PDO::PARAM_INT);
    $stmt->execute();
    $pret = $stmt->fetch(PDO::FETCH_ASSOC);
    $date_retour_effective = date('Y-m-d');
    $id_equipement = $pret['equipement_id'];
    // echo 'date retour effective : ' . $pret["date_retour_effective"] ;
    if ($pret["date_retour_effective"] !== null || $pret["date_retour_effective"] !== "") {
        $sql = "UPDATE prets SET date_retour_effective = :date_retour where id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":date_retour", $date_retour_effective);
        $stmt->bindParam(":id", $pretId, PDO::PARAM_INT);
        $stmt->execute();
        // remettre  à disponible
        $sql = "UPDATE equipements SET etat = 'Disponible' WHERE id = :equipement_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":equipement_id", $id_equipement, PDO::PARAM_INT);
        $stmt->execute();
        echo 'Equipement remis à disposition';  
        header('Location: detail.php?id=' . (int) ($id_equipement ?? 0));
    }
}
?>