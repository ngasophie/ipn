<p align="center"><img src="https://admin.giaohangtietkiem.vn/img/logo_57.png"></p>

## Kiến trúc HMVC

>[Giới thiệu kiến trúc HMVC và cách triển khai](hmvc.md)

## List thư viện

Trước khi sử dụng bộ core này bạn cần biết project sử dụng những gì.

- [Laravel 10](https://laravel.com/docs/10.x).
- Redis
- [Supervisor](https://laravel.com/docs/10.x/queues#supervisor-configuration)

## Yêu cầu hệ thống

- PHP >= 8.1
- Node >= 15
- Install extension php8.1-xml php8.1-zip php8.1-gd php8.1-iconv

## Hướng dẫn cài đặt

1. Clone project
2. Copy .env.example -> .env, sửa lại config
3. Run `composer install`
4. Run `npm install`
5. Run `npm run prepare`
6. Để chạy project sau khi cài đặt xong các bước trên:
   1. Với Linux Run `npm start`
   2. Với Windows Run `npm run start2`

## Tạo Controller, Service, Repository và Model

1. Run `php artisan make:src Foo`
2. Chú ý: 
   1. Không nên thêm `s/es`
   2. Tên bảng đặc biệt thì cần sửa thêm trong Model
   3. Không gọi Repo trong Repo
   4. Không inject Service trong __construct của Service khác
3. Mindset:
   1. Services = Business Logic stuff
   2. Repositories = Database related stuff
   3. Controllers interact with Services.
   4. Services interact with Repositories.
   5. Repositories interact with a Model and its relational Models if necessary (one-to-many, many-to-many, etc).
   6. Repositories should not access other Repositories, that kind of logic should be done in a Service.

## Gitflow
1. https://gdrives.ghtk.co/apps/onlyoffice/s/rrtzCZSx2sSTbzn?fileId=4900630
2. Các branch muốn release cần tạo [Merge Request](https://git.ghtk.vn/erp-hrm1/hrm-api/-/merge_requests)

## Code rules

Bộ source code có dùng lib linter để check code validate. Và được build vào git hooks bằng [husky](https://github.com/typicode/husky)
1. PHP https://github.com/FriendsOfPHP/PHP-CS-Fixer
2. Commit-msg https://github.com/marionebl/commitlint
>Ví dụ: `build: web-123`

## Check quyền
Project dùng thư viện https://github.com/spatie/laravel-permission
1. Các permissions (quyền) được gán vào role(s)
2. Các roles được gán vào các users. Không gán trực tiếp permission vào user khó control sau này
3. Để check có quyền hay không nên code ngay đầu controller function
```php
Auth::user()->canPer('foo')
```
4. Migrate từ ACL của project cũ: nên tạo tên role từ tên group (ở bảng group), vào tạo file seeder nhằm tạo permission và gán role cho các user thuộc group (role vừa tạo)

## API Documentation
Tài liệu sẽ được gen qua Swagger OpenApi
1. Cách viết [Example](https://github.com/DarkaOnLine/L5-Swagger/wiki/Examples)
2. Truy cập link `/api/documentation` để đọc API list

## Code convention review checklist
- [ ] Các con số đều vô nghĩa trong view code => cần tạo const hoặc mô tả bằng comment
- [ ] Controller
    - [ ] Không viết logic xử lý ở controller
    - [ ] Có đủ swagger và chạy được
    - [ ] Response cần dùng theo 2 function helper là `response_success` và `response_error`
    - [ ] Validate từ 4 params trở lên cần viết riêng ra `FormRequest`
    - [ ] Check quyền dùng function `canPer` để sau validate và trước try catch
    - [ ] Không đặt tên function quá chung chung như `index, create, update`
- [ ] Service
    - [ ] Không inject service khác vào `__construct`
    - [ ] Không viết logic thuộc phạm vi của service khác. Ví dụ: các thông tin liên quan đến user phải viết ở UserService, thông tin địa danh phải viết ở LocationService ...
    - [ ] Thực hiện nguyên lý `SOLID`: 1 function chỉ thực hiện 1 chức năng, tái sử dụng function
    - [ ] Hạn chế tối đa query trong for và dùng function relation của model: with, load khi trong for
    - [ ] Hạn chế sử dụng `DB::transaction` nếu không cần tính toàn vẹn data
- [ ] Repository
    - [ ] 1 Repo chỉ inject duy nhất 1 model
    - [ ] Tạo nhiều Repo nếu bảng đó có ở nhiều cụm DB (master-slave)
    - [ ] Không gọi Repo khác
    - [ ] Hạn chế `select *`
    - [ ] Where like cần bỏ % ở đầu
    - [ ] 1 func chỉ thực hiện 1 chức năng, không where động
    - [ ] Không query raw => cần check kĩ input đầu vào
    - [ ] Khi query không đặt alias trùng trên bảng, cột, keyword database sẵn có
- [ ] Model
    - [ ] Không viết function trong Model
    - [ ] Các biến const cần có sắp xếp a-z
    - [ ] Các cột ở fillable cần được sắp xếp a-z
    - [ ] Hạn chế khai báo connection ở Model
- [ ] Job
    - [ ] Data truyền vào job cần ở dạng đơn giản nhất: dạng số (ID), dạng array, tránh truyền cả Model vào
    - [ ] Không viết logic ở job => viết ở service
    - [ ] Description cần mô tả rõ ràng, có thể viết tiếng việt
    - [ ] Hạn chế xử lý job quá lớn mà hãy tách nhỏ thành các job nhỏ hơn
- [ ] Api
    - [ ] Các method theo dạng chuẩn RESTFul API: GET (lấy data), POST(tạo data mới), PUT(update), DELETE(xóa)
    - [ ] Các Api lấy dữ liệu nhạy cảm cần có phân quyền, rate-limit
- [ ] Permission
    - [ ] Mô hình phân quyền `RBAC: users <=> roles <=> permission`: Không phân quyền trực tiếp user cho 1 permission nào
    - [ ] Đặt tên role theo nguyên tắc `ten-group-team.cap-bac`. Ví dụ: `hrm-team.leader`, `hrm-team.staff`
    - [ ] Đặt tên permission theo nguyên tắc `nhom-quyen.hanh-dong`. Ví dụ: `dependant.listing`, `dependant.update-status`
