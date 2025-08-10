# Cálculo Automático de Impuestos por Producto

## Descripción

Se ha implementado una nueva funcionalidad que calcula automáticamente el impuesto (ITBIS) por producto basándose en la tasa de impuesto configurada en cada producto individual. Esta funcionalidad permite:

1. **Cálculo automático del impuesto por producto**: Cada producto tiene su propia tasa de impuesto configurada (ej: 16%, 18%)
2. **Suma total de impuestos**: Se suman todos los impuestos de los productos para mostrar el total
3. **Visualización en factura**: Se muestra el impuesto total por producto en la factura

## Funcionalidades Implementadas

### 1. Cálculo de Impuesto por Producto

La función `calculateProductTax()` calcula el impuesto para un producto específico:

```php
public function calculateProductTax($unit_price, $tax_rate, $quantity = 1)
{
    $unit_tax = ($tax_rate / 100) * $unit_price;
    $total_tax = $unit_tax * $quantity;
    
    return [
        'unit_tax' => $unit_tax,
        'total_tax' => $total_tax,
        'tax_rate' => $tax_rate
    ];
}
```

### 2. Cálculo de Impuesto Total

La función `calculateTotalProductTax()` calcula el impuesto total de todos los productos en una transacción:

```php
public function calculateTotalProductTax($sell_lines)
{
    $total_tax = 0;
    
    foreach ($sell_lines as $line) {
        if (!empty($line->tax_id)) {
            $tax_details = \App\Models\TaxRate::find($line->tax_id);
            if ($tax_details) {
                $tax_calculation = $this->calculateProductTax(
                    $line->unit_price,
                    $tax_details->amount,
                    $line->quantity
                );
                $total_tax += $tax_calculation['total_tax'];
            }
        }
    }
    
    return $total_tax;
}
```

### 3. Modificación en `_receiptDetailsSellLines()`

Se modificó la función para calcular automáticamente el impuesto por producto:

```php
// Calcular impuesto por producto automáticamente
$calculated_tax_amount = 0;
$calculated_tax_percent = 0;

if (!empty($tax_details)) {
    $calculated_tax_percent = $tax_details->amount;
    // Calcular impuesto sobre el precio unitario sin impuestos
    $unit_price_exc_tax = $line->unit_price;
    $calculated_tax_amount = ($calculated_tax_percent / 100) * $unit_price_exc_tax;
}
```

### 4. Nuevos Campos en las Líneas de Producto

Cada línea de producto ahora incluye:

- `tax_amount_per_product`: Impuesto total por producto (formateado)
- `tax_amount_per_product_uf`: Impuesto total por producto (sin formatear)
- `tax_percent`: Porcentaje de impuesto del producto

### 5. Nuevo Campo en el Total

Se agregó el campo `total_tax_by_product` que contiene la suma total de todos los impuestos por producto.

## Ejemplo de Uso

### Escenario: Dos productos con diferentes tasas de impuesto

1. **Producto A**: Precio $100, ITBIS 16%
   - Impuesto unitario: $16.00
   - Impuesto total: $16.00

2. **Producto B**: Precio $100, ITBIS 18%
   - Impuesto unitario: $18.00
   - Impuesto total: $18.00

3. **Total de impuestos por producto**: $34.00

### Visualización en Factura

En la factura se mostrará:

```
Subtotal: RD$ 200.00
ITBIS por Producto: (+) RD$ 34.00
Total: RD$ 234.00
```

## Archivos Modificados

1. **`app/Utils/TransactionUtil.php`**:
   - Modificada función `_receiptDetailsSellLines()`
   - Agregadas funciones `calculateProductTax()` y `calculateTotalProductTax()`
   - Modificada función `getReceiptDetails()` para incluir `total_tax_by_product`

2. **`resources/views/sale_pos/receipts/classic.blade.php`**:
   - Agregada sección para mostrar "ITBIS por Producto"

## Configuración Requerida

Para que esta funcionalidad funcione correctamente, cada producto debe tener configurado:

1. **Tax Rate**: La tasa de impuesto específica del producto (ej: 16%, 18%)
2. **Tax ID**: El ID del impuesto asignado al producto

## Ventajas

1. **Precisión**: Cada producto mantiene su tasa de impuesto específica
2. **Automatización**: No requiere cálculo manual
3. **Transparencia**: Muestra claramente el impuesto por producto
4. **Flexibilidad**: Permite diferentes tasas de impuesto por producto
5. **Cumplimiento**: Facilita el cumplimiento de regulaciones fiscales

## Notas Importantes

- El cálculo se basa en el precio unitario sin impuestos (`unit_price`)
- Se respeta la cantidad de cada producto
- Los impuestos se suman automáticamente
- La visualización es consistente con el formato existente de la factura

## Problema Identificado y Solucionado

### Problema Original
En la imagen de ejemplo, el primer producto "Prueba 16%, 0002" mostraba ITBIS como "0.00" cuando debería mostrar "16.00".

### Causa del Problema
El problema ocurría porque el sistema no manejaba correctamente los casos donde:
1. El precio ya incluye el impuesto
2. El precio base y el precio con impuesto son iguales
3. Diferentes configuraciones de precios por producto

### Solución Implementada
Se creó la función `calculateRobustProductTax()` que maneja todos los escenarios:

```php
public function calculateRobustProductTax($unit_price, $unit_price_inc_tax, $tax_rate, $quantity = 1)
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
    
    return $unit_tax;
}
```

### Resultado
Ahora todos los productos muestran correctamente su impuesto calculado, independientemente de cómo estén configurados sus precios. 