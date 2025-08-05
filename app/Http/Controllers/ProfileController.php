<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileImageUploadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Ensure the profile images directory exists.
     *
     * @return void
     */
    private function ensureProfileImagesDirectoryExists()
    {
        $directory = 'profile_images';
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }
    }

    /**
     * Generate a unique filename for profile image.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @param  int  $userId
     * @return string
     */
    private function generateUniqueFilename($file, $userId)
    {
        $extension = $file->getClientOriginalExtension();
        return 'profile_images/' . $userId . '_' . time() . '_' . Str::random(10) . '.' . $extension;
    }
    /**
     * Upload or update user profile image.
     *
     * @param  \App\Http\Requests\ProfileImageUploadRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadProfileImage(ProfileImageUploadRequest $request)
    {

        try {
            $user = auth()->user();
            
            // Ensure directory exists
            $this->ensureProfileImagesDirectoryExists();
            
            // Delete old profile image if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Generate unique filename and store the file
            $file = $request->file('profile_image');
            $filename = $this->generateUniqueFilename($file, $user->id);
            $path = $file->storeAs('', $filename, 'public');
            
            // Update user avatar path
            $user->update([
                'avatar' => $path
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile image uploaded successfully',
                'data' => [
                    'avatar_url' => $user->avatar_url,
                    'avatar_path' => $user->avatar
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload profile image',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user profile with avatar.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile()
    {
        try {
            $user = auth()->user();

            return response()->json([
                'success' => true,
                'message' => 'Profile retrieved successfully',
                'data' => $user->getProfileData()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = auth()->user();
            
            // Update only provided fields
            $updateData = [];
            if ($request->has('name')) {
                $updateData['name'] = $request->name;
            }
            if ($request->has('email')) {
                $updateData['email'] = $request->email;
                // Reset email verification if email is changed
                $updateData['email_verified_at'] = null;
            }

            $user->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => $user->fresh()->getProfileData()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user profile image.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteProfileImage()
    {
        try {
            $user = auth()->user();
            
            if (!$user->avatar) {
                return response()->json([
                    'success' => false,
                    'message' => 'No profile image to delete'
                ], 400);
            }

            // Delete file from storage
            if (Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Update user avatar to null
            $user->update([
                'avatar' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile image deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete profile image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}