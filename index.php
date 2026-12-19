
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f3f8fa;">

    <div class="container mt-4">

        <h2>Cadastro de Cliente</h2>

        <form action="dadoscliente.php" method="POST" class="border p-4">

            <div class="mb-3 col-md-4">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" id="nome" name="nome"
                    class="form-control" placeholder="Digite o nome">
            </div>

            <div class="mb-3 col-md-6">
                <label for="email" class="form-label">Email:</label>
                <input type="text" id="email" name="email"
                    class="form-control" placeholder="Digite o email">
            </div>

            <div class="mb-3 col-md-3">
                <label for="senha" class="form-label">Senha:</label>
                <input type="password" id="senha" name="senha"
                    class="form-control" placeholder="Digite a senha">
            </div>

            <div class="mb-3">

                <label class="form-label">Nível de escolaridade:</label>

                <div class="form-check">
                    <input type="radio" name="escolaridade"
                        id="fundamental" value="F" class="form-check-input">
                    <label for="fundamental" class="form-check-label">
                        Ensino fundamental
                    </label>
                </div>

                <div class="form-check">
                    <input type="radio" name="escolaridade"
                        id="medio" value="M" class="form-check-input">
                    <label for="medio" class="form-check-label">
                        Ensino médio
                    </label>
                </div>

                <div class="form-check">
                    <input type="radio" name="escolaridade"
                        id="superior" value="S" class="form-check-input">
                    <label for="superior" class="form-check-label">
                        Superior completo
                    </label>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Cadastrar
            </button>

        </form>

    </div>

</body>
</html>