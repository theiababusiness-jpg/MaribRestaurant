@extends('layouts.engineer')

@section('content')
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">النسخ الاحتياطي</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">نسخة واحدة كاملة: قاعدة البيانات والإعدادات والصور — نزّلها واحفظها خارج السيرفر.</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('engineer.dashboard') }}">نظرة عامة</a>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form method="POST" action="{{ route('engineer.backup.create') }}">
            @csrf
            <button class="btn" type="submit">إنشاء نسخة احتياطية جديدة</button>
        </form>
        <p class="page-subtitle" style="margin-top:10px;">الاستعادة يدوية عبر استيراد ملف قاعدة البيانات ورفع الصور — لا حذف تلقائي لأي بيانات عند الإنشاء.</p>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">النسخ المتاحة</h3>

        @if(empty($files))
            <p class="page-subtitle">لا توجد نسخ احتياطية بعد.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>الملف</th>
                            <th>الحجم</th>
                            <th>التاريخ</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($files as $file)
                            <tr>
                                <td dir="ltr">{{ $file['name'] }}</td>
                                <td>{{ number_format($file['size'] / 1024, 1) }} KB</td>
                                <td>{{ $file['date'] }}</td>
                                <td>
                                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <a class="btn btn--small" href="{{ route('engineer.backup.download', $file['name']) }}">تنزيل</a>
                                        <form method="POST" action="{{ route('engineer.backup.destroy', $file['name']) }}" onsubmit="return confirm('حذف هذه النسخة؟');">
                                            @csrf
                                            <button class="btn btn--small" type="submit" style="background:var(--secondary-color);">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
