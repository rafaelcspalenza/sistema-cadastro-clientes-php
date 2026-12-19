
<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Recebimento dos dados

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$escolaridade = $_POST['escolaridade'] ?? '';

$erros = [];

$niveis = [
    'F' => 'Ensino fundamental',
    'M' => 'Ensino médio',
    'S' => 'Superior completo'
];

// Validação da escolaridade

if (!array_key_exists($escolaridade, $niveis)) {
    $erros[] = "A escolaridade é obrigatória.";
}

// Validação do email

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "O email precisa ser válido.";
} elseif (strlen($email) > 60) {
    $erros[] = "O email deve possuir até 60 caracteres.";
}

// Validação do nome

if (strlen($nome) < 10) {
    $erros[] = "O nome deve possuir no mínimo 10 caracteres.";
} elseif (strlen($nome) > 50) {
    $erros[] = "O nome deve possuir até 50 caracteres.";
}

// Verificação de numero na senha

$temNumero = false;

for ($i = 0; $i <= 9; $i++) {

    if (str_contains($senha, (string) $i)) {
        $temNumero = true;
        break;
    }

}

// Validação da senha

if (strlen($senha) <= 4 || !$temNumero) {
    $erros[] = "A senha deve conter acima de 4 caracteres e pelo menos 1 numérico.";
}

// Inserção no banco de dados

if (empty($erros)) {

    try {

        require 'conexao.php';

        // Proteção da senha
        $sal = random_bytes(16);

        $hash = hash_pbkdf2(
            'sha256',
            $senha,
            $sal,
            600000,
            20,
            true
        );

        $senhaProtegida = base64_encode($sal . $hash);

        $sql = "INSERT INTO cliente
                (nome, email, senha, escolaridade)
                VALUES
                (:nome, :email, :senha, :escolaridade)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $senhaProtegida,
            ':escolaridade' => $escolaridade
        ]);

    } catch (PDOException $e) {

        $erros[] = "Não foi possível realizar o cadastro no banco de dados.";

    }

}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dados do Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f3f8fa;">

    <div class="container mt-4">

        <?php if (!empty($erros)): ?>

            <ul>

                <?php foreach ($erros as $erro): ?>

                    <li class="mb-4 fs-5">
                        <?= htmlspecialchars($erro) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php else: ?>

            <div class="row justify-content-end">

                <div class="col-md-6">

                    <div class="card">

                        <div class="card-body">

                            <h5>Parabéns, seus dados estão corretos!</h5>

                            <p>Dados preenchidos no Formulário</p>

                            <p>
                                Nome: <?= htmlspecialchars($nome) ?>
                            </p>

                            <p>
                                Email: <?= htmlspecialchars($email) ?>
                            </p>

                            <p>
                                Escolaridade: <?= $niveis[$escolaridade] ?>
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        <?php endif; ?>

        <a href="index.php" class="btn btn-primary mt-4">
            Voltar
        </a>

    </div>

</body>
</html>