# Modelado de Base de Datos - Sistema Kardex Laravel 12

## Diagrama de Entidad-Relación

```
┌─────────────────────┐
│      USERS          │
├─────────────────────┤
│ id (PK)             │
│ name                │
│ email               │
│ password            │
│ timestamps          │
└─────────────────────┘
          │
          │ created_by (FK)
          ▼
┌─────────────────────┐         ┌─────────────────────┐
│    CATEGORIES       │◄────────│     PRODUCTS        │
├─────────────────────┤   1:N   ├─────────────────────┤
│ id (PK)             │         │ id (PK)             │
│ name                │         │ category_id (FK)    │
│ code (UNIQUE)       │         │ code (UNIQUE)       │
│ description         │         │ name                │
│ active              │         │ description         │
│ timestamps          │         │ unit                │
│ deleted_at          │         │ purchase_price      │
└─────────────────────┘         │ sale_price          │
                                │ current_stock       │
                                │ min_stock           │
                                │ max_stock           │
                                │ valuation_method    │
                                │ active              │
                                │ timestamps          │
                                │ deleted_at          │
                                └─────────────────────┘
                                          │
                                          │ 1:N
                                          ▼
                                ┌─────────────────────┐
                                │  MOVEMENT_DETAILS   │
                                ├─────────────────────┤
                                │ id (PK)             │
┌─────────────────────┐         │ movement_id (FK)    │
│     MOVEMENTS       │◄────────│ product_id (FK)     │
├─────────────────────┤   1:N   │ quantity            │
│ id (PK)             │         │ unit_price          │
│ document_number     │         │ total               │
│ type                │         │ timestamps          │
│ subtype             │         └─────────────────────┘
│ date                │                   │
│ reference           │                   │ 1:N
│ notes               │                   ▼
│ total_amount        │         ┌─────────────────────┐
│ user_id (FK)        │         │   KARDEX_ENTRIES    │
│ timestamps          │◄────────├─────────────────────┤
│ deleted_at          │   1:N   │ id (PK)             │
└─────────────────────┘         │ product_id (FK)     │
                                │ movement_id (FK)    │
                                │ movement_detail_id  │
                                │ date                │
                                │ document_number     │
                                │ type                │
                                │ subtype             │
                                │ entry_quantity      │
                                │ entry_unit_cost     │
                                │ entry_total         │
                                │ exit_quantity       │
                                │ exit_unit_cost      │
                                │ exit_total          │
                                │ balance_quantity    │
                                │ balance_unit_cost   │
                                │ balance_total       │
                                │ timestamps          │
                                └─────────────────────┘
```

## Tablas Principales

### 1. users
- Gestión de usuarios del sistema
- Usa Laravel Fortify para autenticación
- Relación con movimientos (created_by)

### 2. categories
- Clasificación de productos
- Soft deletes habilitado
- Código único para identificación

### 3. products
- Catálogo de productos
- Método de valoración: FIFO o Promedio Ponderado
- Control de stock mínimo/máximo
- Soft deletes habilitado

### 4. movements
- Registros de entradas y salidas
- Tipos: entry (entrada), exit (salida)
- Subtipos: purchase, sale, adjustment, etc.
- Número de documento auto-generado
- Soft deletes habilitado

### 5. movement_details
- Detalle de productos por movimiento
- Relación N:1 con movements
- Relación N:1 con products
- Total calculado automáticamente

### 6. kardex_entries
- Registro histórico detallado por producto
- Columnas de entrada, salida y saldo
- Base para reportes de kardex
- No tiene soft deletes (histórico permanente)

## Índices y Constraints

### Índices Importantes
```sql
-- products
INDEX (category_id, active)
INDEX (code)
INDEX (current_stock)

-- movements
INDEX (type, date)
INDEX (document_number)
INDEX (user_id)

-- movement_details
INDEX (movement_id, product_id)

-- kardex_entries
INDEX (product_id, date)
INDEX (movement_id)
```

### Constraints
- Todas las FKs con `onDelete('restrict')` excepto:
  - movement_details.movement_id → `onDelete('cascade')`
  - kardex_entries.movement_id → `onDelete('cascade')`

## Campos Especiales

### Timestamps
- Todas las tablas tienen `created_at` y `updated_at`

### Soft Deletes
- categories
- products
- movements

### Enums
```php
// products.valuation_method
'fifo' | 'average'

// movements.type
'entry' | 'exit'

// movements.subtype
'purchase' | 'sale' | 'adjustment_increase' | 
'adjustment_decrease' | 'initial_inventory' | 
'transfer' | 'return' | 'other'
```

## Reglas de Negocio

1. **Stock Actual**: Se actualiza automáticamente vía KardexService
2. **Números de Documento**: Auto-generados por formato: {TIPO}-{FECHA}-{SECUENCIAL}
3. **Kardex Entries**: Se generan automáticamente al procesar movimientos
4. **Valoración FIFO**: Consume entradas más antiguas primero
5. **Valoración Promedio**: Recalcula costo promedio en cada entrada

## Próximos Pasos

1. ✅ Crear migraciones
2. ✅ Crear modelos con relaciones
3. ✅ Crear seeders para datos de prueba
4. ✅ Implementar KardexService
5. ✅ Crear vistas con Flux
