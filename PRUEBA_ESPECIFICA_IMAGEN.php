<?php

/**
 * Prueba específica basada en los datos de la imagen
 * 
 * Producto: "Prueba 16%, 0002" - Cantidad: 2, Precio: 116.00
 * Subtotal: 232.00
 * ITBIS por Producto: 0.00 (INCORRECTO - debería ser 32.00)
 */

// Simular los datos exactos de la imagen
$datos_imagen = [
    'producto' => [
        'nombre' => 'Prueba 16%, 0002',
        'cantidad' => 2,
        'precio_unitario' => 116.00,
        'tasa_impuesto' => 16.0,
        'subtotal' => 232.00
    ]
];

// Función robusta de cálculo de impuestos (copiada del TransactionUtil)
function calculateRobustProductTax($unit_price, $unit_price_inc_tax, $tax_rate, $quantity = 1)
{
    $unit_tax = 0;
    
    if ($tax_rate > 0) {
        // Si el precio con impuesto es mayor que el precio base, calcular sobre el precio base
        if ($unit_price_inc_tax > $unit_price) {
            $unit_tax = ($tax_rate / 100) * $unit_price;
        } else {
            // Si son iguales o el precio base es mayor, extraer el impuesto del precio con impuesto
            $base_price = $unit_price_inc_tax / (1 + ($tax_rate / 100));
            $unit_tax = $unit_price_inc_tax - $base_price;
        }
        
        // Verificación adicional: si el impuesto es 0 pero debería tener valor
        if ($unit_tax <= 0 && $tax_rate > 0) {
            $unit_tax = ($tax_rate / 100) * $unit_price_inc_tax;
        }
    }
    
    $total_tax = $unit_tax * $quantity;
    
    return [
        'unit_tax' => $unit_tax,
        'total_tax' => $total_tax,
        'tax_rate' => $tax_rate,
        'base_price' => $unit_price,
        'price_with_tax' => $unit_price_inc_tax
    ];
}

echo "PRUEBA ESPECÍFICA - DATOS DE LA IMAGEN\n";
echo "=====================================\n\n";

$producto = $datos_imagen['producto'];

echo "DATOS DEL PRODUCTO:\n";
echo "-------------------\n";
echo "Nombre: " . $producto['nombre'] . "\n";
echo "Cantidad: " . $producto['cantidad'] . "\n";
echo "Precio unitario: RD$ " . number_format($producto['precio_unitario'], 2) . "\n";
echo "Tasa de impuesto: " . $producto['tasa_impuesto'] . "%\n";
echo "Subtotal: RD$ " . number_format($producto['subtotal'], 2) . "\n\n";

// Caso 1: Precio que ya incluye impuesto (como parece ser en la imagen)
echo "CASO 1 - Precio que ya incluye impuesto:\n";
echo "----------------------------------------\n";
$impuesto_caso1 = calculateRobustProductTax(
    $producto['precio_unitario'], // 116.00 (precio que ya incluye impuesto)
    $producto['precio_unitario'], // 116.00 (mismo precio)
    $producto['tasa_impuesto'],   // 16%
    $producto['cantidad']         // 2
);

echo "Precio unitario: RD$ " . number_format($impuesto_caso1['base_price'], 2) . "\n";
echo "Precio con impuesto: RD$ " . number_format($impuesto_caso1['price_with_tax'], 2) . "\n";
echo "Impuesto unitario: RD$ " . number_format($impuesto_caso1['unit_tax'], 2) . "\n";
echo "Impuesto total: RD$ " . number_format($impuesto_caso1['total_tax'], 2) . "\n";
echo "Precio base calculado: RD$ " . number_format($impuesto_caso1['base_price'] / (1 + ($impuesto_caso1['tax_rate'] / 100)), 2) . "\n\n";

// Caso 2: Precio base sin impuesto
echo "CASO 2 - Precio base sin impuesto:\n";
echo "----------------------------------\n";
$precio_base = $producto['precio_unitario'] / (1 + ($producto['tasa_impuesto'] / 100)); // 100.00
$impuesto_caso2 = calculateRobustProductTax(
    $precio_base,                 // 100.00 (precio base)
    $producto['precio_unitario'], // 116.00 (precio con impuesto)
    $producto['tasa_impuesto'],   // 16%
    $producto['cantidad']         // 2
);

echo "Precio base: RD$ " . number_format($impuesto_caso2['base_price'], 2) . "\n";
echo "Precio con impuesto: RD$ " . number_format($impuesto_caso2['price_with_tax'], 2) . "\n";
echo "Impuesto unitario: RD$ " . number_format($impuesto_caso2['unit_tax'], 2) . "\n";
echo "Impuesto total: RD$ " . number_format($impuesto_caso2['total_tax'], 2) . "\n\n";

// Caso 3: Cálculo manual
echo "CASO 3 - Cálculo manual:\n";
echo "-----------------------\n";
$precio_base_manual = 100.00;
$impuesto_unitario_manual = ($producto['tasa_impuesto'] / 100) * $precio_base_manual;
$impuesto_total_manual = $impuesto_unitario_manual * $producto['cantidad'];

echo "Precio base: RD$ " . number_format($precio_base_manual, 2) . "\n";
echo "Impuesto unitario (16%): RD$ " . number_format($impuesto_unitario_manual, 2) . "\n";
echo "Impuesto total (2 unidades): RD$ " . number_format($impuesto_total_manual, 2) . "\n";
echo "Precio con impuesto: RD$ " . number_format($precio_base_manual + $impuesto_unitario_manual, 2) . "\n\n";

// Resumen
echo "RESUMEN:\n";
echo "========\n";
echo "Subtotal de la imagen: RD$ " . number_format($producto['subtotal'], 2) . "\n";
echo "ITBIS esperado (16% sobre 100.00 x 2): RD$ " . number_format($impuesto_total_manual, 2) . "\n";
echo "ITBIS calculado (Caso 1): RD$ " . number_format($impuesto_caso1['total_tax'], 2) . "\n";
echo "ITBIS calculado (Caso 2): RD$ " . number_format($impuesto_caso2['total_tax'], 2) . "\n\n";

echo "PROBLEMA IDENTIFICADO:\n";
echo "=====================\n";
echo "El producto tiene un precio de RD$ 116.00 que ya incluye el impuesto.\n";
echo "Para calcular correctamente el impuesto, necesitamos:\n";
echo "1. Extraer el precio base: 116.00 / 1.16 = 100.00\n";
echo "2. Calcular el impuesto: 100.00 * 0.16 = 16.00 por unidad\n";
echo "3. Total impuesto: 16.00 * 2 = 32.00\n\n";

echo "SOLUCIÓN:\n";
echo "=========\n";
echo "El sistema debe detectar que el precio ya incluye impuesto y extraerlo correctamente.\n";
echo "El ITBIS por Producto debería mostrar: RD$ 32.00\n";

/**
 * Resultado esperado:
 * 
 * El problema está en que el precio 116.00 ya incluye el impuesto del 16%.
 * Para calcular correctamente:
 * - Precio base: 116.00 / 1.16 = 100.00
 * - Impuesto por unidad: 100.00 * 0.16 = 16.00
 * - Impuesto total: 16.00 * 2 = 32.00
 * 
 * El sistema debe mostrar ITBIS por Producto: RD$ 32.00
 */
?> 