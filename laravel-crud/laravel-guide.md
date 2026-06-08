# Hướng Dẫn Từng Bước Học & Phát Triển Laravel Cho Java Spring Developer

Tài liệu này được thiết kế riêng cho bạn - một lập trình viên có nền tảng **Java Spring Boot** chuyển sang làm **PHP Laravel**. Các kiến thức dưới đây sẽ được bắc cầu (mapping) từ Spring sang Laravel để bạn có thể tiếp thu nhanh nhất.

---

## 1. Các bước khởi tạo & cấu hình dự án từ đầu

### Bước 1: Khởi tạo dự án
Trong Java Spring, bạn sử dụng *Spring Initializr*. Trong PHP, ta sử dụng **Composer** (tương đương Maven/Gradle):
```bash
# Tạo một project Laravel mới từ template mẫu
composer create-project laravel/laravel laravel-crud
```

### Bước 2: Cấu hình môi trường (`.env`)
File `.env` nằm ở thư mục gốc của project, tương đương với file `application.properties` hoặc `application.yml` trong Spring Boot.
*   **Database (SQLite mặc định ở Laravel 11+)**:
    ```env
    DB_CONNECTION=sqlite
    # Laravel sẽ tự động tạo file database.sqlite trong thư mục database/
    ```
*   **Database (MySQL)**: Nếu muốn dùng MySQL, bạn sửa lại:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=ten_database
    DB_USERNAME=root
    DB_PASSWORD=mat_khau
    ```

### Bước 3: Tạo các thành phần nghiệp vụ (Artisan CLI)
Spring Boot thường yêu cầu bạn tự tạo các class thủ công. Laravel cung cấp bộ CLI cực kỳ mạnh mẽ tên là **Artisan** giúp sinh code mẫu (boilerplate code):
```bash
# Tạo Model kèm theo Migration (-m), Controller (-c), Resource RESTful (-r) và Request Validation (-R)
php artisan make:model Product -m -c -r -R

# Tạo Seeder để chèn dữ liệu mẫu
php artisan make:seeder ProductSeeder
```

### Bước 4: Chạy Migration (Tương đương Flyway/Liquibase)
```bash
# Tạo bảng trong DB dựa trên các file migration đã định nghĩa
php artisan migrate

# Chạy seeder để đổ dữ liệu mẫu
php artisan db:seed
```

---

## 2. Ý nghĩa và chức năng của các thư mục chính (Ánh xạ từ Java Spring)

| Thư mục trong Laravel | Vai trò / Chức năng | Khái niệm tương đương trong Spring Boot |
| :--- | :--- | :--- |
| **`app/Models/`** | Chứa các Eloquent Model class đại diện cho các bảng dữ liệu. | Các class `@Entity` (JPA/Hibernate) |
| **`app/Http/Controllers/`** | Điều hướng request, gọi Business Logic và trả về View hoặc JSON. | `@Controller` hoặc `@RestController` |
| **`app/Http/Requests/`** | Chứa logic Validation độc lập cho mỗi API/Form request. | Sử dụng `@Valid`, `@NotNull`, `@Size` trên DTO |
| **`app/Providers/`** | Nơi đăng ký cấu hình hệ thống, IOC Container, Dependency Injection. | Các class `@Configuration` |
| **`bootstrap/`** | Chứa file cấu hình khởi động ứng dụng và cấu hình routing/middleware. | Các class cấu hình Main Bootstrapping |
| **`config/`** | Chứa toàn bộ các file PHP cấu hình tĩnh (app, database, mail, session...). | `application.yml` chia nhỏ |
| **`database/migrations/`** | Định nghĩa các câu lệnh tạo/sửa bảng DB (Version control cho Database). | SQL scripts của Flyway / Liquibase |
| **`database/seeders/`** | Chèn dữ liệu thử nghiệm hoặc dữ liệu hệ thống (như Admin account). | File `data.sql` chạy khi khởi động |
| **`resources/views/`** | Chứa giao diện Blade template (mã HTML mở rộng). | Thymeleaf / FreeMarker templates |
| **`routes/web.php`** | Định nghĩa danh sách các URL Route dành cho trình duyệt web thường. | `@RequestMapping` trả về giao diện HTML |
| **`routes/api.php`** | Định nghĩa danh sách các URL Route cho API (tự động thêm tiền tố `/api`). | `@RequestMapping` với `@ResponseBody` / JSON |
| **`vendor/`** | Chứa toàn bộ các thư viện bên thứ ba tải về qua Composer. | Thư mục `.m2/repository` (Maven) hoặc Gradle cache |
| **`.env`** | Lưu các biến cấu hình cục bộ nhạy cảm (DB, Mail key, APP_KEY...). | `application.properties` (local) |

---

## 3. Quy trình (Flow) khi code một chức năng mới trong Laravel

Khi nhận một task CRUD mới (ví dụ: Quản lý Khách hàng - `Customer`), đây là quy trình đi từ dưới lên trên (Bottom-Up) chuẩn Production:

```mermaid
graph TD
    A[1. Tạo Migration & Bảng DB] --> B[2. Định nghĩa Model & Quan hệ]
    B --> C[3. Tạo Request để Validate đầu vào]
    C --> D[4. Viết logic xử lý trong Controller]
    D --> E[5. Đăng ký Route]
    E --> F[6. Tạo Giao diện Blade / Trả JSON API]
```

### Bước 1: Thiết kế Database (Migration)
Mở file migration trong `database/migrations/` và định nghĩa cột:
```php
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('email')->unique();
    $table->string('phone');
    $table->timestamps(); // Sinh ra created_at và updated_at
});
```

### Bước 2: Thiết lập Model (`app/Models/Customer.php`)
Khai báo `$fillable` để cho phép ghi đè dữ liệu nhanh (Mass Assignment):
```php
protected $fillable = ['email', 'phone'];
```

### Bước 3: Viết Validation (`app/Http/Requests/StoreCustomerRequest.php`)
```php
public function rules(): array {
    return [
        'email' => 'required|email|unique:customers,email',
        'phone' => 'required|numeric|min:10',
    ];
}
```

### Bước 4: Viết Controller xử lý (`app/Http/Controllers/CustomerController.php`)
```php
public function store(StoreCustomerRequest $request) {
    // Chỉ lấy dữ liệu đã được validate an toàn (tương đương DTO đã được kiểm tra hợp lệ)
    $validated = $request->validated();
    
    // Tự động INSERT INTO ...
    Customer::create($validated); 
    
    return redirect()->route('customers.index')->with('success', 'Thành công!');
}
```

### Bước 5: Đăng ký Route (`routes/web.php` hoặc `routes/api.php`)
```php
Route::resource('customers', CustomerController::class);
```

---

## 4. Cách chạy dự án

1.  Mở Terminal tại thư mục dự án và chạy:
    ```bash
    php artisan serve
    ```
2.  Truy cập vào địa chỉ mặc định: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 5. Hướng dẫn Test API chuyên nghiệp

Nếu bạn xây dựng Laravel làm Backend API (trả về JSON chứ không dùng giao diện Blade), bạn có thể test các API này bằng **Postman**, **Thunder Client (VS Code)** hoặc **cURL**.

### Quy tắc định tuyến API trong Laravel:
Mọi route khai báo trong file [routes/api.php](file:///e:/php/laravel-crud/routes/api.php) sẽ tự động được hệ thống thêm tiền tố `/api`. 
*Ví dụ: Route `Route::get('/users', ...)` trong file `api.php` sẽ có URL đầy đủ là `http://127.0.0.1:8000/api/users`.*

### Cách cấu hình Header khi Test API (RẤT QUAN TRỌNG):
Để Laravel nhận diện đây là một request API và trả về thông tin lỗi dạng JSON thay vì chuyển hướng trang (Redirect) hoặc trả về HTML lỗi, bạn **BẮT BUỘC** phải thêm Header sau trong phần mềm test (Postman):
*   **Key**: `Accept`
*   **Value**: `application/json`

### Ví dụ Test các Method chính:

#### 1. API Lấy danh sách (GET) kèm Tìm kiếm & Phân trang:
*   **URL**: `http://127.0.0.1:8000/api/products?search=Dell&page=1`
*   **Method**: `GET`
*   **Headers**: `Accept: application/json`

#### 2. API Tạo mới sản phẩm (POST):
*   **URL**: `http://127.0.0.1:8000/api/products`
*   **Method**: `POST`
*   **Headers**: 
    *   `Accept: application/json`
    *   `Content-Type: application/json`
*   **Body (JSON)**:
    ```json
    {
        "name": "Bàn phím cơ Leopold FC900R",
        "sku": "LEO-FC900R",
        "description": "Bàn phím cơ Leopold nhập khẩu chính hãng Hàn Quốc",
        "price": 3250000,
        "stock": 15
    }
    ```

#### 3. API Cập nhật sản phẩm (PUT / PATCH):
*   **URL**: `http://127.0.0.1:8000/api/products/1` (Thay 1 bằng ID sản phẩm cần sửa)
*   **Method**: `PUT`
*   **Headers**: 
    *   `Accept: application/json`
    *   `Content-Type: application/json`
*   **Body (JSON)**:
    ```json
    {
        "name": "Bàn phím cơ Leopold FC900R v2",
        "sku": "LEO-FC900R",
        "description": "Bản cập nhật v2",
        "price": 3400000,
        "stock": 10
    }
    ```

#### 4. API Xóa sản phẩm (DELETE):
*   **URL**: `http://127.0.0.1:8000/api/products/1`
*   **Method**: `DELETE`
*   **Headers**: `Accept: application/json`
