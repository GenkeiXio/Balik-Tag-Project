<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Item;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function generateQr(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'item_type' => 'required|string',
        ]);

        /** 1. Save student */
        $student = Student::create([
            'name' => $request->name,
            'grade' => $request->grade,
            'section' => $request->section,
            'phone' => $request->phone,
            'facebook' => $request->facebook,
        ]);

        /** 2. Generate unique QR UID */
        $qrUid = Str::uuid()->toString();

        /** 3. Save item */
        $item = Item::create([
            'student_id' => $student->student_id,
            'item_type' => $request->item_type,
            'brand' => $request->brand,
            'model' => $request->model,
            'color' => $request->color,
            'casing' => $request->casing,
            'stickers' => $request->stickers,
            'description' => $request->description,
            'qr_uid' => $qrUid,
            'status' => 'registered',
        ]);

        /** 4. Generate QR code */
        $qr = QrCode::size(220)->generate(
            route('qr.scan', $qrUid)
        );

        return redirect()->to(url()->previous() . '#register')
            ->with('qr', $qr);
    }

    public function scan($qr_uid)
    {
        $item = Item::where('qr_uid', $qr_uid)
            ->with('student')
            ->firstOrFail();

        return view('scan-result', compact('item'));
    }
}
