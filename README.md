# Cierre de Laboratorio: Implementación de CRUD en Laravel

**UNIVERSIDAD TECNOLÓGICA DE PANAMÁ**  
**Facultad de Ingeniería de Sistemas Computacionales**  
**Desarrollo de Software VII**

---

## 1. Introducción
Este proyecto corresponde a la fase de extensión del laboratorio, donde se implementó la funcionalidad completa de un **CRUD (Create, Read, Update, Delete)** dentro del ecosistema de **Laravel 11**. Se aplicó la arquitectura MVC para la gestión de un inventario de productos, integrando la lógica de negocio con la base de datos y protegiendo las rutas mediante el sistema de autenticación previamente establecido.

## 2. Requisitos Previos
Para la correcta ejecución de este laboratorio, se utilizaron los siguientes elementos adicionales:
* **Modelo de Datos:** Clase `Product` con protección de asignación masiva (`$fillable`)[cite: 1].
* **Migraciones:** Creación de la tabla `products` con campos para descripción, precio y stock[cite: 1].
* **Paquetes Externos:** `ibex/crud-generator` para la generación automática de controladores y vistas[cite: 1].
* **Rutas:** Implementación de rutas de tipo recurso (`Route::resource`) protegidas por el middleware `auth`[cite: 1].

## 3. Dificultades Encontradas y Soluciones
* **Error de Clase de Controlador No Encontrada:** Al configurar la ruta antes de crear el archivo físico, el sistema arrojaba una `BindingResolutionException`. Se solucionó ejecutando el comando de generación de CRUD y verificando la ubicación del archivo en `app/Http/Controllers`[cite: 1].
* **Falla en la Clase ProductRequest:** El generador no vinculó correctamente las reglas de validación personalizadas. Se resolvió simplificando la inyección de dependencias en los métodos `store` y `update`, utilizando la clase base `Request` de Laravel y el método `$request->all()`[cite: 1].
* **Ubicación del Directorio de Trabajo:** Se presentó dificultad inicial para ejecutar comandos de Artisan debido a la anidación de carpetas. Se solucionó navegando correctamente mediante la terminal a la raíz del proyecto (`cd LaravelLab`) donde reside el archivo `artisan`[cite: 1].

## 4. Resultados Obtenidos
Se logró implementar un módulo de gestión de productos funcional donde el usuario puede:
1. **Visualizar:** Una tabla dinámica con la lista de todos los productos registrados[cite: 1].
2. **Crear:** Registro de nuevos productos con validación de datos (descripción, precio y stock)[cite: 1].
3. **Editar y Eliminar:** Capacidad de actualizar información existente o remover registros directamente desde la interfaz, con persistencia total en la base de datos[cite: 1].

---
**Este laboratorio ha sido desarrollado por la estudiante de la Universidad Tecnológica de Panamá:**

**Nombre:** Nicole Rosales  
**Cédula:** 8-1031-1508  
**Curso:** Desarrollo de Software VII  
**Salon:** 1GS131
**Instructor del Laboratorio:** Ing. Irina Fong.

**Fecha de Ejecución:** 29 de abril de 2026