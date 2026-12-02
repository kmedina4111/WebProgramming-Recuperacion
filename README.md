# WebProgramming - Recuperación

Proyecto en PHP + MySQL (PDO) para registrar **productos** y **categorías** y consultar sus datos.

## Requisitos

- MAMP (o similar) con MySQL en el puerto **8889**, usuario `root` y contraseña `root`.
- PHP 8 o superior.

## Estructura

```
WebProgramming-Recuperacion/
├── index.php              Índice con enlaces a formularios y consultas
├── conexion/
│   ├── conexion.php       Conexión PDO a la base de datos RecupData
│   ├── basedatos.php      Crea la base de datos RecupData
│   └── imgs/              Fotos subidas desde el formulario de productos
├── tablas/
│   ├── categoria.php      Crea la tabla categoria
│   └── productos.php      Crea la tabla producto
└── forms/
    ├── form01.php         Formulario 1: registrar producto (con foto)
    ├── form02.php         Formulario 2: registrar categoría
    └── listado.php        Consultas: listado general y stock valorado
```

## Base de datos

**Base de datos:** `RecupData`

### Tabla `categoria`

| Campo  | Tipo         | Nulo     | Extra          |
|--------|--------------|----------|----------------|
| idcat  | int(6)       | NOT NULL | AUTO_INCREMENT |
| nomcat | varchar(100) | NULL     |                |

- **Primary Key:** `idcat`

### Tabla `producto`

| Campo       | Tipo         | Nulo     | Extra          |
|-------------|--------------|----------|----------------|
| idProd      | int(6)       | NOT NULL | AUTO_INCREMENT |
| nombre      | varchar(100) | NULL     |                |
| punitario   | decimal(7,2) | NULL     |                |
| stock       | int(5)       | NULL     |                |
| descripcion | text         | NULL     |                |
| foto        | varchar(60)  | NULL     |                |
| idcat       | int(6)       | NULL     |                |

- **Primary Key:** `idProd`
- **Foreign Key:** `idcat` → `categoria(idcat)`

## Instalación

1. Copiar el proyecto y arrancar MySQL (MAMP).
2. Arrancar el servidor desde la carpeta del proyecto:
   ```bash
   php -S localhost:1234
   ```
3. Ejecutar en el navegador, **en este orden**:
   1. `http://localhost:1234/conexion/basedatos.php` → crea la base de datos
   2. `http://localhost:1234/tablas/categoria.php` → crea la tabla `categoria`
   3. `http://localhost:1234/tablas/productos.php` → crea la tabla `producto`

   `categoria` debe crearse antes que `producto`, porque `producto.idcat` es clave foránea hacia ella.

4. Abrir el índice: `http://localhost:1234/`

## Uso

### Formulario 1 – Registrar producto (`forms/form01.php`)

Pide nombre, precio unitario, stock, descripción, foto e id de categoría. `idProd` no se pide porque es autoincremental.

- La foto se guarda en `conexion/imgs/` con un nombre único (`time()_uniqid().ext`) y en la tabla se guarda solo ese nombre.
- El **id de categoría debe existir** en la tabla `categoria`; si no, MySQL rechaza el registro por la clave foránea.

### Formulario 2 – Registrar categoría (`forms/form02.php`)

Pide solo `nomcat`; `idcat` lo asigna MySQL (1, 2, 3…). Registrar las categorías **antes** que los productos.

Ambos formularios redirigen a sí mismos después de guardar (`header('Location: ...')` + `exit`) para que al recargar la página (F5) no se registre el mismo dato dos veces.

### Consultas (`forms/listado.php`)

1. **Listado general de productos:** todos los campos de la tabla `producto`.
2. **Stock valorado:** código, nombre y valor del stock de cada producto.
   ```sql
   SELECT idProd, nombre, punitario * stock AS stockValorado FROM producto
   ```
   Ejemplo: precio 750.50 × stock 45 = **33772.50**
