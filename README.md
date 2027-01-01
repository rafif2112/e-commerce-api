# Simple E-Commerce Order System API

RESTful API sederhana untuk manajemen **Auth**, **User**, **Role (RBAC)**, **Product**, dan **Order** dengan pengurangan stok otomatis secara atomic/transactional.

## Tech Stack
- **Framework**: Laravel 13
- **Database**: PostgreSQL
- **Authentication**: Laravel Sanctum (Bearer Token)
- **Architecture**: Layered Architecture (`Routes → Middleware → Controller → Service → Model → Resource`)

## Struktur Layer
```
app/
├── Http/
│   ├── Controllers/     # Validasi request, memanggil Service, response JSON
│   ├── Middleware/      # Role & dynamic permission check (module.action)
│   └── Resources/       # PaginationResource untuk format response pagination
├── Models/              # Eloquent models & relasi database
├── Services/            # Business logic (UserService, ProductService, OrderService, AuthService)
└── RoleService.php      # Business logic untuk Role
database/
├── migrations/          # Schema database (roles, users, products, orders, order_items)
└── seeders/             # RoleSeeder, UserSeeder, ProductSeeder
routes/
└── api.php              # Definisi REST API endpoints
```

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    ROLES ||--o{ USERS : ""
    USERS ||--o{ ORDERS : ""
    ORDERS ||--|{ ORDER_ITEMS : ""
    PRODUCTS ||--o{ ORDER_ITEMS : ""

    ROLES {
        bigint id PK
        string name UK
        json permissions
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        bigint role_id FK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    PRODUCTS {
        bigint id PK
        string name
        text description
        decimal price
        int stock
        timestamp created_at
        timestamp updated_at
    }

    ORDERS {
        bigint id PK
        bigint user_id FK
        decimal total_price
        string status
        timestamp created_at
        timestamp updated_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        decimal price
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }
```

## Cara Install & Menjalankan Secara Lokal

1. **Clone repository & masuk ke folder project**
   ```sh
   git clone <repo-url>
   cd e-commerce
   ```

2. **Install dependencies**
   ```sh
   composer install
   ```

3. **Salin file environment**
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di `.env`**
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=e_commerce
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```

5. **Jalankan migration & seeder**
   ```sh
   php artisan migrate --seed
   ```

6. **Jalankan server lokal**
   ```sh
   php artisan serve
   ```
   Base URL API: `http://127.0.0.1:8000/api`

## Akun Default (Seeder)
| Role | Email | Password |
| :--- | :--- | :--- |
| `admin` | `admin@gmail.com` | `admin123` |
| `customer` | `customer@gmail.com` | `admin123` |
| `customer2` | `customer@gmail.com` | `admin123` |

## Dokumentasi Endpoint

### Auth (`/api/auth`)
| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :---: | :--- |
| `POST` | `/api/auth/login` | Publik | Login dan mendapatkan Bearer token |
| `POST` | `/api/auth/register` | Bearer | Mendaftarkan akun baru |
| `POST` | `/api/auth/logout` | Bearer | Menghapus token yang sedang aktif |

### Users (`/api/users`) — Permission `user.*`
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/users` | Daftar user (mendukung `?search=` & pagination) |
| `GET` | `/api/users/{id}` | Detail user |
| `POST` | `/api/users` | Tambah user baru |
| `PUT/PATCH` | `/api/users/{id}` | Update user |
| `DELETE` | `/api/users/{id}` | Hapus user |

### Roles (`/api/roles`) — Permission `role.*`
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/roles` | Daftar role & permissions |
| `GET` | `/api/roles/{id}` | Detail role |
| `POST` | `/api/roles` | Tambah role baru (`permissions` format dot notation: `["product.index", "order.store"]`) |
| `PUT/PATCH` | `/api/roles/{id}` | Update role |
| `DELETE` | `/api/roles/{id}` | Hapus role |

### Products (`/api/products`)
| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/products` | Publik | Daftar produk (mendukung `?search=` & pagination) |
| `GET` | `/api/products/{id}` | Publik | Detail produk |
| `POST` | `/api/products` | `product.store` | Tambah produk baru |
| `PUT/PATCH` | `/api/products/{id}` | `product.update` | Update produk |
| `DELETE` | `/api/products/{id}` | `product.destroy` | Hapus produk *(ditolak jika sudah ada di `order_items`)* |

**Contoh Payload `POST /api/products`:**
```json
{
    "name": "Sepatu Lari",
    "description": "Sepatu ringan untuk running",
    "price": 500000,
    "stock": 10
}
```

### Orders (`/api/orders`) — Permission `order.*`
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/orders` | Riwayat pesanan milik user login *(atau semua pesanan jika punya permission `order.viewAll`)* |
| `GET` | `/api/orders/{id}` | Detail pesanan (dibatasi milik user sendiri kecuali punya `order.viewAll`) |
| `POST` | `/api/orders` | Membuat pesanan baru secara transactional (`DB::transaction` + `lockForUpdate()`) |
| `PUT/PATCH` | `/api/orders/{id}` | Update status pesanan (`pending`, `paid`, `shipped`, `completed`, `cancelled`) |
| `DELETE` | `/api/orders/{id}` | Hapus pesanan & kembalikan stok produk |

**Contoh Payload `POST /api/orders`:**
```json
{
    "items": [
        {
            "productId": 1,
            "quantity": 2
        }
    ]
}
```