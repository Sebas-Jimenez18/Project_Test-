<html>
<head>
    <title>Project_ExamG_2</title>
    <style>
        
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }
        .overlay.show {
            display: flex;
        }
        .modal {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .modal h2 {
            margin: 0 0 10px;
        }
        .modal a {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            background-color: #3085d6;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
       
        .nav-links {
            display: flex;
            justify-content: center; 
            margin-top: 20px;
        }
        .nav-links a {
            padding: 10px 20px;
            background-color: #f4f4f4;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 10px; 
        }
       
        .center-content {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="center-content">
        <h1>Exam G Pseudocodes</h1>
        <h1>Question #2</h1>
        <h2>Instructions</h2>
        <p>Analyze and answer the following problem written in pseudocode</p>
        <br><br>
        <p>Considere el siguiente algoritmo escrito en pseudocódigo:</p>
        <img src="img/Exam_G/G_Q2.png" width="450" height="300" alt="PHP Image"><br>
        <br>
        <br>
        <p>Según el pseudocódigo anterior, ¿cuál es el valor de salida correcto según el algoritmo?</p>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"> 
            <input type="radio" name="op2" value="13,16">13,16<br>
            <input type="radio" name="op2" value="12,13">12,13<br>
            <input type="radio" name="op2" value="13,24">13,24<br>
            <input type="radio" name="op2" value="24,13">24,13<br>
            <br>
            <input type="submit" value="Check Answer">
        </form>

        <?php
            function datos1($valor1, $valor2) {
                $total1 = 1;
                $total2 = 0;
                $total = $valor2;

                while ($total >= 0) {
                    $total1 += $valor2;
                    $total2 += $valor1 * $total;
                    $total -= 2;
                }

                return [intval($total2 / 2), $total1]; 
            }

            $valor1 = 3;  
            $valor2 = 5;  

            $resultado_correcto = datos1($valor1, $valor2);
            $respuesta_correcta = implode(',', $resultado_correcto);

            $show_modal = false;
            $mensaje = "";

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (isset($_POST["op2"])) {
                    $respuesta_usuario = $_POST["op2"];
                    $mensaje = ($respuesta_usuario == $respuesta_correcta) ? "¡Respuesta correcta! El valor de salida es $respuesta_correcta." : "Respuesta incorrecta. Inténtalo de nuevo.";
                    $show_modal = true;
                }
            }
        ?>

        <?php if ($show_modal): ?>
            <div class="overlay show">
                <div class="modal">
                    <h2><?php echo $mensaje; ?></h2>
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Cerrar</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="nav-links">
            <a href="http://localhost/Project_SebasJ/quest_G1.php">Return to last question</a>
            <a href="Intro.html">Go back to Start Page</a>
        </div>
    </div>
</body>
</html>
