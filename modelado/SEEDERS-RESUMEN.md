# Seeders y Factories - Sistema Kardex IoT y Robótica

## 📦 SEEDERS CREADOS (5)

### 1. DatabaseSeeder
**Función:** Orquestador principal
- Crea usuario administrador único
- Email: `admin@kardex.com`
- Password: `password`
- Ejecuta todos los seeders en orden

### 2. CategorySeeder
**12 Categorías de Productos IoT y Robótica:**
- ⚡ **SENS** - Sensores (temperatura, humedad, proximidad, gas, etc.)
- 🎮 **ACT** - Actuadores (servos, relés, solenoides)
- ⚙️ **MOT** - Motores (DC, paso a paso, servomotores)
- 🖥️ **MCU** - Microcontroladores (Arduino, ESP32, Raspberry Pi)
- 🔌 **SHLD** - Shields y Módulos (drivers, expansiones)
- 📺 **DISP** - Displays (OLED, LCD, TFT, matrices LED)
- 📡 **COM** - Comunicación (WiFi, Bluetooth, RF, NFC, LoRa)
- 🔋 **PWR** - Alimentación (baterías, reguladores, cargadores)
- 🤖 **ROB** - Robots Completos (sumo, soccer, Otto, lagarto)
- 📚 **KIT** - Kits Educativos (starter kits, sets de sensores)
- 🔩 **MECH** - Mecánica (chasis, ruedas, estructuras)
- 🔧 **TOOL** - Herramientas (multímetros, soldadores)

### 3. SupplierSeeder
**5 Proveedores de Electrónica Peruanos:**
- **PROV-001** - ElectroLima (Arduino y componentes)
- **PROV-002** - RoboPeru (robots educativos)
- **PROV-003** - TechImport (ESP32 y WiFi)
- **PROV-004** - SensorMás (sensores industriales)
- **PROV-005** - MotorPeru (motores especializados)

### 4. CustomerSeeder
**6 Clientes Variados:**
- **CLI-001** - UNI (Universidad)
- **CLI-002** - Instituto Tecnológico
- **CLI-003** - Maker individual
- **CLI-004** - Empresa de automatización
- **CLI-005** - Colegio con club de robótica
- **CLI-006** - Estudiante de ingeniería

### 5. ProductSeeder
**52 Productos Específicos de IoT y Robótica:**

#### Sensores (8 productos)
- DHT11, DHT22 (temperatura/humedad)
- HC-SR04 (ultrasónico)
- PIR HC-SR501 (movimiento)
- MQ-2 (gas)
- MPU6050 (IMU 6 ejes)
- DS18B20 (temperatura sumergible)
- TCRT5000 (seguidor de línea)

#### Actuadores (4 productos)
- SG90 (servomotor micro 9g)
- MG996R (servo digital alto torque)
- Relé 1 canal
- Relé 4 canales

#### Motores (3 productos)
- Motor DC 3-6V con reductor
- NEMA 17 (paso a paso)
- 28BYJ-48 (paso a paso con driver)

#### Microcontroladores (5 productos)
- Arduino UNO R3
- Arduino Nano V3
- ESP32 DevKit
- NodeMCU ESP8266
- Raspberry Pi Pico

#### Shields y Módulos (3 productos)
- L298N (driver motores)
- A4988 (driver paso a paso)
- Proto Shield Arduino

#### Displays (3 productos)
- OLED 0.96" I2C
- LCD 16x2 con I2C
- TFT 1.8" SPI

#### Comunicación (2 productos)
- HC-05 (Bluetooth)
- NRF24L01+ (RF 2.4GHz)

#### Alimentación (2 productos)
- Batería 18650 3.7V
- Regulador LM2596 Step Down

#### Robots Completos (4 productos) 🤖
- **Robot Sumo** - Con control de series ✅
- **Robot Soccer** - Con control de series ✅
- **Robot Otto** - Con control de series ✅
- **Robot Lagarto** - Con control de series ✅

#### Kits Educativos (2 productos)
- Kit Starter Arduino
- Kit 37 Sensores

#### Mecánica (2 productos)
- Chasis 2WD con motores
- Ruedas 65mm (par)

#### Herramientas (2 productos)
- Multímetro DT830B
- Cautín 60W

---

## 🏭 FACTORIES CREADOS (4)

### 1. CategoryFactory
- Generación aleatoria de categorías
- Estado: `inactive()` disponible

### 2. ProductFactory
**Estados disponibles:**
- `withSerialControl()` - Productos con números de serie
- `fifo()` - Método FIFO
- `average()` - Método promedio ponderado
- `lowStock()` - Stock bajo para alertas
- `inactive()` - Productos inactivos

### 3. SupplierFactory
- Generación de RUC/DNI automática
- Datos de contacto realistas
- Estado: `inactive()` disponible

### 4. CustomerFactory
- Soporte para RUC, DNI, CE
- Genera tanto empresas como personas
- Estado: `inactive()` disponible

---

## 🎯 CARACTERÍSTICAS ESPECIALES

### Control de Números de Serie
**4 Robots con `has_serial_control = true`:**
1. Robot Sumo Competencia
2. Robot Soccer Competencia  
3. Robot Otto DIY Bípedo
4. Robot Lagarto Cuadrúpedo

Estos productos requieren tracking individual por número de serie.

### Precios Realistas
- Componentes básicos: S/ 8 - S/ 50
- Módulos avanzados: S/ 50 - S/ 150
- Robots completos: S/ 165 - S/ 380
- Kits educativos: S/ 115 - S/ 145

### Stock Inicial
- Componentes comunes: 30-85 unidades
- Módulos especializados: 15-45 unidades
- Robots completos: 5-12 unidades (control de series)
- Herramientas: 12-15 unidades

---

## 📥 INSTALACIÓN

```bash
# Copiar factories
cp factories/*.php database/factories/

# Copiar seeders
cp seeders/*.php database/seeders/

# Ejecutar migraciones y seeders
php artisan migrate:fresh --seed
```

## ✅ RESULTADO ESPERADO

Al ejecutar `php artisan db:seed`:
- ✅ 1 Usuario administrador
- ✅ 12 Categorías de productos
- ✅ 5 Proveedores
- ✅ 6 Clientes
- ✅ 52 Productos de IoT y Robótica
- ✅ 4 Productos con control de series activado

---

## 🔐 CREDENCIALES DE ACCESO

```
Email: admin@kardex.com
Password: password
```

---

## 📊 ESTADÍSTICAS DE PRODUCTOS

| Categoría | Cantidad | Rango Precios |
|-----------|----------|---------------|
| Sensores | 8 | S/ 8 - S/ 28 |
| Actuadores | 4 | S/ 10 - S/ 38 |
| Motores | 3 | S/ 14 - S/ 58 |
| Microcontroladores | 5 | S/ 30 - S/ 48 |
| Shields | 3 | S/ 16 - S/ 22 |
| Displays | 3 | S/ 28 - S/ 38 |
| Comunicación | 2 | S/ 16 - S/ 28 |
| Alimentación | 2 | S/ 14 - S/ 22 |
| Robots Completos | 4 | S/ 165 - S/ 380 |
| Kits | 2 | S/ 115 - S/ 145 |
| Mecánica | 2 | S/ 16 - S/ 48 |
| Herramientas | 2 | S/ 40 - S/ 48 |
| **TOTAL** | **52** | - |

---

## 🚀 PRÓXIMOS PASOS

1. ✅ Seeders y Factories creados
2. ⏳ Implementar KardexService
3. ⏳ Crear vistas Livewire con Flux
4. ⏳ Sistema de gestión de números de serie
5. ⏳ Movimientos de compra/venta
