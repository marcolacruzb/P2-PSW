<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Exercício 03</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/bootstrap.min.css'>
    <script src='js/bootstrap.min.js'></script>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Exercício 03</h1>
        <h3 class="text-justify mt-5">Números primos no intervalo dos números inseridos.</h3>

        <?php
        $n1 = (int) $_POST['n1'];
        $n2 = (int) $_POST['n2'];

        $encontrou = false;

        for ($i = $n1; $i <= $n2; $i++) {
            if ($i < 2) continue;

            $primo = true;
            for ($j = 2; $j <= sqrt($i); $j++) {
                if ($i % $j == 0) {
                    $primo = false;
                    break;
                }
            }

            if ($primo) {
                echo "O número $i é primo<br/>";
                $encontrou = true;
            }
        }

        if (!$encontrou) {
            echo "Nenhum número primo encontrado no intervalo [$n1, $n2].";
        }
        ?>

        <div class="row mt-3">
            <div class="col-md-4 d-grid gap-2">
                <a href="index.php" class="btn btn-light">Voltar</a>
            </div>
        </div>
    </div>
</body>
</html>
