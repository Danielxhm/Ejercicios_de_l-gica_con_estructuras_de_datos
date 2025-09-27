<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios de Lógica en PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .ejercicio {
            background-color: #ecf0f1;
            border-left: 5px solid #3498db;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 5px;
        }
        h2 {
            color: #2980b9;
            margin-top: 0;
        }
        p {
            margin-bottom: 10px;
        }
        strong {
            color: #555;
        }
        code, pre {
            background: #2c3e50;
            color: #f8f8f2;
            padding: 10px;
            border-radius: 5px;
            font-family: "Courier New", Courier, monospace;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #bdc3c7;
            text-align: center;
        }
        th {
            background-color: #34495e;
            color: #fff;
        }
        td {
            background-color: #fff;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Módulo 4 - Actividad 3: Ejercicios de Lógica con PHP</h1>

        <div class="ejercicio">
            <h2>1. Problema de Lista Invertida</h2>
            <?php
                $numeros_1 = [1, 2, 3, 4, 5, 6, 7];
                $numerosInvertidos = array_reverse($numeros_1);
                
                echo "<p><strong>Array Original:</strong></p>";
                echo "<code>" . implode(", ", $numeros_1) . "</code>";
                
                echo "<p style='margin-top: 15px;'><strong>Array Invertido:</strong></p>";
                echo "<code>" . implode(", ", $numerosInvertidos) . "</code>";
            ?>
        </div>

        <div class="ejercicio">
            <h2>2. Problema de Suma de Números Pares </h2>
            <?php
                $numeros_2 = [10, 5, 8, 20, 3, 12, 2];
                $sumaPares = 0;
                
                foreach ($numeros_2 as $numero) {
                    if ($numero % 2 == 0) {
                        $sumaPares += $numero;
                    }
                }

                echo "<p><strong>Array de números:</strong></p>";
                echo "<code>" . implode(", ", $numeros_2) . "</code>";
                
                echo "<p style='margin-top: 15px;'><strong>La suma de los números pares es:</strong></p>";
                echo "<code>" . $sumaPares . "</code>";
            ?>
        </div>

        <div class="ejercicio">
            <h2>3. Problema de Frecuencia de Caracteres </h2>
            <?php
                function contarFrecuenciaDeCaracteres($texto) {
                    $frecuencia = [];
                    // mb_str_split para compatibilidad con caracteres multi-byte (acentos, etc.)
                    $caracteres = mb_str_split($texto);
                    foreach ($caracteres as $caracter) {
                        if (trim($caracter) == '') continue; 
                        if (isset($frecuencia[$caracter])) {
                            $frecuencia[$caracter]++;
                        } else {
                            $frecuencia[$caracter] = 1;
                        }
                    }
                    return $frecuencia;
                }

                $cadena = "php es un lenguaje de programacion";
                $resultadoFrecuencia = contarFrecuenciaDeCaracteres($cadena);

                echo "<p><strong>Cadena de texto:</strong></p>";
                echo "<code>" . $cadena . "</code>";

                echo "<table>";
                echo "<tr><th>Carácter</th><th>Frecuencia</th></tr>";
                foreach ($resultadoFrecuencia as $caracter => $cantidad) {
                    echo "<tr><td>'$caracter'</td><td>$cantidad</td></tr>";
                }
                echo "</table>";
            ?>
        </div>

        <div class="ejercicio">
            <h2>4. Problema de Bucle Anidado (Pirámide)</h2>
            <?php
                function generarPiramide($altura) {
                    $piramideString = "";
                    for ($i = 1; $i <= $altura; $i++) {
                        
                        $piramideString .= str_repeat(" ", $altura - $i);
                        
                        $piramideString .= str_repeat("*", 2 * $i - 1);
                        
                        $piramideString .= "\n";
                    }
                    return $piramideString;
                }
                
                $alturaPiramide = 7;
                echo "<p><strong>Pirámide con una altura de $alturaPiramide filas:</strong></p>";
                echo "<pre>" . generarPiramide($alturaPiramide) . "</pre>";
            ?>
        </div>
    </div>

</body>
</html>