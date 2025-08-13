<html>
<head>
    <title>Project_ExamE_1</title>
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
            border-radius: 5
        }
    </style>
</head>
<body>
    <center><h1>Exam E Pseudocodes</h1></center>
    <center><h1>Question #1</h1></center>
    <center><h2>Instructions</h2>
    <p>Analyze and answer the following problem written in pseudocode</center>
    <br><br>
    <center><p>Considere el siguiente pseudocódigo. El parámetro de entrada del procedimiento denominado Proceso_1 es por referencia:</p></center>
    <center><img src="img/Exam_E/QE_1.png" width="450" height="300" alt="PHP Image">
    <p>Al verificar y ejecutar el pseudocódigo anterior, ¿Cuál es el valor de salida correcto?</p>
    
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"> 
        <input type="radio" name="op1" value="4"> 4<br>
        <input type="radio" name="op1" value="9"> 9<br>
        <input type="radio" name="op1" value="16">  16<br>
        <input type="radio" name="op1" value="21">21<br>
        <br>
        <input type="submit" value="Check Answer">
    </form>
    
    <?php
        $show_modal = false;
        $mensaje = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["op1"])) {
                $respuesta_usuario = $_POST["op1"];
                $respuesta_correcta = resolverPseudocodigo();
                $mensaje = ($respuesta_usuario == $respuesta_correcta) ? "¡Well done! The output value is: $respuesta_correcta." : "Wrong answer.Please try again.";
                $show_modal = true;
            }
        }

        function resolverPseudocodigo() {
            $valor = 1;
            $veces = 1;
            $suma = 0;

            while ($veces <= 4) {
                $suma += $valor;
                $valor = proceso1($valor);
                $veces++;
            }

            return $suma;
        }

        function proceso1($val) {
            $val += 2;
            return $val;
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
        <a href="Intro.html">Back to Start Page</a>
        <a href="http://localhost/Project_SebasJ/question2.php">Next Question</a>
    </div>

</body>
</html>
