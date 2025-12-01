# 📚 ACTIVIDAD DE LARAVEL - PROGRAMACIÓN IV
## Ejercicios de Migraciones, Modelos y Controladores

### 👤 DATOS DEL ESTUDIANTE
- **Nombres y Apellidos:** LUIS PEREZ
- **Cédula de Identidad:** 30.838.332
- **Extensión Universitaria:** BARINAS AGUSTIN CODAZZI
- **Curso:** Programación IV
- **Fecha de Entrega:** 29/11/2025

---

## 📋 ESTRUCTURA DEL REPOSITORIO

### 🌿 RAMAS DEL PROYECTO
1. **`main`** - Rama principal con datos personales
2. **`programacionIV-Ejercicio1`** - Migración para tabla 'products'
3. **`programacionIV-Ejercicio2`** - Modelo Product con fillable
4. **`programacionIV-Ejercicio3`** - ProductController básico
5. **`programacionIV-Ejercicio4`** - Formulario para crear productos
6. **`programacionIV-Ejercicio5`** - Migración 'categories' y relación
7. **`programacionIV-Ejercicio6`** - CRUD completo CategoryController
8. **`programacionIV-Ejercicio7`** - Scope para filtrar por precio mínimo
9. **`programacionIV-Ejercicio8`** - Campo 'status' en productos
10. **`programacionIV-Ejercicio9`** - API JSON productos activos
11. **`programacionIV-Ejercicio10`** - Seeder para 20 productos y 5 categorías

---

## ✅ EJERCICIOS COMPLETADOS

### 📌 Ejercicio 1: Migración Products
- **Descripción:** Crear migración para tabla 'products'
- **Campos implementados:** nombre, descripción, precio, stock
- **Archivo:** `database/migrations/xxxx_create_products_table.php`

### 📌 Ejercicio 2: Modelo Product
- **Descripción:** Generar modelo Product con fillable
- **Fillable:** nombre, descripcion, precio, stock, category_id, status
- **Archivo:** `app/Models/Product.php`

### 📌 Ejercicio 3: ProductController
- **Descripción:** Controlador con métodos index, store, update, destroy
- **Métodos implementados:** 4 métodos CRUD básicos
- **Archivo:** `app/Http/Controllers/ProductController.php`

### 📌 Ejercicio 4: Formulario Products
- **Descripción:** Formulario para crear productos
- **Ruta:** `GET /products/create`
- **Procesamiento:** `POST /products` con método store()
- **Vista:** `resources/views/products/create.blade.php`

### 📌 Ejercicio 5: Categories y Relación
- **Descripción:** Migración para 'categories' + relación one-to-many
- **Tabla:** categories con nombre y descripción
- **Relación:** Category hasMany Products, Product belongsTo Category
- **Migración:** `database/migrations/xxxx_create_categories_table.php`

### 📌 Ejercicio 6: CategoryController CRUD
- **Descripción:** CRUD completo para categorías
- **Métodos:** index, create, store, show, edit, update, destroy
- **Rutas:** Resource routes para categories
- **Vistas:** index, create, edit en `resources/views/categories/`

### 📌 Ejercicio 7: Scope Precio Mínimo
- **Descripción:** Scope para filtrar productos por precio mínimo
- **Método:** `scopePrecioMinimo($query, $precioMinimo)`
- **Prueba:** `GET /products/precio-minimo/{precio}`
- **Archivo:** `app/Models/Product.php`

### 📌 Ejercicio 8: Campo Status
- **Descripción:** Agregar campo 'status' a tabla products
- **Tipo:** Enum ['activo', 'inactivo']
- **Default:** 'activo'
- **Migración:** `database/migrations/xxxx_add_status_to_products_table.php`

### 📌 Ejercicio 9: API JSON Productos Activos
- **Descripción:** Método que devuelve productos activos en JSON
- **Endpoint:** `GET /api/products/activos`
- **Método:** `apiActivos()` en ProductController
- **Scope utilizado:** `scopeActivos()`

### 📌 Ejercicio 10: Seeder de Datos
- **Descripción:** Llenar base de datos con datos de prueba
- **Categorías:** 5 categorías predefinidas
- **Productos:** 20 productos distribuidos en categorías
- **Seeders:** `CategorySeeder` y `ProductSeeder`

---

## 🚀 INSTALACIÓN Y CONFIGURACIÓN

### Requisitos Previos
- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Git

### Pasos para Ejecutar
1. **Clonar repositorio:**
   ```bash
   git clone https://github.com/Lpac2005/programacion-laravel .GIT
   cd programacion-laravel

### Verificacion del Programa


Verificación	
Ej. 4	http://127.0.0.1:8000/products/create	-- Formulario funcional para productos
Ej. 6	http://127.0.0.1:8000/categories       -- CRUD completo de categorías
Ej. 7	http://127.0.0.1:8000/products/precio-minimo/50	
Ej. 9	http://127.0.0.1:8000/api/products/activos	
Ej. 10	Terminal: php artisan tinker → Product::count()
