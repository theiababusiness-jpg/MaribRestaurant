<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\FrontLang;
use App\Support\SeoData;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $seo = SeoData::make([
            'title' => FrontLang::t('تواصل معنا | مطاعم مأرب للأكلات الشعبية', 'Contact Us | Marib Restaurant'),
            'description' => FrontLang::t(
                'تواصل مع مطاعم مأرب للأكلات الشعبية للاستفسارات والطلبات الخاصة والملاحظات العامة.',
                'Contact Marib Restaurant for inquiries, special orders, and general feedback.'
            ),
        ]);

        return view('front.contact', compact('seo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9\s\-]{9,18}$/', 'max:30'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'name.required' => 'الاسم مطلوب.',
            'name.min' => 'الاسم قصير جدًّا.',
            'phone.required' => 'رقم الجوال مطلوب.',
            'phone.regex' => 'صيغة رقم الجوال غير صحيحة.',
            'message.required' => 'الرسالة مطلوبة.',
            'message.min' => 'اكتب رسالة أطول قليلًا (10 أحرف على الأقل).',
        ]);

        ContactMessage::create([
            'name' => trim($data['name']),
            'phone' => preg_replace('/\s+/', '', trim($data['phone'])),
            'message' => trim($data['message']),
            'is_read' => false,
        ]);

        return back()->with('success', FrontLang::t('تم إرسال رسالتك بنجاح', 'Your message has been sent successfully.'));
    }
}
