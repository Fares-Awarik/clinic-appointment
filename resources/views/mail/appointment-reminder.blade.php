<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تذكير بموعدك غداً</title>
</head>
<body style="margin:0;background:#f1f5f9;color:#0f172a;font-family:Tahoma,Arial,sans-serif">
    <div dir="rtl" style="padding:32px 14px;text-align:right">
        <div style="max-width:520px;margin:0 auto;background:#fff;border-radius:18px;border:1px solid #e2e8f0">
            <div style="padding:22px 28px;background:#115e59;color:white;border-radius:18px 18px 0 0;font-size:20px;font-weight:bold">
                العيادة
            </div>
            <div style="padding:28px;line-height:1.8">
                <h1 style="margin:0 0 12px;font-size:23px">تذكير بموعدك غداً</h1>
                <p style="margin:0 0 20px">مرحباً، نذكّرك بموعدك المؤكّد في العيادة.</p>
                <div style="background:#f0fdfa;border-right:4px solid #0d9488;border-radius:8px;padding:16px 20px;color:#134e4a">
                    <strong>{{ $startsAt->locale('ar')->translatedFormat('l، j F Y') }}</strong>
                    <div><span dir="ltr" style="font-size:26px;font-weight:bold">{{ $startsAt->format('H:i') }}</span>
                        <span style="font-size:14px">بتوقيت العيادة ({{ config('app.timezone') }})</span>
                    </div>
                </div>
                <p style="margin:20px 0 0;color:#475569">إذا تعذّر عليك الحضور، يُرجى التواصل مع العيادة لتغيير الموعد أو إلغائه.</p>
            </div>
        </div>
    </div>
</body>
</html>
