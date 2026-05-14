<!DOCTYPE html>
<html>
<head>
    <title>Dado Póker</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="contenedor">
    <h2>Dado Póker – Prueba tu suerte</h2>

    <form method="post">
        <button class="btn-lanzar" name="cubilete">Tirar cubilete</button>
        <button class="btn-reiniciar" name="reiniciar">Reiniciar</button>
    </form>

    <?php
    
    class DadoPoker {
        private static $tiradasTotales = 0; 
        private $caras = ["As", "K", "Q", "J", "7", "8"]; 
        private $ultimaFigura; 

        
        public function tira() {
            $indice = rand(0, count($this->caras) - 1);
            $this->ultimaFigura = $this->caras[$indice];
            self::$tiradasTotales++;
        }

        
        public function nombreFigura() {
            return $this->ultimaFigura;
        }

        
        public static function getTiradasTotales() {
            return self::$tiradasTotales;
        }
    }

    
    if (isset($_POST['cubilete'])) {
        $dados = [];
        for ($i = 0; $i < 5; $i++) {
            $dados[$i] = new DadoPoker();
            $dados[$i]->tira();
        }

        echo "<h3>Resultados del cubilete:</h3>";
        echo "<div class='dados'>";
        foreach ($dados as $i => $dado) {
            echo "<div class='dado'>" . $dado->nombreFigura() . "</div>";
        }
        echo "</div>";

        echo "<p>Tiradas totales: " . DadoPoker::getTiradasTotales() . "</p>";
    }

    if (isset($_POST['reiniciar'])) {
        echo "<p>Juego reiniciado. Presiona 'Tirar cubilete' para empezar.</p>";
    }
    ?>
</div>
</body>
</html>