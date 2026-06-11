<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Exercício 01</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/bootstrap.min.css'>
    <script src='js/bootstrap.min.js'></script>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Exercício 01</h1>
        <h3 class="text-justify mt-5">Resultado</h3>

        <?php
        $val   = (float) $_POST['val'];
        $qua   = (int)   $_POST['qua'];
        $subtotal = $val * $qua;
        $imposto  = $subtotal * 0.05;
        $total    = $subtotal + $imposto;

        echo "<p>Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . "</p>";
        echo "<p>Imposto (5%): R$ " . number_format($imposto, 2, ',', '.') . "</p>";
        echo "<p><strong>Total com imposto: R$ " . number_format($total, 2, ',', '.') . "</strong></p>";
        ?>

        <div class="row mt-3">
            <div class="col-md-4 d-grid gap-2">
                <a href="index.php" class="btn btn-light">Voltar</a>
            </div>
        </div>
    </div>
</body>
</html>
