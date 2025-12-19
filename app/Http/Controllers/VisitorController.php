<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::query();
        
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }
        
        if ($request->institution_type) {
            $query->where('institution_type', $request->institution_type);
        }
        
        if ($request->date) {
            $query->whereDate('visit_time', $request->date);
        }
        
        $visitors = $query->orderBy('visit_time', 'desc')->paginate(20);
        
        return view('admin.pages.visitors', compact('visitors'));
    }

    public function create()
    {
        return view('admin.pages.create-visitor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'institution_type' => 'required|in:Universitas,SMA,SMK,Umum,Lainnya',
            'institution_name' => 'nullable|string|max:255',
            'photo' => 'required|string'
        ]);

        // Decode base64 image
        $imageData = $request->photo;
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageName = 'visitor_' . time() . '.jpg';
        
        Storage::disk('public')->put('visitors/' . $imageName, base64_decode($imageData));

        Visitor::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'institution_type' => $request->institution_type,
            'institution_name' => $request->institution_name,
            'photo_path' => 'visitors/' . $imageName,
            'visit_time' => now()
        ]);

        return redirect()->route('visitors.index')->with('success', 'Data pengunjung berhasil disimpan!');
    }

    public function destroy(Visitor $visitor)
    {
        if (Storage::disk('public')->exists($visitor->photo_path)) {
            Storage::disk('public')->delete($visitor->photo_path);
        }
        
        $visitor->delete();
        
        return redirect()->back()->with('success', 'Data pengunjung berhasil dihapus!');
    }
}