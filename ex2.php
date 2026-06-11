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

        <h3 class="text-justify mt-5">Insira seu salário bruto mensal abaixo.</h3>
        
        <form action="ex2_r.php" method="post">

            <div class="row mt-5">
                <label class="col-sm-3 col-form-label">Salário bruto mensal:</label>

                <div class="col-sm-9">
                    <input type="text" class="form-control" name="sal" />
                </div>    
            </div>

            <div class="row mt-1">
                <div class="col-md-4 d-grid gap-2">
                    <a href="index.php" class="btn btn-light">Voltar</a>
                </div>

                <div class="col-md-4 d-grid gap-2">
                    <input type="reset" class="btn btn-secondary" value="Limpar" />
                </div>

                <div class="col-md-4 d-grid gap-2">
                    <input type="submit" class="btn btn-primary" value="Processar" />
                </div>
            </div>
        </form>
    </div>
</body>
</html>