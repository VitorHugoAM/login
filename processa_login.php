<?php

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$emailCorreto = "admin@teste.com";
$senhaCorreta = "123456";

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Resultado do Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<?php

if ($email == "" || $senha == "") {

    echo '
    <div class="alert alert-danger">
        <h3>Erro no Login</h3>
        <p>Preencha o e-mail e a senha.</p>
    </div>';

} elseif ($email == $emailCorreto && $senha == $senhaCorreta) {

    echo '
    <div class="alert alert-success">
        <h3>Login realizado com sucesso!</h3>
        <p>Bem-vindo ao sistema.</p>
    </div>';

} else {

    echo '
    <div class="alert alert-danger">
        <h3>Acesso negado</h3>
        <p>E-mail ou senha incorretos.</p>
    </div>';

}

?>

<a href="login.html" class="btn btn-primary">
Voltar
</a>

</div>

</body>
</html>