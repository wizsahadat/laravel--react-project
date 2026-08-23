<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', '');

        $prescriptions = Prescription::with('user')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.prescriptions.index', compact('prescriptions', 'status'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,reviewed,approved,rejected',
            'admin_note' => 'nullable|string',
        ]);

        $rx = Prescription::findOrFail($id);
        $rx->update($data);

        return back()->with('success', "প্রেসক্রিপশন #{$rx->id} আপডেট হয়েছে।");
    }
}
