<?php

/**
 * Script para verificar la configuración de impuestos en la base de datos
 * Ayuda a identificar por qué algunos productos no tienen impuestos asignados
 */

// Configuración de la base de datos (ajusta según tu configuración)
$host = 'localhost';
$dbname = 'pos67tommy'; // Ajusta al nombre de tu base de datos
$username = 'root';     // Ajusta según tu configuración
$password = '';         // Ajusta según tu configuración

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== VERIFICACIÓN DE IMPUESTOS EN LA BASE DE DATOS ===\n\n";
    
    // 1. Verificar impuestos configurados
    echo "1. IMPUESTOS CONFIGURADOS:\n";
    echo "-------------------------\n";
    
    $stmt = $pdo->query("SELECT id, name, amount, is_tax_group FROM tax_rates ORDER BY id");
    $taxes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($taxes)) {
        echo "❌ NO HAY IMPUESTOS CONFIGURADOS\n\n";
    } else {
        foreach ($taxes as $tax) {
            echo "ID: " . $tax['id'] . " | Nombre: " . $tax['name'] . " | Tasa: " . $tax['amount'] . "% | Grupo: " . ($tax['is_tax_group'] ? 'Sí' : 'No') . "\n";
        }
        echo "\n";
    }
    
    // 2. Verificar productos específicos
    echo "2. PRODUCTOS ESPECÍFICOS:\n";
    echo "-------------------------\n";
    
    $stmt = $pdo->query("SELECT p.id, p.name, p.tax_id, t.name as tax_name, t.amount as tax_rate 
                        FROM products p 
                        LEFT JOIN tax_rates t ON p.tax_id = t.id 
                        WHERE p.name LIKE '%Prueba%' 
                        ORDER BY p.id");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $product) {
        echo "Producto ID: " . $product['id'] . "\n";
        echo "  Nombre: " . $product['name'] . "\n";
        echo "  Tax ID: " . ($product['tax_id'] ? $product['tax_id'] : 'NULL') . "\n";
        echo "  Tax Name: " . ($product['tax_name'] ? $product['tax_name'] : 'NO ASIGNADO') . "\n";
        echo "  Tax Rate: " . ($product['tax_rate'] ? $product['tax_rate'] . '%' : 'N/A') . "\n";
        echo "\n";
    }
    
    // 3. Verificar variaciones de productos
    echo "3. VARIACIONES DE PRODUCTOS:\n";
    echo "-----------------------------\n";
    
    $stmt = $pdo->query("SELECT pv.id, pv.name, pv.sub_sku, p.name as product_name, p.tax_id, t.name as tax_name, t.amount as tax_rate 
                        FROM product_variations pv 
                        JOIN products p ON pv.product_id = p.id 
                        LEFT JOIN tax_rates t ON p.tax_id = t.id 
                        WHERE p.name LIKE '%Prueba%' 
                        ORDER BY p.id, pv.id");
    $variations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($variations as $variation) {
        echo "Variación ID: " . $variation['id'] . "\n";
        echo "  Producto: " . $variation['product_name'] . "\n";
        echo "  Nombre: " . $variation['name'] . "\n";
        echo "  SKU: " . $variation['sub_sku'] . "\n";
        echo "  Tax ID: " . ($variation['tax_id'] ? $variation['tax_id'] : 'NULL') . "\n";
        echo "  Tax Name: " . ($variation['tax_name'] ? $variation['tax_name'] : 'NO ASIGNADO') . "\n";
        echo "  Tax Rate: " . ($variation['tax_rate'] ? $variation['tax_rate'] . '%' : 'N/A') . "\n";
        echo "\n";
    }
    
    // 4. Recomendaciones
    echo "4. RECOMENDACIONES:\n";
    echo "------------------\n";
    
    if (empty($taxes)) {
        echo "❌ CREAR IMPUESTOS:\n";
        echo "   - Crear un impuesto con 16% de tasa\n";
        echo "   - Crear un impuesto con 18% de tasa\n";
        echo "   - Ir a Configuración → Impuestos\n\n";
    } else {
        echo "✅ IMPUESTOS DISPONIBLES:\n";
        foreach ($taxes as $tax) {
            echo "   - ID " . $tax['id'] . ": " . $tax['name'] . " (" . $tax['amount'] . "%)\n";
        }
        echo "\n";
        
        // Verificar si falta asignación
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM products WHERE tax_id IS NULL OR tax_id = 0");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['total'] > 0) {
            echo "⚠️  PRODUCTOS SIN IMPUESTOS:\n";
            echo "   - Hay " . $result['total'] . " productos sin impuestos asignados\n";
            echo "   - Revisar y asignar impuestos a los productos necesarios\n\n";
        }
    }
    
    echo "5. SOLUCIÓN INMEDIATA:\n";
    echo "---------------------\n";
    echo "Para el producto 'Prueba 16%, 0002':\n";
    echo "1. Ir a Productos → Lista de Productos\n";
    echo "2. Buscar y editar el producto\n";
    echo "3. En la sección de Impuestos, seleccionar el impuesto del 16%\n";
    echo "4. Guardar cambios\n";
    echo "5. Generar nueva factura para verificar\n\n";
    
} catch (PDOException $e) {
    echo "❌ ERROR DE CONEXIÓN: " . $e->getMessage() . "\n";
    echo "Verifica la configuración de la base de datos en el script.\n";
}

?> 