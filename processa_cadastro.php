<?php

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Resultado do Cadastro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<?php

if ($nome == "" || $email == "" || $senha == "") {

    echo '
    <div class="alert alert-danger">
        <h3>Erro no Cadastro</h3>
        <p>Preencha todos os campos obrigatórios.</p>
    </div>';

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo '
    <div class="alert alert-danger">
        <h3>E-mail inválido</h3>
        <p>Digite um e-mail válido.</p>
    </div>';

} elseif (strlen($senha) < 6) {

    echo '
    <div class="alert alert-danger">
        <h3>Senha inválida</h3>
        <p>A senha deve possuir pelo menos 6 caracteres.</p>
    </div>';

} else {

    echo '
    <div class="alert alert-success">
        <h3>Cadastro realizado com sucesso!</h3>
        <p>Os dados foram processados pelo PHP.</p>
    </div>';

    echo "<ul class='list-group'>";
    echo "<li class='list-group-item'><strong>Nome:</strong> $nome</li>";
    echo "<li class='list-group-item'><strong>E-mail:</strong> $email</li>";
    echo "</ul>";
}

?>

<br>

<a href="index.html" class="btn btn-success">
Novo Cadastro
</a>

</div>

</body>
</html>