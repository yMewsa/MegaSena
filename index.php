<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteio | MegaSena</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .caixa {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); 
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        h1 {
            color: #209869; 
            margin-top: 0;
        }

        p {
            color: #555;
            margin-bottom: 25px;
        }

        button {
            background-color: #209869;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #167a52; 
        }

        .resultado {
            margin-top: 25px;
            padding: 15px;
            background-color: #e8f5e9; 
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            color: #2e7d32;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="caixa">
        <h1>Sorteio MegaSena</h1>
        <p>Pressione o botão e sorteie 6 números!</p>
        
        <form method="POST" action="">
            <button type="submit" name="btn_sortear">Sortear!</button>
        </form>

        <?php
        // Checa se o botão de sortear foi clicado
        if (isset($_POST['btn_sortear'])) {
            
            echo '<div class="resultado">';
            // A tag <pre> respeita as quebras de linha (\n) do processamento
            echo '<pre>'; 
            
            include 'processamento.php'; 
            
            echo '</pre>';
            echo '</div>';
        }
        ?>
    </div>

</body>
</html>