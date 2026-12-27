# مشروع الاستضافة السحابية — TestUser123

موقع تعريفي عربي مصغّر وتجربة تكليف الاستضافة عبر خمسة مسارات. القيمة التجريبية التي يجب أن تظهر بعد التحديث في نسختي قواعد البيانات هي `TestUser123`.

## محتويات المستودع

- `/` — نسخة الموقع الثابتة المناسبة لـ GitHub Pages.
- `/netlify` — نسخة ثابتة مستقلة للنشر المباشر على Netlify.
- `/firebase` — Firebase Hosting مع Cloud Firestore.
- `/infinityfree` — PHP وMySQL، جاهز للرفع إلى مجلد `htdocs`.
- `/render` — تطبيق Node صغير مع `Dockerfile` للنشر كحاوية على Render.
- `.github/workflows/pages.yml` — نشر تلقائي لـ GitHub Pages عند الدفع إلى `main`.

## 1) GitHub Pages

1. أنشئ مستودعًا عامًا باسم `hosting-five-testuser123` (يلزم أن يكون عامًا في الخطة المجانية كي تتاح Pages عادةً).
2. ارفع محتوى هذا المشروع إلى جذر المستودع وادفع الفرع `main`.
3. افتح **Settings → Pages** واختر **GitHub Actions** كمصدر للنشر.
4. انتظر نجاح سير العمل `Deploy static site to GitHub Pages` ثم افتح الرابط الذي يظهر في Pages.
5. رابط المستودع يكون `https://github.com/<username>/hosting-five-testuser123`.

## 2) Netlify

1. اربط المستودع نفسه في Netlify واختر مجلد النشر `netlify`، من دون أمر build.
2. أو اسحب مجلد `netlify` إلى خدمة النشر اليدوي في لوحة Netlify.
3. افتح عنوان `netlify.app` الناتج وتأكد من تحميل الصفحة.

## 3) Firebase Hosting + Firestore

1. أنشئ مشروعًا في Firebase Console، وأنشئ تطبيق Web وقاعدة Cloud Firestore.
2. انسخ إعداد تطبيق الويب إلى `firebase/firebase-config.js` مكان قيم `YOUR_*`.
3. ثبّت Firebase CLI (`npm install -g firebase-tools`)، ثم انتقل إلى `firebase` وسجّل الدخول:
   ```bash
   cd firebase
   firebase login
   firebase use --add
   firebase deploy --only hosting,firestore:rules
   ```
   هذا التطبيق يضع مستندًا واحدًا في المسار `testEntries/TestUser123` عند الضغط على زر الحفظ. قواعد Firestore المرفقة تقصر الكتابة على قيمة الاختبار ولا تسمح بالحذف.
4. انتظر اتصال الصفحة، اضغط **حفظ في Firebase**، حدّث الصفحة، ثم تحقق من السجل في Firestore Console.

إعداد Firebase الظاهر في المتصفح (مثل apiKey وprojectId وappId) إعداد عميل وليس كلمة مرور. لا تضع بيانات اعتماد خدمة أو مفاتيح Admin في ملفات الواجهة.

## 4) InfinityFree + MySQL

1. أنشئ موقعًا واستضافة وقاعدة MySQL من لوحة InfinityFree، ثم سجّل بيانات المضيف واسم قاعدة البيانات والمستخدم وكلمة المرور محليًا.
2. افتح `infinityfree/config.example.php`، أنشئ نسخة باسم `infinityfree/config.php`، ثم أدخل بيانات قاعدة البيانات في النسخة المحلية. `config.php` مستبعد من Git عمدًا؛ لا ترفعه إلى مستودع عام.
3. ارفع **محتويات** مجلد `infinityfree` إلى `htdocs` عبر File Manager/FTP. قد ينشئ التطبيق الجدول `demo_entries` تلقائيًا عند الاتصال.
4. افتح الموقع واضغط **حفظ في MySQL** بقيمة `TestUser123`. حدّث الصفحة، ثم تحقق من السجل في phpMyAdmin.

## 5) Render عبر Docker

1. اربط مستودع GitHub في Render وأنشئ **Web Service** جديدًا.
2. اختر **Docker**، واجعل **Root Directory** هو `render`، واترك متغير `PORT` لـ Render (يقرأه التطبيق تلقائيًا).
3. أنشئ الخدمة وانتظر نجاح البناء والنشر. افتح رابط `onrender.com` وتأكد من ظهور حالة الحاوية.
4. احتفظ بلقطة شاشة لسجل البناء الناجح ولصفحة الموقع الحي.

## لقطات الإثبات المطلوبة

احفظ اللقطات داخل `docs/screenshots/` (بعد إتمام النشر):

- `firebase-record.png` — المستند `TestUser123` ظاهر في Firestore، ويفضل أن تظهر الصفحة بعد تحديثها.
- `mysql-record.png` — صف `TestUser123` ظاهر في جدول `demo_entries` في phpMyAdmin.
- `render-docker-build.png` — سجل نجاح بناء Docker في Render.
- `render-live.png` — رابط Render مفتوح ويعرض الصفحة.

## ملاحظات الأمان

- لا ترفع كلمات المرور أو `config.php` أو أي مفتاح Admin إلى GitHub.
- قيمة الاختبار عامة وغير سرية. قواعد Firestore هنا تعليمية ومحدودة لمستند الاختبار فقط؛ لا تستخدمها كأساس لبيانات حقيقية أو خاصة.
- أرسل النموذج بنفسك بعد أن تراجع الروابط واللقطات.
