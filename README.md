# 🛒 Misuji Store (`Proyecto_Misuji`)

Plataforma web **Full-Stack** de comercio electrónico y subastas online con sistema de roles, panel analítico y moneda virtual de fidelización (**MiCoins**).

---

## ✨ Características Principales

- **Gestión de usuarios y roles:** Control de acceso basado en roles (`users`, `roles`, `role_user`).
- **Catálogo de productos y ventas:** Administración completa de inventario, compras y registro de ventas (`products`, `sales`).
- **Sistema de subastas online:** Subastas temporizadas con seguimiento de puja más alta en tiempo real (`auctions`).
- **Programa de fidelización MiCoins:** Acumulación y seguimiento de transacciones con moneda virtual (`mi_coins_balance`, `mi_coins_transactions`).
- **Interfaz moderna y gráficos:** SPA impulsada por Inertia.js + Vue 3, componentes accesibles y visualización de métricas con Chart.js.

---

## 🛠️ Stack Tecnológico

| Capa | Tecnologías |
| :--- | :--- |
| **Backend** | PHP, Laravel, Inertia.js |
| **Frontend** | Vue 3, TypeScript, Tailwind CSS v4, Vite, Radix Vue / Reka UI, Chart.js (`vue-chartjs`) |
| **Base de Datos** | MySQL (`misuji_store` — ver `bd_estructura_misuji.txt`) |

---

## 🚀 Instalación Local

```bash
# 1. Clonar el repositorio
git clone https://github.com/DeiviJair18/Proyecto_Misuji.git
cd Proyecto_Misuji

# 2. Instalar dependencias de backend y frontend
composer install
npm install

# 3. Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar la base de datos en .env e importar/migrar el esquema
php artisan migrate

# 5. Ejecutar en modo desarrollo
php artisan serve
npm run dev
```

---

## 📄 Autor

Desarrollado por **Deivi Jair** ([@DeiviJair18](https://github.com/DeiviJair18)).
