# MiniShop

MiniShop là một dự án demo bán hàng nhỏ được xây dựng bằng Laravel. Dự án hiện có:

- Giao diện storefront viết bằng Blade và Bootstrap
- Khu vực quản trị để quản lý sản phẩm và đơn hàng
- JSON API cho đăng ký, đăng nhập, danh mục, sản phẩm, giỏ hàng và đơn hàng
- Phân quyền `admin` và `user`
- Seeder import sản phẩm mẫu từ Fake Store API
- Chuyển đổi giá từ USD sang VND bằng tỷ giá được cache

## Công nghệ sử dụng

- PHP 8.2+
- Laravel 12
- Blade + Bootstrap 5
- SQLite mặc định
- Laravel HTTP Client, Cache và Storage
- API authentication bằng token guard có sẵn của Laravel

## Cài đặt nhanh

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

Database SQLite mặc định nằm tại `database/database.sqlite`.

## Tài khoản demo

Sau khi chạy seed:

- Admin: `admin@example.com` / `password`
- User: `test@example.com` / `password`

## Chạy test

```bash
vendor/bin/phpunit
```

## Tổng quan API

Tất cả endpoint API đều nằm dưới prefix `/api`.

### Public

- `POST /api/register`
- `POST /api/login`
- `GET /api/products`
- `GET /api/products/{id}`
- `GET /api/categories`
- `GET /api/categories/{id}`

### Cần đăng nhập

Sử dụng header:

```http
Authorization: Bearer <token>
```

Token được trả về từ endpoint `register` hoặc `login`.

- `POST /api/logout`
- `POST /api/cart/add`
- `GET /api/cart`
- `DELETE /api/cart/{product_id}`
- `POST /api/orders`
- `GET /api/orders`

### Chỉ dành cho admin

- `POST /api/products`
- `PUT /api/products/{id}`
- `DELETE /api/products/{id}`
- `PUT /api/orders/{id}/status`

## Ghi chú

- Phần web storefront vẫn dùng giỏ hàng theo session riêng.
- Phần API dùng token auth theo từng user và giỏ hàng được lưu qua cache.
- `ProductSeeder` lấy dữ liệu từ `https://fakestoreapi.com/products`. Nếu API bên ngoài lỗi, bước seed vẫn tiếp tục nhưng sẽ không có sản phẩm import thêm.
- `CurrencyService` sẽ dùng tỷ giá VND mặc định nếu API tỷ giá không phản hồi.
