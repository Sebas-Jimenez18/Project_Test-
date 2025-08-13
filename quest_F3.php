<html>
	<head>
	<title>Project_ExamF_3</title>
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
		<center><h1>Exam F Pseudocodes</h1></center>
		<center><h1>Question #3</h1></center>
		<center><h2>Instructions</h2>
		<p>Analyze and answer the following problem written in pseudocode</p></center>
        <br>
        <br>
		<center><p>Considere el siguiente algoritmo escrito en pseudocódigo:</p></center>
		<center><img src="img/Exam_F/QE3.png" width="450" height="300" alt="PHP Image">
        <p>Según el pseudocódigo anterior, ¿cuál es el valor de salida correcto según el algoritmo?</p>
		
		<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"> 
			<input type="radio" name="op3" value="3">3<br>
			<input type="radio" name="op3" value="6">6<br>
			<input type="radio" name="op3" value="36">36<br>
			<input type="radio" name="op3" value="108">108<br>
            <br>
			<input type="submit" value="Check Answer">
		</form>
		
		<?php
			$show_modal = false;
			$mensaje = "";

            
            function calcularResultado() {
                $num = 3;
                $dato = 0;
                for ($i = 1; $i <= 3; $i++) {
                    $dato = $num * $i;
                    $num = $dato * $i;
                }
                return $dato;
            }

            $respuesta_correcta = calcularResultado();

			if ($_SERVER["REQUEST_METHOD"] == "POST") {
				if (isset($_POST["op3"])) {
					$respuesta_usuario = $_POST["op3"];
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
			<a href="http://localhost/Project_SebasJ/quest_F2.php">Return to last question</a>
			<a href="http://localhost/Project_SebasJ/quest_F4.php">Next Question</a>
		</div>
	</body>
</html>
