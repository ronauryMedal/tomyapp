<?php

/**
 * Ejemplo de uso de las nuevas funciones de cálculo de impuestos por producto
 * 
 * Este archivo demuestra cómo usar las funciones implementadas para calcular
 * impuestos automáticamente basándose en la tasa de impuesto de cada producto.
 */

// Ejemplo de uso de la función calculateProductTax
function ejemploCalculoImpuestoProducto() {
    $transactionUtil = new \App\Utils\TransactionUtil();
    
    // Ejemplo 1: Producto con ITBIS 16%
    $producto1 = [
        'unit_price' => 100.00,
        'tax_rate' => 16.0,
        'quantity' => 1
    ];
    
    $impuesto1 = $transactionUtil->calculateProductTax(
        $producto1['unit_price'],
        $producto1['tax_rate'],
        $producto1['quantity']
    );
    
    echo "Producto 1 - ITBIS 16%:\n";
    echo "Precio unitario: RD$ " . number_format($producto1['unit_price'], 2) . "\n";
    echo "Tasa de impuesto: " . $producto1['tax_rate'] . "%\n";
    echo "Impuesto unitario: RD$ " . number_format($impuesto1['unit_tax'], 2) . "\n";
    echo "Impuesto total: RD$ " . number_format($impuesto1['total_tax'], 2) . "\n\n";
    
    // Ejemplo 2: Producto con ITBIS 18%
    $producto2 = [
        'unit_price' => 100.00,
        'tax_rate' => 18.0,
        'quantity' => 1
    ];
    
    $impuesto2 = $transactionUtil->calculateProductTax(
        $producto2['unit_price'],
        $producto2['tax_rate'],
        $producto2['quantity']
    );
    
    echo "Producto 2 - ITBIS 18%:\n";
    echo "Precio unitario: RD$ " . number_format($producto2['unit_price'], 2) . "\n";
    echo "Tasa de impuesto: " . $producto2['tax_rate'] . "%\n";
    echo "Impuesto unitario: RD$ " . number_format($impuesto2['unit_tax'], 2) . "\n";
    echo "Impuesto total: RD$ " . number_format($impuesto2['total_tax'], 2) . "\n\n";
    
    // Cálculo del total de impuestos
    $total_impuestos = $impuesto1['total_tax'] + $impuesto2['total_tax'];
    $subtotal = $producto1['unit_price'] + $producto2['unit_price'];
    $total_final = $subtotal + $total_impuestos;
    
    echo "RESUMEN DE LA FACTURA:\n";
    echo "=====================\n";
    echo "Subtotal: RD$ " . number_format($subtotal, 2) . "\n";
    echo "ITBIS por Producto: RD$ " . number_format($total_impuestos, 2) . "\n";
    echo "Total: RD$ " . number_format($total_final, 2) . "\n";
}

// Ejemplo de uso con múltiples cantidades
function ejemploConCantidades() {
    $transactionUtil = new \App\Utils\TransactionUtil();
    
    echo "EJEMPLO CON MÚLTIPLES CANTIDADES:\n";
    echo "================================\n\n";
    
    // Producto con cantidad 2
    $producto_cantidad = [
        'unit_price' => 50.00,
        'tax_rate' => 16.0,
        'quantity' => 2
    ];
    
    $impuesto_cantidad = $transactionUtil->calculateProductTax(
        $producto_cantidad['unit_price'],
        $producto_cantidad['tax_rate'],
        $producto_cantidad['quantity']
    );
    
    echo "Producto - Cantidad 2:\n";
    echo "Precio unitario: RD$ " . number_format($producto_cantidad['unit_price'], 2) . "\n";
    echo "Cantidad: " . $producto_cantidad['quantity'] . "\n";
    echo "Tasa de impuesto: " . $producto_cantidad['tax_rate'] . "%\n";
    echo "Impuesto unitario: RD$ " . number_format($impuesto_cantidad['unit_tax'], 2) . "\n";
    echo "Impuesto total: RD$ " . number_format($impuesto_cantidad['total_tax'], 2) . "\n";
    echo "Subtotal: RD$ " . number_format($producto_cantidad['unit_price'] * $producto_cantidad['quantity'], 2) . "\n";
    echo "Total con impuesto: RD$ " . number_format(($producto_cantidad['unit_price'] * $producto_cantidad['quantity']) + $impuesto_cantidad['total_tax'], 2) . "\n";
}

// Ejemplo de simulación de transacción completa
function ejemploTransaccionCompleta() {
    echo "\nEJEMPLO DE TRANSACCIÓN COMPLETA:\n";
    echo "===============================\n\n";
    
    // Simular líneas de venta
    $sell_lines = [
        (object) [
            'product_id' => 1,
            'unit_price' => 100.00,
            'quantity' => 1,
            'tax_id' => 1, // ITBIS 16%
            'item_tax' => 16.00
        ],
        (object) [
            'product_id' => 2,
            'unit_price' => 100.00,
            'quantity' => 1,
            'tax_id' => 2, // ITBIS 18%
            'item_tax' => 18.00
        ],
        (object) [
            'product_id' => 3,
            'unit_price' => 50.00,
            'quantity' => 2,
            'tax_id' => 1, // ITBIS 16%
            'item_tax' => 16.00
        ]
    ];
    
    $transactionUtil = new \App\Utils\TransactionUtil();
    
    // Calcular impuesto total
    $total_tax = $transactionUtil->calculateTotalProductTax($sell_lines);
    
    // Calcular subtotal
    $subtotal = 0;
    foreach ($sell_lines as $line) {
        $subtotal += $line->unit_price * $line->quantity;
    }
    
    $total_final = $subtotal + $total_tax;
    
    echo "Líneas de Producto:\n";
    echo "------------------\n";
    foreach ($sell_lines as $index => $line) {
        $line_total = $line->unit_price * $line->quantity;
        $line_tax = ($line->tax_id == 1) ? 16 : 18; // Simulación de tasa de impuesto
        
        echo "Producto " . ($index + 1) . ":\n";
        echo "  Precio: RD$ " . number_format($line->unit_price, 2) . "\n";
        echo "  Cantidad: " . $line->quantity . "\n";
        echo "  ITBIS: " . $line_tax . "%\n";
        echo "  Subtotal línea: RD$ " . number_format($line_total, 2) . "\n";
        echo "  Impuesto línea: RD$ " . number_format($line_total * ($line_tax / 100), 2) . "\n\n";
    }
    
    echo "TOTALES:\n";
    echo "--------\n";
    echo "Subtotal: RD$ " . number_format($subtotal, 2) . "\n";
    echo "ITBIS por Producto: RD$ " . number_format($total_tax, 2) . "\n";
    echo "Total Final: RD$ " . number_format($total_final, 2) . "\n";
}

// Ejecutar ejemplos
if (php_sapi_name() === 'cli') {
    echo "DEMOSTRACIÓN DE CÁLCULO DE IMPUESTOS POR PRODUCTO\n";
    echo "================================================\n\n";
    
    ejemploCalculoImpuestoProducto();
    echo "\n";
    ejemploConCantidades();
    echo "\n";
    ejemploTransaccionCompleta();
}

/**
 * Resultado esperado del ejemplo:
 * 
 * DEMOSTRACIÓN DE CÁLCULO DE IMPUESTOS POR PRODUCTO
 * ================================================
 * 
 * Producto 1 - ITBIS 16%:
 * Precio unitario: RD$ 100.00
 * Tasa de impuesto: 16%
 * Impuesto unitario: RD$ 16.00
 * Impuesto total: RD$ 16.00
 * 
 * Producto 2 - ITBIS 18%:
 * Precio unitario: RD$ 100.00
 * Tasa de impuesto: 18%
 * Impuesto unitario: RD$ 18.00
 * Impuesto total: RD$ 18.00
 * 
 * RESUMEN DE LA FACTURA:
 * =====================
 * Subtotal: RD$ 200.00
 * ITBIS por Producto: RD$ 34.00
 * Total: RD$ 234.00
 */
?> 