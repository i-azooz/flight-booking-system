<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Destination;
use App\Models\TripRequest;
use App\Models\Message;
use App\Models\Recommendation;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        // Middleware is applied at route level
    }

    // لوحة التحكم الرئيسية
    public function dashboard()
    {
        $stats = [
            'trips' => Trip::count(),
            'destinations' => Destination::count(),
            'users' => User::where('role', 'user')->count(),
            'trip_requests' => TripRequest::count(),
            'pending_requests' => TripRequest::where('status', 'pending')->count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('status', 'unread')->count(),
            'recommendations' => Recommendation::count()
        ];

        $recentRequests = TripRequest::with(['user', 'trip.destination'])
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = Message::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'recentMessages'));
    }

    // إدارة الرحلات
    public function trips()
    {
        $trips = Trip::with('destination')->paginate(10);
        return view('admin.trips.index', compact('trips'));
    }

    public function createTrip()
    {
        $destinations = Destination::all();
        return view('admin.trips.create', compact('destinations'));
    }

    public function storeTrip(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'destination_id' => 'required|exists:destinations,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'image' => 'nullable|url'
        ]);

        Trip::create($request->all());

        return redirect()->route('admin.trips')->with('success', 'تم إضافة الرحلة بنجاح');
    }

    public function editTrip(Trip $trip)
    {
        $destinations = Destination::all();
        return view('admin.trips.edit', compact('trip', 'destinations'));
    }

    public function updateTrip(Request $request, Trip $trip)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'destination_id' => 'required|exists:destinations,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'image' => 'nullable|url',
            'status' => 'required|in:active,inactive'
        ]);

        $trip->update($request->all());

        return redirect()->route('admin.trips')->with('success', 'تم تحديث الرحلة بنجاح');
    }

    public function deleteTrip(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('admin.trips')->with('success', 'تم حذف الرحلة بنجاح');
    }

    // إدارة الوجهات
    public function destinations()
    {
        $destinations = Destination::paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }

    public function createDestination()
    {
        return view('admin.destinations.create');
    }

    public function storeDestination(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'rating' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|url'
        ]);

        Destination::create($request->all());

        return redirect()->route('admin.destinations')->with('success', 'تم إضافة الوجهة بنجاح');
    }

    public function editDestination(Destination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    public function updateDestination(Request $request, Destination $destination)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'rating' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|url'
        ]);

        $destination->update($request->all());

        return redirect()->route('admin.destinations')->with('success', 'تم تحديث الوجهة بنجاح');
    }

    public function deleteDestination(Destination $destination)
    {
        $destination->delete();
        return redirect()->route('admin.destinations')->with('success', 'تم حذف الوجهة بنجاح');
    }

    // إدارة طلبات الرحلات
    public function tripRequests()
    {
        $requests = TripRequest::with(['user', 'trip.destination'])
            ->latest()
            ->paginate(10);
        return view('admin.trip-requests.index', compact('requests'));
    }

    public function updateTripRequestStatus(Request $request, TripRequest $tripRequest)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $tripRequest->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    // إدارة الرسائل
    public function messages()
    {
        $messages = Message::with('user')->latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    }

    public function showMessage(Message $message)
    {
        $message->update(['status' => 'read']);
        return view('admin.messages.show', compact('message'));
    }

    public function replyMessage(Request $request, Message $message)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $message->update([
            'reply' => $request->reply,
            'status' => 'replied',
            'replied_at' => now()
        ]);

        return redirect()->back()->with('success', 'تم إرسال الرد بنجاح');
    }

    // إدارة التوصيات
    public function recommendations()
    {
        $recommendations = Recommendation::with('destination')->paginate(10);
        return view('admin.recommendations.index', compact('recommendations'));
    }

    public function createRecommendation()
    {
        $destinations = Destination::all();
        return view('admin.recommendations.create', compact('destinations'));
    }

    public function storeRecommendation(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'destination_id' => 'nullable|exists:destinations,id',
            'image' => 'nullable|url'
        ]);

        Recommendation::create($request->all());

        return redirect()->route('admin.recommendations')->with('success', 'تم إضافة التوصية بنجاح');
    }

    public function editRecommendation(Recommendation $recommendation)
    {
        $destinations = Destination::all();
        return view('admin.recommendations.edit', compact('recommendation', 'destinations'));
    }

    public function updateRecommendation(Request $request, Recommendation $recommendation)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'destination_id' => 'nullable|exists:destinations,id',
            'image' => 'nullable|url',
            'status' => 'required|in:active,inactive'
        ]);

        $recommendation->update($request->all());

        return redirect()->route('admin.recommendations')->with('success', 'تم تحديث التوصية بنجاح');
    }

    public function deleteRecommendation(Recommendation $recommendation)
    {
        $recommendation->delete();
        return redirect()->route('admin.recommendations')->with('success', 'تم حذف التوصية بنجاح');
    }
    
}


