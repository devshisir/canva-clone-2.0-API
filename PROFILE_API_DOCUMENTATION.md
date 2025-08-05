# Profile Image Management API Documentation

This document provides comprehensive information about the profile image management endpoints in the Canva Clone API.

## Overview

The profile image management system allows authenticated users to:
- Upload profile images
- Update existing profile images
- View their profile with avatar URL
- Update profile information
- Delete profile images

All profile images are stored using Laravel's storage system with the `public` disk, making them accessible via web URLs.

## Authentication

All profile endpoints require JWT authentication. Include the JWT token in the Authorization header:

```
Authorization: Bearer YOUR_JWT_TOKEN
```

## Endpoints

### 1. Get User Profile

**GET** `/api/profile`

Retrieves the authenticated user's profile information including avatar URL.

#### Response

**Success (200)**
```json
{
    "success": true,
    "message": "Profile retrieved successfully",
    "data": {
        "id": "9d2e8f1a-b3c4-4d5e-8f9a-1b2c3d4e5f6g",
        "name": "John Doe",
        "email": "john@example.com",
        "avatar_url": "http://localhost:8000/storage/profile_images/user_123_1640995200_abc123def.jpg",
        "avatar_path": "profile_images/user_123_1640995200_abc123def.jpg",
        "email_verified_at": "2024-01-01T12:00:00.000000Z",
        "created_at": "2024-01-01T10:00:00.000000Z",
        "updated_at": "2024-01-01T14:30:00.000000Z"
    }
}
```

### 2. Upload Profile Image

**POST** `/api/profile/upload-image`

Uploads or updates the user's profile image.

#### Request

**Content-Type:** `multipart/form-data`

**Body Parameters:**
- `profile_image` (file, required): Image file to upload

#### Validation Rules

- **Required:** Yes
- **Type:** Image file
- **Formats:** jpeg, png, jpg, gif, webp
- **Max Size:** 2MB (2048KB)
- **Dimensions:** 
  - Minimum: 100x100 pixels
  - Maximum: 2000x2000 pixels

#### Response

**Success (200)**
```json
{
    "success": true,
    "message": "Profile image uploaded successfully",
    "data": {
        "avatar_url": "http://localhost:8000/storage/profile_images/user_123_1640995200_abc123def.jpg",
        "avatar_path": "profile_images/user_123_1640995200_abc123def.jpg"
    }
}
```

**Validation Error (422)**
```json
{
    "success": false,
    "message": "Validation errors",
    "errors": {
        "profile_image": [
            "The image dimensions must be between 100x100 and 2000x2000 pixels."
        ]
    }
}
```

**Server Error (500)**
```json
{
    "success": false,
    "message": "Failed to upload profile image",
    "error": "Error details here"
}
```

### 3. Update Profile Information

**PUT** `/api/profile`

Updates the user's profile information (name and/or email).

#### Request

**Content-Type:** `application/json`

**Body Parameters:**
- `name` (string, optional): User's full name (max 255 characters)
- `email` (string, optional): User's email address (must be unique)

#### Example Request Body
```json
{
    "name": "John Smith",
    "email": "johnsmith@example.com"
}
```

#### Response

**Success (200)**
```json
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {
        "id": "9d2e8f1a-b3c4-4d5e-8f9a-1b2c3d4e5f6g",
        "name": "John Smith",
        "email": "johnsmith@example.com",
        "avatar_url": "http://localhost:8000/storage/profile_images/user_123_1640995200_abc123def.jpg",
        "avatar_path": "profile_images/user_123_1640995200_abc123def.jpg",
        "email_verified_at": null,
        "created_at": "2024-01-01T10:00:00.000000Z",
        "updated_at": "2024-01-01T15:00:00.000000Z"
    }
}
```

**Note:** If the email is changed, `email_verified_at` will be reset to `null` and the user will need to verify their new email address.

### 4. Delete Profile Image

**DELETE** `/api/profile/delete-image`

Deletes the user's current profile image.

#### Response

**Success (200)**
```json
{
    "success": true,
    "message": "Profile image deleted successfully"
}
```

**No Image Error (400)**
```json
{
    "success": false,
    "message": "No profile image to delete"
}
```

**Server Error (500)**
```json
{
    "success": false,
    "message": "Failed to delete profile image",
    "error": "Error details here"
}
```

## Testing with Postman

### Setup Environment Variables

Create these environment variables in Postman:
- `base_url`: `http://localhost:8000`
- `jwt_token`: Your JWT token from login

### 1. Get Profile

```
GET {{base_url}}/api/profile
Headers:
  Authorization: Bearer {{jwt_token}}
  Accept: application/json
```

### 2. Upload Profile Image

```
POST {{base_url}}/api/profile/upload-image
Headers:
  Authorization: Bearer {{jwt_token}}
  Accept: application/json
Body (form-data):
  profile_image: [Select image file]
```

### 3. Update Profile

```
PUT {{base_url}}/api/profile
Headers:
  Authorization: Bearer {{jwt_token}}
  Content-Type: application/json
  Accept: application/json
Body (raw JSON):
{
    "name": "Updated Name",
    "email": "updated@example.com"
}
```

### 4. Delete Profile Image

```
DELETE {{base_url}}/api/profile/delete-image
Headers:
  Authorization: Bearer {{jwt_token}}
  Accept: application/json
```

## File Storage Details

### Storage Configuration

- **Disk:** `public` (Laravel storage)
- **Directory:** `storage/app/public/profile_images/`
- **Web Access:** `http://your-domain/storage/profile_images/`
- **Naming Convention:** `{user_id}_{timestamp}_{random_string}.{extension}`

### File Management

- **Automatic Cleanup:** Old profile images are automatically deleted when new ones are uploaded
- **Directory Creation:** The `profile_images` directory is created automatically if it doesn't exist
- **Unique Filenames:** Each uploaded file gets a unique name to prevent conflicts

## Security Features

1. **Authentication Required:** All endpoints require valid JWT token
2. **File Validation:** Strict validation on file type, size, and dimensions
3. **Unique Filenames:** Prevents file conflicts and unauthorized access
4. **Automatic Cleanup:** Old files are removed to prevent storage bloat
5. **Path Sanitization:** File paths are properly sanitized and validated

## Error Handling

The API provides comprehensive error handling with appropriate HTTP status codes:

- **200:** Success
- **400:** Bad Request (e.g., no image to delete)
- **401:** Unauthorized (invalid or missing JWT token)
- **422:** Validation Error (invalid file or data)
- **500:** Server Error (unexpected errors)

## Storage Requirements

Ensure the following for proper functionality:

1. **Storage Link:** Run `php artisan storage:link` to create the symbolic link
2. **Directory Permissions:** Ensure `storage/app/public` is writable
3. **Web Server:** Configure web server to serve files from `public/storage`

## Best Practices

1. **Image Optimization:** Consider implementing image resizing/optimization for better performance
2. **CDN Integration:** For production, consider using a CDN for image delivery
3. **Backup Strategy:** Implement backup for uploaded images
4. **Rate Limiting:** Consider implementing rate limiting for upload endpoints
5. **Virus Scanning:** For production, consider implementing virus scanning for uploaded files