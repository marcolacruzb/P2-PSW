<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Exercício 02</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/bootstrap.min.css'>
    <script src='js/bootstrap.min.js'></script>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Exercício 02</h1>
        <h3 class="text-justify mt-5">Valor do imposto de renda a ser pago.</h3>

        <?php
        $sal = $_POST['sal'];
        $imp = 0;
        if ($sal <= 2000){
            echo "Você está isento de imposto de renda.";
        } else if ($sal > 2000 && $sal <= 3000 ){
            $imp = $sal * 0.075;
            echo "O imposto de renda a ser pago será de: $imp";
        } else if ($sal > 3000 && $sal <= 5000 ){
            $imp = $sal * 0.15;
            echo "O imposto de renda a ser pago será de: $imp";
        } else if ($sal > 5000 ){
            $imp = $sal * 0.225;
            echo "O imposto de renda a ser pago será de: $imp";
        }

        ?>

            <div class="row mt-1">
                <div class="col-md-4 d-grid gap-2">
                    <a href="index.php" class="btn btn-light">Voltar</a>
                </div>
            </div>
    </div>
</body>
</html>