<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function callcenter()
    {
        return view('pages.services.callcenter');
    }

    public function sns()
    {
        return view('pages.services.sns');
    }

    public function company()
    {
        return view('pages.company');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        // Full validation tuned for JP usage
        $validated = $request->validate([
            'name' => [
                'required','string','max:255',
                'regex:/^[ぁ-んァ-ン一-龥々ー\w\s\-\.]+$/u'
            ],
            'phone' => [
                'required','string','min:7','max:20',
                'regex:/^\+?[0-9\-\s()]{7,20}$/'
            ],
            'email' => 'required|email:rfc,dns|max:255',
            'subject' => 'required|string|in:コールセンター事業について,SNS運用代行について,無料相談,その他',
            'message' => 'required|string|min:10|max:1000',
            'privacy' => 'accepted',
        ], [
            'name.regex' => 'お名前に使用できない文字が含まれています。',
            'phone.regex' => '電話番号の形式が正しくありません。',
            'privacy.accepted' => '個人情報保護方針への同意が必要です。',
            'subject.in' => '件名の選択が正しくありません。',
        ]);

        $data = [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip' => $request->ip(),
            'ua' => $request->header('User-Agent'),
            'submitted_at' => now()->format('Y-m-d H:i:s'),
        ];

        // Send email to both addresses immediately (no DB storage)
        try {
            $recipients = ['savrust1026@gmail.com', 'kindman207@gmail.com'];
            $mailSubject = '【お問い合わせ】' . $data['subject'];
            $html = view('emails.simple_contact', $data)->render();
            Mail::html($html, function ($message) use ($recipients, $mailSubject, $data) {
                $message->to($recipients)
                        ->subject($mailSubject)
                        ->replyTo($data['email'], $data['name']);
            });
        } catch (\Throwable $e) {
            // Optionally log error but don't expose to users
        }

        return redirect()->route('contact')->with('success', 'お問い合わせありがとうございます。内容を確認の上、担当者よりご連絡いたします。');
    }

    public function news()
    {
        return view('pages.news');
    }

    public function recruit()
    {
        return redirect()->route('contact');
    }
}
