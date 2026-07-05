<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Destination;
use App\Models\Recommendation;
use App\Models\TripRequest;
use App\Models\Message;

class HomeController extends Controller
{
    // الصفحة الرئيسية
    public function index()
    {
        $trips = Trip::with('destination')
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();
            
        $destinations = Destination::latest()->take(3)->get();
        $recommendations = Recommendation::where('status', 'active')->latest()->take(3)->get();
        
        return view('home', compact('trips', 'destinations', 'recommendations'));
    }

    // صفحة الرحلات
    public function trips()
    {
        $trips = Trip::with('destination')
            ->where('status', 'active')
            ->paginate(9);
            
        return view('trips.index', compact('trips'));
    }

    // عرض رحلة محددة
    public function showTrip(Trip $trip)
    {
        $trip->load('destination');
        return view('trips.show', compact('trip'));
    }

    // طلب رحلة
    public function requestTrip(Request $request, Trip $trip)
    {
        $request->validate([
            'message' => 'required|string',
            'participants_count' => 'required|integer|min:1|max:' . $trip->max_participants
        ]);

        TripRequest::create([
            'user_id' => auth()->id(),
            'trip_id' => $trip->id,
            'message' => $request->message,
            'participants_count' => $request->participants_count
        ]);

        return redirect()->back()->with('success', 'تم إرسال طلب الرحلة بنجاح');
    }

    // صفحة التواصل
    public function contact()
    {
        return view('contact');
    }

    // إرسال رسالة
    public function sendMessage(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message
        ]);

        return redirect()->back()->with('success', 'تم إرسال الرسالة بنجاح');
    }

    // صفحة التوصيات
    public function recommendations()
    {
        $recommendations = Recommendation::with('destination')
            ->where('status', 'active')
            ->paginate(6);
            
        $destinations = Destination::all();
            
        return view('recommendations', compact('recommendations', 'destinations'));
    }
}


