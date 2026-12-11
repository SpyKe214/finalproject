HypeSneaks - Sneaker Marketplace 

HypeSneaks es una plataforma web desarrollada en Laravel para la compraventa de zapatillas exclusivas y ropa urbana (streetwear). Este repositorio contiene el código fuente completo del proyecto final, estructurado y listo para su despliegue en entornos de producción.

Tecnologías Utilizadas

Backend: PHP 8.2+, Laravel 11.

Autenticación: Laravel Breeze.

Frontend: Blade Templates, HTML5, CSS3, Tailwind CSS.

Base de Datos: SQLite (Desarrollo local) / MySQL (Producción).

Pagos e Integraciones: Stripe API para el procesamiento seguro de pagos.

Entorno de Desarrollo: Laravel Herd, Composer, NPM.

Funcionalidades Clave Implementadas

Autenticación y Seguridad: Login, Registro, Recuperación de contraseña, actualización de perfil y borrado de cuenta (Cumplimiento estricto GDPR).

Panel de Administración (Backoffice): Interfaz CRUD completa y protegida mediante middleware para el control de usuarios y productos sin necesidad de usar la terminal.

E-Commerce Completo: Sistema de publicación de artículos, gestión de inventario, carrito de compras interactivo y checkout con pasarela de pago real (Stripe).

Interacción Social: Sistema de chat interno integrado para que compradores y vendedores puedan negociar precios de forma segura.

Instalación Local

Clonar el repositorio: git clone https://github.com/tu-usuario/finalproject.git

Instalar dependencias PHP: composer install

Instalar dependencias Node: npm install && npm run build

Configurar el entorno: cp .env.example .env

Generar clave de aplicación: php artisan key:generate

Migrar la base de datos: php artisan migrate --seed

Lanzar servidor (si no usas Herd): php artisan serve