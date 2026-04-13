<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utenti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="mb-4">Dashboard Utenti (Client PHP)</h1>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Aggiungi Utente (POST)</h5>
            <form action="gestore.php" method="POST" class="row g-3">
                <input type="hidden" name="azione" value="CREATE">
                <div class="col-auto">
                    <input type="text" name="nome" class="form-control" placeholder="Nome" required>
                </div>
                <div class="col-auto">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Inserisci</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Cerca Utenti (GET)</h5>
            <form action="index.php" method="GET" class="row g-3 mb-3">
                <div class="col-auto">
                    <input type="text" name="cerca" class="form-control" placeholder="Cerca per Nome">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Cerca</button>
                    <a href="index.php" class="btn btn-primary">Vedi Tutti</a>
                </div>
            </form>
            
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    echo "<tr><td>1</td><td>mia</td><td>mia@libero.it</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Modifica Utente (PUT)</h5>
            <form action="gestore.php" method="POST" class="row g-3">
                <input type="hidden" name="azione" value="UPDATE">
                <div class="col-md-2">
                    <input type="number" name="id" class="form-control" placeholder="ID Utente" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="nome" class="form-control" placeholder="Nuovo Nome">
                </div>
                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Nuova Email">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Aggiorna</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Elimina Utente (DELETE)</h5>
            <form action="gestore.php" method="POST" class="row g-3">
                <input type="hidden" name="azione" value="DELETE">
                <div class="col-auto">
                    <input type="number" name="id" class="form-control" placeholder="ID da eliminare" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-danger">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>