# منسوب على WordPress

قالب WordPress عربي لمكتب استشارات هندسية، بتصميم غامر ثلاثي الأبعاد. **نموذج تصوري لعرض الأسلوب، وليس لعميل:** «منسوب» منشأة غير حقيقية.

![الصفحة الرئيسية](theme/mansoob/screenshot.jpg)

- **المعاينة المباشرة:** https://seyofi.github.io/seyofi-mansoob-wordpress/
- **جرّبه داخل WordPress مع لوحة التحكم:** [افتح في WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/seyofi/seyofi-mansoob-wordpress/main/dev/playground.json) (يعمل داخل متصفحك، وما تغيّره لا يظهر لغيرك. ادخل «تخصيص» في الشريط العلوي لتعديل النصوص).

## ماذا فيه
- مجسم فيلا ثلاثي الأبعاد مرسوم بالكود (WebGL دون مكتبات) يرتفع من مخططه مع التمرير، مع اختيار لون الواجهة.
- صعود بالتمرير عبر ست خدمات، لكل خدمة منسوبها وصورتها.
- بطاقات مشاريع تنقلب بين الصورة والمخطط، ثم مراحل العمل والفريق ونموذج طلب موعد.
- صفحات داخلية: الخدمات مع دليل المناسيب، والمشاريع مع تصنيفها وصفحة لكل مشروع يرسم مخططه نفسه، ومراحل العمل بخط يمتلئ مع التمرير، ومن نحن، والتواصل، والخصوصية، والشروط.
- يعمل على الجوال، ويبقى كاملًا لمن أوقف الحركة في جهازه.

## ما يعدّله صاحب الموقع من لوحة التحكم
- النصوص: المظهر ← تخصيص ← نصوص الصفحة الرئيسية.
- الخدمات والمشاريع والمراحل والفريق: قوائمها في اللوحة. الصورة البارزة تحل محل الصورة المرفقة.
- طلبات النموذج: «طلبات الزوار».

## إفصاح
**صور المباني مولّدة بالذكاء الاصطناعي (Google Gemini)** ولا تمثل مشاريع منفذة.

## المحتويات
- `theme/mansoob/` القالب.
- `plugin/mansoob-core/` أنواع المحتوى وطلبات الزوار.
- `dev/` التشغيل المحلي والمحتوى التجريبي وبناء المعاينة.
- `docs/` المعاينة الثابتة المنشورة (لا ترسل النماذج).

## التشغيل المحلي
```powershell
npm install
```
```powershell
node dev/serve.mjs
```
يفتح على http://127.0.0.1:4340 ويُعاد بناء الموقع مع كل تشغيل.

## حدود هذه النسخة
العربية فقط. لا توجد بعد نسخة إنجليزية، ولم يُختبر على استضافة WordPress حقيقية.

## الرخصة
ملفات PHP برخصة GPL-2.0-or-later، وبقية المحتوى (التصميم والصور وCSS وJavaScript) جميع الحقوق محفوظة. التفاصيل في [LICENSE](LICENSE).

---

**English.** An Arabic (RTL) WordPress concept theme for a fictional engineering consultancy: a code-drawn WebGL villa that rises from its drawing, a scroll-driven climb through the services, projects with plan overlays and a request form saved in the dashboard. Home and inner pages (services, projects, process, about, contact), Arabic only. The building images are AI-generated (Google Gemini) and do not show real projects.

© 2026 Seyofi Intelligent Core.
