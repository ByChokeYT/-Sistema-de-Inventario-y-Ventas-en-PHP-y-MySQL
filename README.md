# 🛡️ NEXUS STOCK
### Gestión Profesional de Inventario y Ventas

![Version](https://img.shields.io/badge/version-1.1.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.x-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.x-orange.svg)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952b3.svg)

**Sistema Elite** es una solución integral y robusta desarrollada en PHP Puro y MySQL para el control total de inventarios, compras y ventas. Diseñado con una arquitectura modular y una interfaz de usuario premium basada en **Bootstrap 5**, este sistema ofrece una experiencia de usuario fluida, segura y altamente profesional.

---

## 🚀 Características Principales

- **📊 Dashboard en Tiempo Real**: Visualización dinámica de estadísticas clave (Ventas, Compras, Productos y Clientes).
- **📦 Control de Stock Inteligente**: Validación automática de existencias en ventas para evitar inventarios negativos.
- **🔔 Alertas de Stock Bajo**: Indicadores visuales automáticos cuando un producto baja del inventario mínimo configurado.
- **🛒 Gestión de Carritos**: Módulos de compras y ventas mediante carritos de sesión para una operación ágil.
- **🛡️ Seguridad Avanzada**: Protección contra inyección SQL mediante sentencias preparadas (PDO) y hashing de contraseñas.
- **📱 Diseño Responsivo**: Interfaz optimizada para cualquier dispositivo (PC, Tablet o Móvil).

---

## 📂 Estructura del Proyecto (Arquitectura Modular)

El sistema utiliza una arquitectura de separación de responsabilidades:

- `/backend`: Contiene la lógica de negocio, procesamiento SQL y controladores de sesión.
- `/views`: Almacena todas las interfaces de usuario (formularios, tablas, dashboard).
- `/assets`: Recursos estáticos (CSS, JS, Imágenes).
- `index.php`: Enrutador principal y contenedor del layout global.
- `schema.sql`: Definición completa de la estructura de datos.

---

## 🛠️ Requisitos e Instalación

### Requisitos:
- Servidor Web (Laragon, XAMPP o WAMP).
- PHP 8.0 o superior.
- MySQL 8.0 o superior.

### Pasos de Instalación:
1. Clonar o copiar los archivos en tu carpeta `www` o `htdocs`.
2. Importar el archivo `schema.sql` en tu base de datos mediante PHPMyAdmin o consola.
   ```sql
   source schema.sql;
   ```
3. Configurar la conexión en `backend/database.php` (si es necesario).
4. Acceder vía navegador: `http://localhost/Sistema de Inventario y Ventas PHP MySQL/`

---

## 🔐 Credenciales de Acceso

| Usuario | Contraseña | Rol |
| :--- | :--- | :--- |
| **admin** | **admin** | Administrador Total |

---

## 📐 Base de Datos

El esquema relacional incluye las siguientes entidades clave:
- `user`: Usuarios del sistema.
- `product`: Catálogo de productos y precios.
- `category`: Organización de productos.
- `person`: Clientes y Proveedores unificados.
- `sell`: Cabeceras de transacciones (Ventas/Compras).
- `operation`: Detalle granular de entradas y salidas de mercancía.

---

## 👨‍💻 Créditos y Autoría

- **Desarrollo**: Basado en la metodología de **Evilnapsis**.
- **Modernización**: Potenciado por **Sistema Elite** con diseño avanzado.

---
> [!TIP]
> Para mayor seguridad en entornos de producción, se recomienda cambiar la contraseña del administrador inmediatamente después del primer inicio de sesión.
