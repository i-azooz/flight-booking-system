<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TripRequest;
use App\Models\Message;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // عرض لوحة المستخدم
    public function dashboard()
    {
        $user = auth()->user();
        $tripRequests = $user->tripRequests()->with('trip.destination')->latest()->take(5)->get();
        $messages = $user->messages()->latest()->take(5)->get();
        
        return view('user.dashboard', compact('tripRequests', 'messages'));
    }

    // عرض طلبات الرحلات
    public function tripRequests()
    {
        $tripRequests = auth()->user()->tripRequests()
            ->with('trip.destination')
            ->paginate(10);
            
        return view('user.trip-requests', compact('tripRequests'));
    }

    // عرض الرسائل
    public function messages()
    {
        $messages = auth()->user()->messages()->paginate(10);
        return view('user.messages', compact('messages'));
    }

    // عرض رسالة محددة
    public function showMessage(Message $message)
    {
        // التأكد من أن الرسالة تخص المستخدم الحالي
        if ($message->user_id !== auth()->id()) {
            abort(403);
        }

        // تحديث حالة الرسالة إلى مقروءة
        if ($message->status === 'unread') {
            $message->update(['status' => 'read']);
        }

        return view('user.message-show', compact('message'));
    }
}