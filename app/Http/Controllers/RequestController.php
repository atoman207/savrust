<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Report;
use App\Mail\ReportSubmitted;

class RequestController extends Controller
{
    public function showForm()
    {
        return view('request_form');
    }

    public function submitForm(Request $request)
    {
        // Validate form data
        $request->validate([
            'company' => 'required|string|max:255',
            'person' => 'required|string|max:255',
            'work_type' => 'required|string|max:255',
            'task_type' => 'required|string|max:255',
            'visit_status' => 'required|string|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,gif|max:2048', // 2MB max per file
            'signature' => 'nullable|string',
        ]);

        // Check image limits
        $images = $request->file('images', []);
        $totalSize = 0;
        $maxImages = 10;
        $maxTotalSize = 5 * 1024 * 1024; // 5MB

        if (count($images) > $maxImages) {
            return back()->withInput()->with('error', '画像は10枚までアップロードできます。');
        }

        foreach ($images as $image) {
            $totalSize += $image->getSize();
        }

        if ($totalSize > $maxTotalSize) {
            return back()->withInput()->with('error', '画像の合計サイズは5MB以下にしてください。');
        }

        // Create report (without user_id since no auth)
        $report = Report::create([
            'user_id' => 1, // Default user ID
            'company' => $request->company,
            'person' => $request->person,
            'site' => $request->site,
            'store' => $request->store,
            'work_type' => $request->work_type,
            'task_type' => $request->task_type,
            'request_detail' => $request->request_detail,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'visit_status' => $request->visit_status,
            'repair_place' => $request->repair_place,
            'visit_status_detail' => $request->visit_status_detail,
            'work_detail' => $request->work_detail,
        ]);

        // Upload images
        if (!empty($images)) {
            $imagePaths = [];
            foreach ($images as $image) {
                $path = $image->store('public/reports/' . $report->id);
                $imagePaths[] = str_replace('public/', '', $path);
            }
            $report->update(['images' => $imagePaths]);
        }

        if ($request->signature) {
            // Handle signature upload if needed
            $signaturePath = 'signatures/' . $report->id . '.png';
            $report->update(['signature' => $signaturePath]);
        }

        // Send email to designated recipients (two addresses expected)
        $configured = env('ADMIN_EMAILS', 'savrust1026@gmail.com,kindman207@gmail.com');
        $adminEmails = collect(explode(',', $configured))
            ->map(fn($e) => trim($e))
            ->filter()
            ->take(2)
            ->values()
            ->all();

        if (!empty($adminEmails)) {
            Mail::to($adminEmails)->send(new ReportSubmitted($report));
        }

        $imageCount = count($images);
        $signatureText = $request->signature ? ' + 署名' : '';
        $successMessage = "レポートが正常に送信されました。";
        
        if ($imageCount > 0) {
            $successMessage .= "画像{$imageCount}枚{$signatureText}が添付されました。";
        }
        
        $successMessage .= "管理者に通知メールが送信されました。";

        return back()->with('success', $successMessage);
    }
}
