# Toàn Bộ Kiến Thức Cốt Lõi Laravel 12 (Dành Cho Lập Trình Viên Backend / Java Developer)

Tài liệu này tổng hợp toàn bộ các kiến thức nền tảng và nâng cao của **Laravel 12** mới nhất, tập trung vào kiến trúc Backend, cơ sở dữ liệu và so sánh tương đương với **Java Spring Boot**.

---

## 1. Cấu trúc Khởi chạy Hệ thống (Application Bootstrap)
Trong Laravel 11 và 12, cấu trúc tệp cấu hình đã được đơn giản hóa tối đa. 
*   **Điểm khởi chạy:** Hầu hết các cấu hình như Định tuyến (Routing), Middleware và Xử lý lỗi ngoại lệ (Exceptions) đều được khai báo tập trung trong tệp `bootstrap/app.php`.
*   **Java Spring Boot tương đương:** File này đóng vai trò giống như một cấu hình tổng hợp của `@SpringBootApplication` và các cấu hình bảo mật/web filter (`WebSecurityConfigurerAdapter` / `WebMvcConfigurer`).

```php
// Cấu trúc khởi tạo trong bootstrap/app.php (Laravel 12)
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up', // Endpoint check health tự động (giống Spring Boot Actuator /health)
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Cấu hình Global Middlewares (như CSRF, Session, CORS) ở đây
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Cấu hình Global Exception Handler (như @ControllerAdvice) ở đây
    })->create();
```

---

## 2. Định tuyến (Routing) & Middleware
Hệ thống định tuyến của Laravel ánh xạ các HTTP URI tới các hàm xử lý tương ứng.

### Route Model Binding (Ràng buộc Model tự động)
Laravel tự động truy vấn bản ghi từ Database dựa trên tham số truyền vào URI.
```php
// Route định nghĩa:
Route::get('/products/{product}', [ProductController::class, 'show']);

// Trong ProductController:
public function show(Product $product) {
    // Laravel tự động hiểu tham số {product} trên URL là ID sản phẩm.
    // Nó tự động chạy câu lệnh Product::findOrFail($id) dưới nền và tiêm trực tiếp vào hàm.
    // Nếu không tìm thấy sản phẩm, nó tự trả về lỗi 404 (Không cần tự viết code kiểm tra null).
    return view('products.show', compact('product'));
}
```
*   **Java Spring Boot tương đương:** Tương đương việc sử dụng một custom `HandlerMethodArgumentResolver` để tự động query DB dựa trên `@PathVariable`.

### Middleware (Bộ lọc Request)
*   **Định nghĩa:** Middleware chạy trước hoặc sau khi request đi vào Controller (dùng để Auth, Log, CORS...).
*   **Java Spring Boot tương đương:** Tương đương với **Servlet Filters** hoặc **Spring Interceptors**.

---

## 3. Dependency Injection & Service Container
Laravel sở hữu một **IoC Container (Service Container)** cực kỳ mạnh mẽ để quản lý các phụ thuộc (Dependencies).

### Cơ chế tự động phân giải (Auto-wiring)
Nếu bạn khai báo kiểu dữ liệu (Type-hint) của một Dependency trong hàm constructor của Controller, Service Container của Laravel sẽ tự động tạo instance của class đó và truyền vào.
```php
namespace App\Http\Controllers;

use App\Services\PaymentService;

class OrderController extends Controller {
    // Laravel tự động tiêm PaymentService vào đây (Auto-wiring giống như @Autowired)
    public function __construct(private PaymentService $paymentService) {}
}
```

### Binding Interface sang Concrete Class
Tương tự Spring Boot khi bạn `@Autowired` một `Interface` và Spring tìm đến class `@Service` thực thi nó:
```php
// Trong App\Providers\AppServiceProvider.php
public function register(): void {
    // Khi một class yêu cầu PaymentGatewayInterface, tự động cung cấp StripePaymentGateway
    $this->app->bind(PaymentGatewayInterface::class, StripePaymentGateway::class);
}
```

---

## 4. Eloquent ORM (Object-Relational Mapping)
Eloquent là ORM mặc định của Laravel, hoạt động theo mô hình **Active Record** (Thực thể tự quản lý hành vi và dữ liệu).

### Các câu lệnh truy vấn thông dụng (Query Builder)
```php
// Lấy tất cả bản ghi
$products = Product::all(); 

// Tìm theo khóa chính (Trực tiếp ném lỗi 404 nếu không tìm thấy)
$product = Product::findOrFail($id); 

// Thêm mới dữ liệu (Chỉ lưu các trường khai báo trong $fillable)
Product::create(['name' => 'Mouse', 'price' => 25.0]); 

// Cập nhật dữ liệu
$product->update(['price' => 30.0]);

// Xóa bản ghi
$product->delete();
```

### Các mối quan hệ (Relationships)
Không cần viết các annotation phức tạp như `@OneToMany` hay `@ManyToMany` cùng cấu hình Cascade phiền phức. Eloquent định nghĩa quan hệ bằng các hàm PHP:

#### 1. Quan hệ Một - Nhiều (One-to-Many)
```php
// Trong Model Category.php (Một Danh mục có Nhiều Sản phẩm)
public function products() {
    return $this->hasMany(Product::class);
}

// Cách lấy dữ liệu (Lazy loading):
$category = Category::find(1);
$products = $category->products; // Tự động lấy danh sách sản phẩm liên quan
```

#### 2. Quan hệ Nhiều - Một (Belongs To)
```php
// Trong Model Product.php (Sản phẩm thuộc về một Danh mục)
public function category() {
    return $this->belongsTo(Category::class);
}
```

#### 3. Eager Loading (Tránh lỗi truy vấn N+1)
Trong JPA/Hibernate, bạn dùng `JOIN FETCH` để tránh lỗi N+1. Trong Laravel, bạn dùng hàm `with()`:
```php
// Lấy toàn bộ sản phẩm và load kèm danh mục của chúng chỉ bằng 2 câu SQL thay vì N+1 câu.
$products = Product::with('category')->get(); 
```

---

## 5. Form Requests & Validation (Kiểm tra dữ liệu đầu vào)
Laravel cung cấp lớp Request chuyên biệt để chứa logic validate dữ liệu trước khi đi vào Controller.

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest {
    public function authorize(): bool {
        return true; // Cho phép mọi user thực hiện request này (hoặc viết logic phân quyền)
    }

    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
```
*   **Java Spring Boot tương đương:** Thay thế cho việc viết các annotation `@NotNull`, `@Size`, `@Pattern` trực tiếp lên lớp DTO, giúp Controller hoàn toàn sạch sẽ.

---

## 6. Di cư CSDL (Migrations) & Seeders
*   **Migrations:** Đóng vai trò kiểm soát phiên bản (Version Control) cho CSDL của bạn. Bạn viết các định nghĩa bảng bằng code PHP và Laravel sẽ tự động dịch ra SQL tương ứng với từng hệ quản trị CSDL (SQLite, MySQL, PostgreSQL).
*   **Seeders & Factories:** Giúp sinh dữ liệu giả (Dummy Data) cực nhanh để chạy test hoặc phát triển dự án.
    ```php
    // Chạy trong Terminal để tạo dữ liệu giả dựa trên Model Factory
    Product::factory()->count(50)->create();
    ```

---

## 7. Xử lý Lỗi & Exception Handling
Laravel xử lý tất cả Exception tại trung tâm bằng cấu hình trong `bootstrap/app.php` (tương đương lớp `@ControllerAdvice` / `@ExceptionHandler` trong Spring Boot).

Bạn có thể tự tạo custom Exception:
```php
namespace App\Exceptions;

use Exception;

class OutOfStockException extends Exception {
    public function report() {
        // Tự động log lỗi này ra file log hệ thống
    }

    public function render($request) {
        // Tự động định dạng lại response lỗi trả về client (ví dụ trả JSON)
        return response()->json(['message' => 'Sản phẩm đã hết hàng!'], 400);
    }
}
```

---

## 8. Bảng Đối Chiếu Khái Niệm Nhanh (Laravel 12 vs. Spring Boot)

| Tính năng | PHP (Laravel 12) | Java (Spring Boot) |
| :--- | :--- | :--- |
| **Quản lý Package** | Composer (`composer.json`) | Maven (`pom.xml`) / Gradle |
| **Định tuyến chính** | [web.php](file:///e:/php/laravel-crud/routes/web.php) & [api.php](file:///e:/php/laravel-crud/routes/api.php) | `@RestController` / `@RequestMapping` |
| **Bảo mật / Xác thực** | Laravel Sanctum / Passport | Spring Security |
| **Giao diện mẫu** | Blade Templates (`.blade.php`) | Thymeleaf Templates |
| **ORM Framework** | Eloquent ORM | Hibernate / Spring Data JPA |
| **Chạy Script DB** | `php artisan migrate` | Flyway / Liquibase |
| **Kiểm thử** | PHPUnit / Pest | JUnit / Mockito |
| **Command Line Tool** | Artisan CLI (`php artisan ...`) | Spring Boot CLI / Maven wrapper |
