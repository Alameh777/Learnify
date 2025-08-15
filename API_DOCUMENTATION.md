# Student Portal API Documentation

## Base URL
`http://localhost:8000/api`

## Authentication

### Register Student
- **POST** `/auth/register`
- **Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890"
}
```

### Login
- **POST** `/auth/login`
- **Body:**
```json
{
    "username": "student_abc123",
    "password": "password123"
}
```

- **Response:**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "John Doe",
    "username": "student_abc123",
    "role": "Student"
  },
  "token": "<sanctum_token>",
  "token_type": "Bearer"
}
```

### Logout
- **POST** `/auth/logout`
- **Headers:** `Authorization: Bearer {token}`

### Update Password (Authenticated)
- **POST** `/auth/update-password`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
  "current_password": "oldpassword",
  "new_password": "newpassword"
}
```

## Dashboard

### Admin Dashboard
- **GET** `/dashboard/admin`
- **Headers:** `Authorization: Bearer {token}`

### Student Dashboard
- **GET** `/dashboard/student/{studentId}`
- **Headers:** `Authorization: Bearer {token}`

## Courses

### Get All Courses
- **GET** `/courses`
- **Headers:** `Authorization: Bearer {token}`

### Create Course
- **POST** `/courses`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "CName": "Introduction to Programming",
    "description": "Learn the basics of programming"
}
```

### Get Course Details
- **GET** `/courses/{id}`
- **Headers:** `Authorization: Bearer {token}`

### Update Course
- **PUT** `/courses/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "CName": "Updated Course Name",
    "description": "Updated description"
}
```

### Delete Course
- **DELETE** `/courses/{id}`
- **Headers:** `Authorization: Bearer {token}`

### Assign Students to Course
- **POST** `/courses/{courseId}/assign-students`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "student_ids": [1, 2, 3]
}
```

## Course Sessions

### Get Course Sessions
- **GET** `/courses/{courseId}/sessions`
- **Headers:** `Authorization: Bearer {token}`

### Upload Session
- **POST** `/sessions`
- **Headers:** `Authorization: Bearer {token}`
- **Body:** `multipart/form-data`
```json
{
    "course_id": 1,
    "title": "Introduction Video",
    "file": "video.mp4"
}
```

### Get Session Details
- **GET** `/sessions/{id}`
- **Headers:** `Authorization: Bearer {token}`

### Update Session
- **PUT** `/sessions/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Body:** `multipart/form-data`
```json
{
    "title": "Updated Title",
    "file": "new_video.mp4"
}
```

### Delete Session
- **DELETE** `/sessions/{id}`
- **Headers:** `Authorization: Bearer {token}`

## Students

### Get All Students
- **GET** `/students`
- **Headers:** `Authorization: Bearer {token}`

### Get Student Details
- **GET** `/students/{id}`
- **Headers:** `Authorization: Bearer {token}`

### Update Student
- **PUT** `/students/{id}`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "name": "Updated Name",
    "Semail": "updated@email.com",
    "PhoneNB": "9876543210"
}
```

### Student Dashboard
- **GET** `/students/{studentId}/dashboard`
- **Headers:** `Authorization: Bearer {token}`

## Profile Management

### Get Profile
- **GET** `/profile/{studentId}`
- **Headers:** `Authorization: Bearer {token}`

### Update Profile
- **PUT** `/profile/{studentId}`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "name": "New Name",
    "email": "newemail@example.com",
    "phone": "1234567890"
}
```

### Update Password
- **POST** `/profile/{studentId}/password`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "current_password": "oldpassword",
    "new_password": "newpassword",
    "new_password_confirmation": "newpassword"
}
```

## Enrollments

### Get All Enrollments
- **GET** `/enrollments`
- **Headers:** `Authorization: Bearer {token}`

### Enroll Student
- **POST** `/enrollments`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "course_id": 1,
    "user_id": 1
}
```

### Remove Enrollment
- **DELETE** `/enrollments/{id}`
- **Headers:** `Authorization: Bearer {token}`

### Bulk Enroll Students
- **POST** `/courses/{courseId}/bulk-enroll`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "user_ids": [1, 2, 3, 4, 5]
}
```

## Admin Routes (Admin Role Required)

### Get All Users
- **GET** `/users`
- **Headers:** `Authorization: Bearer {token}`

### Create Admin User
- **POST** `/users/admin`
- **Headers:** `Authorization: Bearer {token}`
- **Body:**
```json
{
    "name": "Admin User",
    "username": "admin",
    "password": "adminpassword"
}
```

### Reset User Password
- **POST** `/users/{id}/reset-password`
- **Headers:** `Authorization: Bearer {token}`

### Get User Statistics
- **GET** `/users/statistics`
- **Headers:** `Authorization: Bearer {token}`

## Test Route

### API Health Check
- **GET** `/test`
- **Response:**
```json
{
    "message": "API is working!"
}
```

## Error Responses

### Validation Error (422)
```json
{
    "errors": {
        "field_name": ["The field name field is required."]
    }
}
```

### Unauthorized (401)
```json
{
    "message": "Unauthorized"
}
```

### Forbidden (403)
```json
{
    "message": "Access denied. Insufficient permissions."
}
```

### Not Found (404)
```json
{
    "message": "Resource not found"
}
```

## Notes

1. All protected routes require authentication via Bearer token
2. Admin routes require the user to have "Admin" role
3. File uploads for sessions support: mp4, avi, mov, pdf, doc, docx (max 10MB)
4. Passwords are automatically generated for new students
5. Authentication uses Laravel Sanctum personal access tokens. Include `Authorization: Bearer {token}` for protected routes.
