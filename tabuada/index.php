<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
    <link href="https://fonts.cdnfonts.com/css/boebloe" rel="stylesheet">
                
</head>
<body>
    <?php
        $numero = 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $numero = intval($_POST['numero']);
        }

        $imagens = [
            "./assets/leao.jpg",
            "./assets/cachorro.jpg",
            "./assets/elefante.jpg",
            "./assets/gato.jpg",
            "./assets/girafa.jpg",
            "./assets/macaco.jpg",
            "./assets/raposa.jpg",
            "./assets/vaca.jpg"
        ];

        $imagemAtual = $imagens[0];

        if ($numero > 0) {
            $index = ($numero - 1) % count($imagens);
            $imagemAtual = $imagens[$index];
        }
    ?>
    <?php
        $numero= 0;
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $numero = intval($_POST['numero']);
        }

    ?>

    <form method="POST">
        <input type="number" name="numero" placeholder="Digite um número" required>
        <button type="submit">Gerar Tabuada</button>
    </form>
    <img src="<?= $imagemAtual ?>" alt="Imagem" class="imagem">

    <div class="container">
        <div class="Resultado">
            
            <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $numero = intval($_POST['numero']); 
                    echo('<h1>TABUADA</h1>');
                    
                    for ($i = 0; $i <= 10; $i++) {
                        $resultado = $numero * $i;
                        echo "
                        <p>$numero x $i = <strong>$resultado</strong></p>";
                    }
                }
            ?>
        </div>
    </div>





    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 50px;
        }

        form {
            margin-bottom: 20px;
            text-align: center;
            font-size: 15px;
        }

        input {
            padding: 10px;
            font-size: 14px;
            border-radius: 20px;
            appearance: textfield;
            border: 1px solid #fb8500;
            display: flex;
            flex-direction: column;
            margin-bottom: 50px;
            transition: all 0.3s ease;
            outline: none;
        }
        
        input:focus {
        border-color: #e85d04;
        box-shadow: 0 0 8px rgba(232, 93, 4, 1);
    }
        input::-webkit-inner-spin-button, 
        input::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
        }

        button {
            width: 8vw;
            height: 3vh;
            font-size: 12px;
            cursor: pointer;
            border-radius: 20px;
            background-color: #fb8500;
            border: #ff7f51;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 20px rgba(232, 93, 4, 1);
        }

        button:hover{
            box-shadow: 0 0 8px rgba(232, 93, 4, 1);
            transform: translateY(-3px);     
        }
        button:active {
        transform: translateY(-1px);
        }
        .container {
            text-align: center;
            border: 5px solid #e85d04 ;
            width: 15vw;
            height: 40vh;
            margin: 0 auto;
            border-radius: 20px;
            background-color: #fb8500;
            color: white;
        }
        .Resultado{
            margin-top: 19px;
            text-align: center;
            color: white;
                                                
        }
        .Resultado h1{
            font-family: 'Boebloe', sans-serif;
            font-size: 30px;
        }

        

        p {
            font-size: 18px;
            margin: 5px 0;
        }

        .imagem{
            width: 10vw;
            height: 24vh;
        }
    </style>
    
</body>
</html>