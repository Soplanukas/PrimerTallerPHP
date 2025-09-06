<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados y ventas app</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="card mb-4">
            <div class="card header bg-primary text-white">
                <h4>1. Gestion de empleados</h4>
            </div>
            <div class="card-body">
                <?php
                //Arreglo para los empleados
                $empleados = [
                    ["nombre" => "Ana", "salario" => 25000, "departamento" => "TI"],
                    ["nombre" => "Luis", "salario" => 30000, "departamento" => "TI"],
                    ["nombre" => "Carla", "salario" => 20000, "departamento" => "RRHH"],
                    ["nombre" => "Pedro", "salario" => 22000, "departamento" => "RRHH"],
                    ["nombre" => "Marta", "salario" => 40000, "departamento" => "Finanzas"],
                    ["nombre" => "Jorge", "salario" => 38000, "departamento" => "Finanzas"],
                ];

                //Promedio del billullo por departamento
                $departamento_salario = [];
                foreach ($empleados as $empleadito) {
                    $departamento_salario[$empleadito["departamento"]][] = $empleadito["salario"];
                }

                $promedio = [];
                foreach ($departamento_salario as $departamento => $salarios) {
                    $promedio[$departamento] = array_sum($salarios) / count($salarios);
                }

                echo "<h5>Promedio de salario por departamento:</h5>";
                echo "<ul>";
                foreach ($promedio as $departamento => $prom) {
                    echo "<li><strong>$departamento:</strong> $" . number_format($prom, 2) . "</li>";
                }
                echo "</ul>";

                //Departamento con el billullo mas alto
                $departamento_alto = array_keys($promedio, max($promedio))[0];
                echo "<h5>Departamento con el salario promedio más alto:</h5>";
                echo "<p><strong>$departamento_alto</strong> con un promedio de $" . number_format($promedio[$departamento_alto], 2) . "</p>";

                //Empleados que mas ganan por departamento
                echo "<h5>Empleado que más gana por departamento:</h5>";
                echo "<ul>";
                foreach ($empleados as $empleadito) {
                    if ($empleadito["salario"] > $promedio[$empleadito["departamento"]]) {
                        echo "<p><strong>{$empleadito['nombre']}</strong> del departamento de <strong>{$empleadito['departamento']}</strong> con un salario de $" . number_format($empleadito['salario'], 2) . "</p>";
                    }
                }
                echo "</ul>";
                ?>
            </div>
        </div>

        <!-- Ahora vamos con las ventas siuuuu -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4>2. Gestion de Ventas</h4>
            </div>
            <div class="card-body">
                <?php
                //Arreglito para las ventas
                $ventas = [
                    ["id" => 1, "cliente" => "Carlos", "producto" => "Laptop", "cantidad" => 1, "precio" => 1500, "fecha" => "2023-01-10"],
                    ["id" => 2, "cliente" => "Ana", "producto" => "Mouse", "cantidad" => 3, "precio" => 20, "fecha" => "2023-01-11"],
                    ["id" => 3, "cliente" => "Carlos", "producto" => "Monitor", "cantidad" => 2, "precio" => 200, "fecha" => "2023-01-12"],
                    ["id" => 4, "cliente" => "Luis", "producto" => "Laptop", "cantidad" => 1, "precio" => 1500, "fecha" => "2023-01-13"],
                    ["id" => 5, "cliente" => "Ana", "producto" => "Teclado", "cantidad" => 2, "precio" => 50, "fecha" => "2023-01-14"]
                ];

                //El total de todas las venticas
                $total_venticas = count($ventas);
                echo "<h5>Total de ventas realizadas:</h5>";
                echo "<p><strong>$total_venticas ventas realizadas.</strong></p>";

                //Cliente que mas se dejó la billetera
                $clientes_conMuchaMoney = [];
                foreach ($ventas as $ventita) {
                    $total = $ventita["cantidad"] * $ventita["precio"];
                    if (isset($clientes_conMuchaMoney[$ventita["cliente"]])) {
                        $clientes_conMuchaMoney[$ventita["cliente"]] += 0;
                    } else {
                        $clientes_conMuchaMoney[$ventita["cliente"]] = $total;
                    }
                }
                $cliente_top = array_keys($clientes_conMuchaMoney, max($clientes_conMuchaMoney))[0];
                echo "<h5>Cliente que más gastó:</h5>";
                echo "<p><strong>$cliente_top</strong> con un total de $" . number_format($clientes_conMuchaMoney[$cliente_top], 2) . "</p>";

                //Producto mas vendido

                $productos_vendidos = [];
                foreach ($ventas as $venta) {
                    if (!isset($productos_vendidos[$venta["producto"]])) {
                        $productos_vendidos[$venta["producto"]] = 0;
                    } else {
                        $productos_vendidos[$venta["producto"]] += $venta["cantidad"];
                    }
                }
                $producto_top = array_keys($productos_vendidos, max($productos_vendidos))[0];
                echo "<h5>Producto más vendido:</h5>";
                echo "<p><strong>$producto_top</strong> con un total de " . number_format(max($productos_vendidos), 2) . "</p>";
                ?>
            </div>
        </div>


</body>

</html>