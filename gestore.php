<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $azione = $_POST['azione'];

    if ($azione === 'CREATE') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
    } 
    elseif ($azione === 'UPDATE') {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
    } 
    elseif ($azione === 'DELETE') {
        $id = $_POST['id'];
    }

    header("Location: index.php");
    exit();
}
?>