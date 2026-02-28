<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password; // أضف هذا السطر

class AuthController extends Controller
{
    public function login(Request $request)
{
    $request->validate([
        'id' => 'required|integer',
        'password' => 'required|string',
    ]);

    // محاولة المصادقة باستخدام Auth
    if (!Auth::attempt(['id' => $request->id, 'password' => $request->password])) {
        throw ValidationException::withMessages([
            'id' => ['بيانات الاعتماد هذه غير متطابقة مع سجلاتنا.'],
        ]);
    }

    // الحصول على المستخدم المصادق عليه
    $user = Auth::user();

    // التحقق إذا كان الحساب مفعل
    if (!$user->active) {
        // تسجيل الخروج إذا كان الحساب غير مفعل
        Auth::logout();
        
        return response()->json([
            'success' => false, 
            'message' => 'الحساب غير مفعل'
        ], 403);
    }

    // إنشاء token جديد
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'data' => [
            'user' => $user,
            'token' => $token
        ]
    ]);
}
   public function logout(Request $request)
{
    try {
        // حذف token الحالي
        $request->user()->currentAccessToken()->delete();
        
        // أو لحذف جميع tokens
        // $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء تسجيل الخروج',
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }
    
     /**
     * تغيير كلمة المرور
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePassword(Request $request)
{
   
    try {
        // التحقق من أن المستخدم مصادق عليه
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم المصادقة، يرجى تسجيل الدخول أولاً'
            ], 401);
        }

        // التحقق من البيانات المدخلة
        
        // التحقق من البيانات المدخلة (كلمة المرور فقط 8 أحرف بدون شروط تعقيد)
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // التحقق من كلمة المرور الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'كلمة المرور الحالية غير صحيحة',
                'errors' => [
                    'current_password' => ['كلمة المرور الحالية غير صحيحة']
                ]
            ], 422);
        }

        // تحديث كلمة المرور
        $user->password = Hash::make($request->new_password);
        $user->save();

        // حذف جميع tokens القديمة للأمان
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح',
            'data' => [
                'user_id' => $user->id,
                'email' => $user->email,
                'name' => $user->name
            ]
        ], 200);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'بيانات غير صالحة',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء تغيير كلمة المرور',
            'error' => $e->getMessage()
        ], 500);
    }
}
}