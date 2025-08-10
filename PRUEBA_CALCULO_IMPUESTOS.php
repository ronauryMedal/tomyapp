<?php

/**
 * Script de prueba para verificar el cálculo de impuestos por producto
 * Simula exactamente el escenario del usuario con productos de $100 y tasas de 16% y 18%
 */

// Simular la función calculateRobustProductTax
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

echo "=== PRUEBA DE CÁLCULO DE IMPUESTOS POR PRODUCTO ===\n\n";

// Escenario 1: Producto con 16% de impuesto, precio $100
echo "ESCENARIO 1: Producto con 16% de impuesto\n";
echo "Precio unitario: $100.00\n";
echo "Tasa de impuesto: 16%\n";
echo "Cantidad: 1\n\n";

$resultado1 = calculateRobustProductTax(100.00, 116.00, 16, 1);
echo "Resultado:\n";
echo "- Impuesto unitario: $" . number_format($resultado1['unit_tax'], 2) . "\n";
echo "- Impuesto total: $" . number_format($resultado1['total_tax'], 2) . "\n";
echo "- Precio base: $" . number_format($resultado1['base_price'], 2) . "\n";
echo "- Precio con impuesto: $" . number_format($resultado1['price_with_tax'], 2) . "\n\n";

// Escenario 2: Producto con 18% de impuesto, precio $100
echo "ESCENARIO 2: Producto con 18% de impuesto\n";
echo "Precio unitario: $100.00\n";
echo "Tasa de impuesto: 18%\n";
echo "Cantidad: 1\n\n";

$resultado2 = calculateRobustProductTax(100.00, 118.00, 18, 1);
echo "Resultado:\n";
echo "- Impuesto unitario: $" . number_format($resultado2['unit_tax'], 2) . "\n";
echo "- Impuesto total: $" . number_format($resultado2['total_tax'], 2) . "\n";
echo "- Precio base: $" . number_format($resultado2['base_price'], 2) . "\n";
echo "- Precio con impuesto: $" . number_format($resultado2['price_with_tax'], 2) . "\n\n";

// Escenario 3: Simular el caso donde unit_price y unit_price_inc_tax son iguales
echo "ESCENARIO 3: Precios iguales (caso problemático)\n";
echo "Precio unitario: $116.00\n";
echo "Precio con impuesto: $116.00\n";
echo "Tasa de impuesto: 16%\n";
echo "Cantidad: 1\n\n";

$resultado3 = calculateRobustProductTax(116.00, 116.00, 16, 1);
echo "Resultado:\n";
echo "- Impuesto unitario: $" . number_format($resultado3['unit_tax'], 2) . "\n";
echo "- Impuesto total: $" . number_format($resultado3['total_tax'], 2) . "\n";
echo "- Precio base: $" . number_format($resultado3['base_price'], 2) . "\n";
echo "- Precio con impuesto: $" . number_format($resultado3['price_with_tax'], 2) . "\n\n";

// Escenario 4: Simular el caso donde unit_price es mayor que unit_price_inc_tax
echo "ESCENARIO 4: Precio base mayor que precio con impuesto\n";
echo "Precio unitario: $120.00\n";
echo "Precio con impuesto: $116.00\n";
echo "Tasa de impuesto: 16%\n";
echo "Cantidad: 1\n\n";

$resultado4 = calculateRobustProductTax(120.00, 116.00, 16, 1);
echo "Resultado:\n";
echo "- Impuesto unitario: $" . number_format($resultado4['unit_tax'], 2) . "\n";
echo "- Impuesto total: $" . number_format($resultado4['total_tax'], 2) . "\n";
echo "- Precio base: $" . number_format($resultado4['base_price'], 2) . "\n";
echo "- Precio con impuesto: $" . number_format($resultado4['price_with_tax'], 2) . "\n\n";

// Calcular total de impuestos
$total_impuestos = $resultado1['total_tax'] + $resultado2['total_tax'];
echo "=== TOTAL DE IMPUESTOS ===\n";
echo "Producto 1 (16%): $" . number_format($resultado1['total_tax'], 2) . "\n";
echo "Producto 2 (18%): $" . number_format($resultado2['total_tax'], 2) . "\n";
echo "TOTAL: $" . number_format($total_impuestos, 2) . "\n\n";

// Verificación manual
echo "=== VERIFICACIÓN MANUAL ===\n";
echo "Para producto con 16%:\n";
echo "- Precio base esperado: $100.00\n";
echo "- Impuesto esperado: $100.00 * 0.16 = $16.00\n";
echo "- Precio con impuesto: $100.00 + $16.00 = $116.00\n\n";

echo "Para producto con 18%:\n";
echo "- Precio base esperado: $100.00\n";
echo "- Impuesto esperado: $100.00 * 0.18 = $18.00\n";
echo "- Precio con impuesto: $100.00 + $18.00 = $118.00\n\n";

echo "Total esperado: $16.00 + $18.00 = $34.00\n";
echo "Total calculado: $" . number_format($total_impuestos, 2) . "\n";

if (abs($total_impuestos - 34.00) < 0.01) {
    echo "✅ CÁLCULO CORRECTO\n";
} else {
    echo "❌ CÁLCULO INCORRECTO\n";
}
?> 