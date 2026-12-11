# Guía de Aprendizaje 04 — Funciones en PHP 8.x (SENA ADSO)

## Estructura del paquete
- `funciones01.php`: Función sin parámetros y retorno `void` (Ejercicio 1).
- `funciones02.php`: Función con parámetro tipado `string` y retorno `void` (Ejercicio 2).
- `funciones03.php`: Función con parámetro tipado `string` y retorno `string` (Ejercicio 3).
- `utilidades.php`: `calcularIVA()` y `formatearMoneda()` con `declare(strict_types=1)` (Actividad 2).
- `procesamiento.php`: `mostrarBienvenida()` y `calcularEdad()` con `declare(strict_types=1)` (Actividad 3).
- `facturacion.php`: `procesarPedido()` y renderizado de factura en HTML (Actividad 4).
- `test_runner.php`: Script de verificación automatizada de todas las funciones.

## Ejecución
Requiere **PHP 8.x** instalado:
```bash
php test_runner.php
php facturacion.php
```
