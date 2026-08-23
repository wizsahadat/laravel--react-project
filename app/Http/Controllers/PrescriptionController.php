<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'msg' => 'প্রেসক্রিপশন পাঠাতে Login করুন।'], 401);
        }

        $data = $request->validate([
            'patient_name' => 'required|string|max:150',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'location' => 'nullable|string',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'duration' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:8192',
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন',
        ]);

        $imageUrl = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'rx_'.time().'_'.random_int(1000, 9999).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/assets/prescriptions'), $filename);
            $imageUrl = asset('images/assets/prescriptions/'.$filename);
        }

        $rx = Prescription::create([
            'user_id' => Auth::id(),
            'patient_name' => $data['patient_name'],
            'phone' => $data['phone'],
            'location' => $data['location'] ?? null,
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'duration' => $data['duration'] ?? null,
            'notes' => $data['notes'] ?? null,
            'image_url' => $imageUrl,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'id' => $rx->id,
            'msg' => "প্রেসক্রিপশন #{$rx->id} জমা হয়েছে! আমরা শীঘ্রই review করব এবং যোগাযোগ করব।",
        ]);
    }
}
