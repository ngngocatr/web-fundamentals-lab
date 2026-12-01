# Web Fundamentals Lab

Lab web đơn giản cho người mới học HTML, HTTP, PHP và cookie.

## Chạy bằng Docker

```bash
docker compose up --build
```

Mở http://localhost:8080

## Luồng thử nhanh

1. Register tài khoản.
2. Login.
3. Mở DevTools và xem cookie session.
4. Vào HTTP Lab.
5. Gửi các method GET, POST, PUT, PATCH, DELETE.
6. Logout rồi gọi lại endpoint `profile` để thấy response 401.

Đây là bản đầu của lab. Endpoint chỉ phục vụ quan sát request/response nội bộ, không phải proxy tới URL bên ngoài.
