<html>
<head>
    <title>Project_ExamE_6</title>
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
    </style>
</head>
<body>
    <center><h1>Exam E Pseudocodes</h1></center>
    <center><h1>Question #6</h1></center>
    <center><h2>Instructions</h2>
    <p>Analyze and answer the following problem written in pseudocode</p></center>
    <br><br>
    <center><p>Considere el siguiente fragmento de programa escrito en pseudocódigo:</p></center>
    <center><img src="img/Exam_E/QE_6.png" width="450" height="300" alt="PHP Image">
    <p>Al verificar y ejecutar el pseudocódigo anterior, ¿Cuál es el valor de salida correcto?</p>
    
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"> 
        <input type="radio" name="op6" value="3">3<br>
        <input type="radio" name="op6" value="15">15<br>
        <input type="radio" name="op6" value="18">18<br>
        <input type="radio" name="op6" value="45">45<br>
        <br>
        <input type="submit" value="Check Answer">
    </form>
    
    <?php
        $show_modal = false;
        $mensaje = "";

        function resolverPseudocodigo() {
            $suma = 0;
            $num = 3;
            while ($num <= 15) {
                $suma += $num;
                $num += 3;
            }
            return $suma;
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["op6"])) {
                $respuesta_usuario = $_POST["op6"];
                $respuesta_correcta = resolverPseudocodigo();
                $mensaje = ($respuesta_usuario == $respuesta_correcta) ? "¡Well done! The output value is: $respuesta_correcta." : "Wrong answer.Please try again.";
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
        <a href="http://localhost/Project_SebasJ/question5.php">Return to last question</a>
        <a href="http://localhost/Project_SebasJ/quest_F1.php">Go to Exam F</a>
    </div>
</body>
</html>
