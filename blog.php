<h2>Cadastro de usuário</h2>

<form method="post">
    Nome:
    <input type="text" name="nome" required>
    <input type="submit" name="cadastrar" value="Cadastrar">
</form>

<?php
if (isset($_POST["cadastrar"])) {
    $nome = strtolower(trim($_POST["nome"]));

    if (preg_match("/^[a-z0-9_]+$/", $nome)) {
        $usuarios = file_exists("usuarios.txt")
            ? file("usuarios.txt", FILE_IGNORE_NEW_LINES) : [];

        if (!in_array($nome, $usuarios)) {
            file_put_contents("usuarios.txt", "$nome\n", FILE_APPEND);
            echo "Usuário cadastrado!";
        } else {
            echo "Usuário já cadastrado!";
        }
    } else {
        echo "Nome inválido!";
    }
}

$usuarios = file_exists("usuarios.txt")
    ? file("usuarios.txt", FILE_IGNORE_NEW_LINES) : [];
?>

<h2>Nova publicação</h2>

<form method="post" enctype="multipart/form-data">
    Usuário:
    <select name="usuario" required>
        <?php
        foreach ($usuarios as $usuario) {
            echo "<option>$usuario</option>";
        }
        ?>
    </select><br>

    Texto:<br>
    <textarea name="texto" required></textarea><br>

    Imagem:
    <input type="file" name="foto" accept="image/*"><br>

    <input type="submit" name="publicar" value="Publicar">
</form>

<?php
if (isset($_POST["publicar"])) {
    $usuario = $_POST["usuario"];
    $texto = $_POST["texto"];
    $foto = "";

    if (in_array($usuario, $usuarios)) {
        if ($_FILES["foto"]["error"] == 0) {
            $tipo = mime_content_type($_FILES["foto"]["tmp_name"]);
            $extensoes = ["image/jpeg" => ".jpg", "image/png" => ".png"];

            if (isset($extensoes[$tipo])) {
                $foto = "imagens/" . uniqid() . $extensoes[$tipo];
                move_uploaded_file($_FILES["foto"]["tmp_name"], $foto);
            }
        }

        $dados = json_encode([$texto, $foto]);

        $arquivo = fopen("posts/$usuario.txt", "a");
        fwrite($arquivo, $dados . "\n");
        fclose($arquivo);

        echo "Publicação salva!";
    }
}
?>

<h2>Publicações</h2>

<?php
foreach ($usuarios as $usuario) {
    if (file_exists("posts/$usuario.txt")) {
        $publicacoes = file("posts/$usuario.txt");

        foreach ($publicacoes as $publicacao) {
            $dados = json_decode($publicacao, true);

            echo "<h3>$usuario</h3>";
            echo htmlspecialchars($dados[0]) . "<br>";

            if ($dados[1] != "") {
                echo "<img src='$dados[1]' width='200'>";
            }

            echo "<hr>";
        }
    }
}
?>