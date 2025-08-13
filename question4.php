<html>
<head>
    <title>Project_ExamE_4</title>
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
        }
        .nav-links a {
            padding: 10px 20px;
            background-color: #f4f4f4;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
			margin: 0 10px; 
        }
    </style>
</head>
<body>
    <center><h1>Exam E Pseudocodes</h1></center>
    <center><h1>Question #4</h1></center>
    <center><h2>Instructions</h2>
    <p>Analyze and answer the following problem written in pseudocode</p></center>
    <br><br>
    <center><p>Considere el siguiente fragmento de programa escrito en pseudocódigo:</p></center>
    <center><img src="img/Exam_E/QE_4.png" width="450" height="300" alt="PHP Image">
    <p>Al verificar y ejecutar el pseudocódigo anterior, ¿Cuál es el valor de salida correcto?</p>
    
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"> 
        <input type="radio" name="op4" value="2,4,6,8">2,4,6<br>
        <input type="radio" name="op4" value="1,3,5">1,3,5<br>
        <input type="radio" name="op4" value="3,5,7">3,5,7<br>
        <input type="radio" name="op4" value="8,6,4">8,6,4<br>
        <br>
        <input type="submit" value="Check Answer">
    </form>
    
    <?php
        $show_modal = false;
        $mensaje = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["op4"])) {
                $respuesta_usuario = $_POST["op4"];
                $respuesta_correcta = resolverPseudocodigo();
                
                
                echo "<p>Respuesta del usuario: " . htmlspecialchars($respuesta_usuario) . "</p>";
                echo "<p>Respuesta correcta: " . htmlspecialchars($respuesta_correcta) . "</p>";

                $mensaje = ($respuesta_usuario == $respuesta_correcta) ? "¡Well done! The output value is: $respuesta_correcta." : "Wrong answer.Please try again.";
                $show_modal = true;
            }
        }

        
        function resolverPseudocodigo() {
            $resultados = [];
            for ($valor = 2; $valor <= 8; $valor++) {
                if (Funcion_4($valor)) {
                    $resultados[] = $valor;
                }
            }
            return implode(',', $resultados);
        }

       
        function Funcion_4($val) {
            return ($val % 2 == 0);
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
        <a href="http://localhost/Project_SebasJ/question3.php">Return to last question</a>
        <a href="http://localhost/Project_SebasJ/question5.php">Next Question</a>
    </div>
</body>
</html>
