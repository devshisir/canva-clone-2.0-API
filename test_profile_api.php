<?php

/**
 * Simple test script for Profile Image API
 * 
 * This script demonstrates how to test the profile image functionality
 * Run this with: php test_profile_api.php
 */

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Storage;

// Test configuration
$baseUrl = 'http://localhost:8000/api';
$testEmail = 'test@example.com';
$testPassword = 'password123';

echo "=== Profile Image API Test ===\n\n";

// Function to make HTTP requests
function makeRequest($url, $method = 'GET', $data = null, $headers = []) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    if ($data) {
        if ($method === 'POST' && is_array($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        } else {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            $headers[] = 'Content-Type: application/json';
        }
    }
    
    if ($headers) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'status' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

// Test 1: Check if routes are accessible
echo "1. Testing route accessibility...\n";
$response = makeRequest($baseUrl . '/profile');
echo "Profile route status: " . $response['status'] . "\n";
if ($response['status'] === 401) {
    echo "✓ Route requires authentication (expected)\n\n";
} else {
    echo "✗ Unexpected response\n\n";
}

// Test 2: Check storage configuration
echo "2. Testing storage configuration...\n";
if (file_exists('storage/app/public')) {
    echo "✓ Storage public directory exists\n";
} else {
    echo "✗ Storage public directory missing\n";
}

if (is_link('public/storage')) {
    echo "✓ Storage symlink exists\n";
} else {
    echo "✗ Storage symlink missing (run: php artisan storage:link)\n";
}

// Test 3: Check if profile_images directory can be created
echo "\n3. Testing directory creation...\n";
$profileImagesPath = 'storage/app/public/profile_images';
if (!file_exists($profileImagesPath)) {
    if (mkdir($profileImagesPath, 0755, true)) {
        echo "✓ Profile images directory created\n";
    } else {
        echo "✗ Failed to create profile images directory\n";
    }
} else {
    echo "✓ Profile images directory already exists\n";
}

// Test 4: Check file permissions
echo "\n4. Testing file permissions...\n";
if (is_writable('storage/app/public')) {
    echo "✓ Storage directory is writable\n";
} else {
    echo "✗ Storage directory is not writable\n";
}

echo "\n=== Test Summary ===\n";
echo "Profile Image API endpoints are ready for testing!\n\n";

echo "Available endpoints:\n";
echo "- GET    /api/profile (Get user profile)\n";
echo "- PUT    /api/profile (Update profile info)\n";
echo "- POST   /api/profile/upload-image (Upload profile image)\n";
echo "- DELETE /api/profile/delete-image (Delete profile image)\n\n";

echo "To test with Postman:\n";
echo "1. First login to get JWT token: POST /api/login\n";
echo "2. Use the token in Authorization header: Bearer YOUR_TOKEN\n";
echo "3. Test the profile endpoints\n\n";

echo "Example curl commands:\n";
echo "# Get profile\n";
echo "curl -H \"Authorization: Bearer YOUR_TOKEN\" {$baseUrl}/profile\n\n";

echo "# Upload image\n";
echo "curl -H \"Authorization: Bearer YOUR_TOKEN\" \\\n";
echo "     -F \"profile_image=@/path/to/image.jpg\" \\\n";
echo "     {$baseUrl}/profile/upload-image\n\n";

echo "Test completed!\n";