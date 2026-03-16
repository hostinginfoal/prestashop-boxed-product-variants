# Infoal - Boxed Product Variants (PrestaShop Module)

[![PrestaShop Version](https://img.shields.io/badge/PrestaShop-1.7%2B-blueviolet.svg)](https://www.prestashop.com/)
[![License](https://img.shields.io/badge/License-AFL--3.0-blue.svg)](http://opensource.org/licenses/afl-3.0.php)

Este módulo para PrestaShop permite agrupar productos en **familias** y mostrarlos como atractivas cajas de variantes en la página de producto. Es ideal para productos que comparten una misma base pero que se gestionan como productos separados en el catálogo (ej: tazas con diferentes diseños, cojines, etc.).

## 🚀 Características

- **Agrupación por Familias**: Agrupa productos relacionados de forma sencilla desde el BackOffice.
- **Navegación Intuitiva**: Mejora la experiencia de usuario (UX) permitiendo cambiar entre variantes de una misma familia con un solo clic.
- **Personalización Visual**: Configura el color de las cajas para que se adapte perfectamente al diseño de tu tienda.
- **Rendimiento Optimizado**: Implementa sistema de caché nativo de PrestaShop y consultas SQL eficientes para minimizar el impacto en la carga de la página.
- **Multitienda y Multilenguaje**: Totalmente compatible con configuraciones Multistore y traducción de nombres personalizados.

## 🛠️ Instalación

1. Descarga el repositorio o el archivo `.zip` del módulo.
2. Sube la carpeta `box_variants` al directorio `/modules/` de tu instalación de PrestaShop.
3. Ve a la sección **Módulos > Gestor de Módulos** en tu panel de administración.
4. Busca "Infoal - Boxed Product Variants" y haz clic en **Instalar**.

## ⚙️ Configuración

Una vez instalado, encontrarás el acceso al módulo en **Catálogo > Infoal - Boxed Product Variants**. El panel se divide en dos secciones:

### 1. Familias
Aquí puedes crear y gestionar tus familias de productos:
- Haz clic en **Añadir nueva familia**.
- Dale un nombre descriptivo a la familia.
- Utiliza el buscador de productos para añadir integrantes a la familia.
- Puedes definir un **Nombre a mostrar** personalizado para cada producto dentro de la familia (esto es lo que se verá dentro de la caja de variantes).
- Ordena los productos arrastrándolos directamente en la tabla.

### 2. Configuración
En esta pestaña puedes ajustar los parámetros visuales globales:
- **Color de la caja**: Selecciona el color base (borde, texto y fondo al pasar el ratón) mediante el selector de color integrado. Por defecto se utiliza el color `#333333`.

## 📂 Estructura del Módulo

- `/classes/`: Lógica de objeto para las familias.
- `/controllers/admin/`: Controlador para la gestión administrativa.
- `/sql/`: Scripts de creación y eliminación de tablas.
- `/views/`: Plantillas (Smarty), estilos (CSS) y recursos visuales.

## 🤝 Soporte

Si encuentras algún problema o tienes alguna sugerencia, puedes contactar con nosotros:
- **Sitio Web**: [InFoAL S.L.](https://hosting.infoal.com)
- **Soporte**: [Abrir Ticket](https://hosting.infoal.com/submitticket.php?step=2&deptid=1)

---
Desarrollado con ❤️ por **InFoAL S.L.**
