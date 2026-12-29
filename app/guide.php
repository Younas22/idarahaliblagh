<?php
declare(strict_types=1);

/**
 * The admin guide at /admin/guide. Each topic is a set of screenshots, and each
 * screenshot has numbered points. The same definition drives the page and
 * tools/guide-shots.js, which draws the numbers on the pictures, so the two
 * always match. Run that script again after changing an admin screen.
 *
 * Point: [target, Urdu name, English name, Urdu text, English text]
 * Target: a CSS selector, or "field:name" for a form field.
 */

/** What each form field is for: general wording first, then wording for one module. */
const FIELD_HELP = [
    'title' => ['نام یا عنوان لکھیں۔ یہ خانہ ضروری ہے۔', 'Write the name or title. This one is required.'],
    'slug' => ['ویب سائٹ کے پتے کا آخری حصہ۔ خالی چھوڑ دیں، خود بن جائے گا۔ شائع ہونے کے بعد نہ بدلیں، ورنہ پرانے لنک بند ہو جائیں گے۔', 'The last part of the web address. Leave it empty and it is made for you. Do not change it after publishing, or old links stop working.'],
    'category' => ['موضوع ایک دو لفظوں میں لکھیں، جیسے «تعلیم» یا «داخلہ»۔', 'The topic in one or two words, such as “Education” or “Admissions”.'],
    'posts.category' => ['موضوع ایک دو لفظوں میں لکھیں، جیسے «تعلیم»۔ «گوشۂ ادب» لکھیں گے تو مضمون گوشۂ ادب کے صفحے پر بھی آئے گا۔', 'The topic in one or two words, such as “Education”. Write «گوشۂ ادب» in the Urdu box and the article also appears in the Literary corner.'],
    'author' => ['لکھنے والے کا نام۔', 'The writer’s name.'],
    'cover' => ['«فائل منتخب کریں» دبا کر تصویر چنیں، یا تصویر کھینچ کر یہاں چھوڑ دیں۔ بڑی تصویر خود چھوٹی ہو جاتی ہے۔', 'Press “Choose a file” to pick a picture, or drag one here. Large pictures are made smaller for you.'],
    'excerpt' => ['ایک دو جملوں میں خلاصہ، جو فہرست میں نظر آتا ہے۔', 'One or two sentences that appear in the list.'],
    'body' => ['پوری تحریر یہاں لکھیں یا چسپاں کریں۔ اوپر کے بٹنوں سے سرخی، فہرست، لنک اور تصویر لگائیں۔', 'Write or paste the full text here. The buttons above it add headings, lists, links and pictures.'],
    'published_at' => ['شائع ہونے کی تاریخ۔ آنے والی تاریخ دیں تو اندراج اسی دن خود ظاہر ہوگا۔', 'The publishing date. With a future date, the entry appears by itself on that day.'],
    'file' => ['پی ڈی ایف فائل منتخب کریں۔ لکیر پوری ہونے تک انتظار کریں، پھر محفوظ کریں۔', 'Choose the PDF file. Wait until the progress bar is full, then save.'],
    'sort' => ['ترتیب کا نمبر۔ چھوٹا نمبر پہلے آتا ہے: ۱ سب سے پہلے، پھر ۲۔', 'The position. Smaller numbers come first: 1, then 2.'],

    'magazines.title' => ['شمارے کا نام لکھیں۔ یہ خانہ ضروری ہے۔', 'The name of the issue. This one is required.'],
    'magazines.issue' => ['جلد اور شمارہ نمبر، جیسے «جلد ۱، شمارہ ۲»۔', 'Volume and number, such as “Vol 1, No 2”.'],
    'magazines.cover' => ['رسالے کے سرورق کی تصویر لگائیں۔', 'Add a picture of the front cover.'],
    'magazines.file' => ['پورے رسالے کی پی ڈی ایف لگائیں۔ لکیر پوری ہونے تک انتظار کریں۔', 'Add the PDF of the whole issue. Wait until the progress bar is full.'],
    'magazines.body' => ['اس شمارے کا تعارف اور مضامین کی فہرست لکھیں۔', 'An introduction and the list of articles in this issue.'],
    'columnists.title' => ['کالم نگار کا پورا نام۔ بلاگ کے مضمون میں «مصنف» کے خانے میں یہی نام لکھیں گے تو مضمون ان کے صفحے پر خود آ جائے گا۔', 'The columnist’s full name. Write the same name in the “Author” field of a blog post and the article appears on their page by itself.'],
    'columnists.role' => ['نام کے نیچے آنے والا لفظ، جیسے «مضمون نگار» یا «کالم نگار»۔', 'The words under the name, such as “Columnist”.'],
    'columnists.cover' => ['چہرے والی چوکور تصویر بہتر ہے۔ ویب سائٹ پر تصویر گول نظر آتی ہے، اس لیے چہرہ درمیان میں ہو۔', 'A square photo works best. The website shows it in a circle, so keep the face in the middle.'],
    'columnists.body' => ['کالم نگار کا تعارف: تعلیم، پیشہ اور دلچسپی کے موضوعات۔ اس کی پہلی سطریں فہرست میں بھی آتی ہیں۔', 'About the columnist: education, profession and subjects. The first lines also appear in the list.'],
    'columnists.sort' => ['کون پہلے نظر آئے۔ ۱ سب سے پہلے، پھر ۲۔', 'Who comes first: 1, then 2.'],
    'videos.youtube' => ['یوٹیوب پر ویڈیو کھول کر Share دبائیں، لنک کاپی کریں اور یہاں چسپاں کریں۔', 'Open the video on YouTube, press Share, copy the link and paste it here.'],
    'videos.file' => ['ویڈیو یوٹیوب پر نہ ہو تو MP4، WebM یا MOV فائل یہاں سے اپ لوڈ کریں۔ یوٹیوب لنک اور فائل میں سے ایک کافی ہے۔', 'If the video is not on YouTube, upload an MP4, WebM or MOV file here. Either a YouTube link or a file is enough.'],
    'videos.cover' => ['یوٹیوب کی تصویر خود آ جاتی ہے۔ اپنی اپ لوڈ کی ہوئی ویڈیو کے لیے تصویر یہاں لگائیں۔', 'YouTube videos bring their own picture. Add one here for a video you uploaded.'],
    'videos.excerpt' => ['ویڈیو کے بارے میں ایک دو جملے۔', 'One or two sentences about the video.'],
    'videos.featured' => ['یہ بٹن آن کریں تو ویڈیو سب سے پہلے آئے گی، سرورق پر بھی۔', 'Turn this on to put the video first, on the home page too.'],
    'departments.body' => ['شعبے کی مکمل تفصیل: نصاب، مدت اور اساتذہ۔ یہ شعبے کے اپنے صفحے پر نظر آتی ہے۔', 'Full details of the department: syllabus, duration, teachers. Shown on its own page.'],
    'courses.duration' => ['کورس کتنے عرصے کا ہے، جیسے «چالیس دن»۔', 'How long the course lasts, such as “Forty days”.'],
    'courses.schedule' => ['کلاسیں کب ہوتی ہیں، جیسے «ہفتہ وار»۔', 'When classes are held, such as “Weekly”.'],
    'courses.kind' => ['«باقاعدہ شعبہ» یا «مختصر کورس» چنیں۔ ویب سائٹ پر دونوں الگ الگ حصوں میں نظر آتے ہیں۔ مختصر کورس داخلہ فارم کی فہرست میں بھی آ جاتا ہے۔', 'Choose “Regular” or “Short course”. The website shows them in separate groups. Short courses are also listed in the admission form.'],
    'admission_rules.title' => ['شعبے کا نام، جیسے «حفظ»۔ یہ خانہ ضروری ہے۔', 'The department’s name, such as “Hifz”. This one is required.'],
    'admission_rules.age' => ['داخلے کے لیے عمر، جیسے «۶ سے ۱۲ سال»۔', 'The age for admission, such as “6 to 12 years”.'],
    'admission_rules.fee' => ['ماہانہ فیس لکھیں۔ ویب سائٹ پر یہ تب نظر آتی ہے جب ترتیبات میں «فیس دکھائیں» آن ہو۔', 'The monthly fee. The website shows it only while “Show fees” is on in Settings.'],
    'admission_rules.dates' => ['داخلہ کب کھلتا اور بند ہوتا ہے۔', 'When admission opens and closes.'],
    'admission_rules.body' => ['داخلے کی شرطیں لکھیں۔ شرطوں کے لیے فہرست والا بٹن استعمال کریں۔', 'The conditions for admission. Use the list button for separate points.'],
    'admission_rules.documents' => ['ہر کاغذ الگ سطر میں لکھیں: شناختی کارڈ کی کاپی، تصاویر وغیرہ۔', 'Write each document on its own line: ID card copy, photographs and so on.'],
    'books.author' => ['کتاب کے مصنف یا مترجم کا نام۔', 'The author or translator of the book.'],
    'books.cover' => ['کتاب کے سرورق کی تصویر لگائیں۔', 'Add a picture of the book’s cover.'],
    'books.file' => ['کتاب پڑھنے یا ڈاؤن لوڈ کرنے کے لیے پی ڈی ایف لگائیں۔ یہ اختیاری ہے۔', 'Add a PDF so visitors can read or download the book. Optional.'],
    'notices.file' => ['اشتہار یا نتیجے کی پی ڈی ایف ہو تو یہاں لگائیں۔ یہ اختیاری ہے۔', 'Add the poster or results as a PDF if you have one. Optional.'],
    'notices.pinned' => ['اہم اعلان کے لیے آن کریں۔ وہ ہمیشہ سب سے اوپر رہے گا۔', 'Turn this on for an important notice. It always stays at the top.'],
    'gallery.title' => ['تصویر کے بارے میں چند لفظ۔ یہ خانہ ضروری ہے۔', 'A few words about the photo. This one is required.'],
    'gallery.cover' => ['تصویر منتخب کریں۔ اس کے بغیر اندراج محفوظ نہیں ہوگا۔', 'Choose the photo. The entry cannot be saved without it.'],
    'faqs.title' => ['وہ سوال لکھیں جو لوگ اکثر پوچھتے ہیں۔', 'Write a question that people often ask.'],
    'faqs.body' => ['سوال کا مختصر اور واضح جواب لکھیں۔', 'Write a short, clear answer.'],
    'pages.in_menu' => ['آن کریں تو اس صفحے کا لنک ویب سائٹ کے مینیو میں آ جائے گا۔', 'Turn this on to add the page to the website menu.'],

    'settings.logo_ur' => ['اردو لوگو کی تصویر لگائیں۔ PNG بہتر ہے۔ اردگرد کی خالی جگہ خود کٹ جاتی ہے۔', 'Add the Urdu logo. PNG works best. Empty space around it is cut off for you.'],
    'settings.logo_en' => ['انگریزی لوگو کی تصویر لگائیں۔', 'Add the English logo.'],
    'settings.logo_nav' => ['ویب سائٹ کے اوپر والے مینیو کا لوگو چنیں: اردو، انگریزی، دونوں، یا زبان کے مطابق۔', 'Choose the logo for the top menu: Urdu, English, both, or matching the page language.'],
    'settings.logo_foot' => ['ویب سائٹ کے سب سے نیچے والے حصے کا لوگو چنیں۔', 'Choose the logo for the bottom of the website.'],
    'settings.phone' => ['یہی نمبر پوری ویب سائٹ پر فون اور واٹس ایپ کے بٹنوں میں لگتا ہے۔', 'This number is used for every phone and WhatsApp button on the website.'],
    'settings.email' => ['ادارے کا وہ ای میل جو لوگوں کو نظر آئے گا۔', 'The email address that visitors see.'],
    'settings.address' => ['ادارے کا مکمل پتہ۔', 'The full address.'],
    'settings.youtube' => ['یوٹیوب چینل کا پورا لنک۔', 'The full link to the YouTube channel.'],
    'settings.facebook' => ['فیس بک پیج کا پورا لنک۔', 'The full link to the Facebook page.'],
    'settings.instagram' => ['انسٹاگرام کا پورا لنک۔', 'The full link to Instagram.'],
    'settings.tiktok' => ['ٹک ٹاک کا پورا لنک۔ جو خانہ خالی ہو، اس کا بٹن ویب سائٹ پر نظر نہیں آتا۔', 'The full link to TikTok. A field left empty hides its button on the website.'],
    'settings.tagline' => ['سرورق پر ادارے کے نام کے نیچے بڑا جملہ۔', 'The large line under the name on the home page.'],
    'settings.hero' => ['اس کے نیچے ایک دو جملوں کا تعارف۔', 'The one or two sentences below it.'],
    'settings.admissions_open' => ['آن ہو تو لوگ آن لائن داخلہ فارم بھر سکتے ہیں۔ داخلے بند ہوں تو اسے بند کر دیں۔', 'While on, people can fill in the online admission form. Turn it off when admissions close.'],
    'settings.show_fees' => ['آن ہو تو داخلہ کی معلومات میں ماہانہ فیس نظر آتی ہے۔ بند ہو تو چھپی رہتی ہے، مگر لکھی ہوئی فیس محفوظ رہتی ہے۔', 'While on, the admission details show the monthly fee. While off it is hidden, but the saved amounts are kept.'],
    'settings.features' => ['ادارے کی خوبیاں، ہر خوبی الگ سطر میں۔ یہ شعبہ جات کے صفحے پر نظر آتی ہیں۔', 'What makes the Idarah special, one per line. Shown on the Departments page.'],
    'settings.director' => ['مہتمم صاحب کا نام۔', 'The director’s name.'],
    'settings.director_photo' => ['تصویر لگانا اختیاری ہے۔ خالی ہو تو صرف نام اور اقتباس نظر آئیں گے۔', 'A photo is optional. Without one, only the name and quote appear.'],
    'settings.director_quote' => ['مہتمم صاحب کی مختصر بات جو سرورق پر آتی ہے۔', 'A short quote from the director for the home page.'],
    'settings.donation' => ['بینک یا ایزی پیسہ کی تفصیل، جو «معاون بنیں» کے صفحے پر آتی ہے۔ محفوظ کرنے سے پہلے نمبر دو بار دیکھ لیں۔', 'Bank or Easypaisa details for the Support page. Check the number twice before saving.'],
    'settings.lat' => ['نماز کے اوقات اسی جگہ کے حساب سے بنتے ہیں۔ صادق آباد کا نمبر پہلے سے درج ہے۔', 'Prayer times are worked out for this place. Sadiqabad is already set.'],
    'settings.lng' => ['یہ بھی جگہ کا نمبر ہے۔ ادارہ شہر نہ بدلے تو اسے نہ چھیڑیں۔', 'Also part of the location. Leave it alone unless the Idarah moves to another city.'],
    'settings.hijri_offset' => ['ہجری تاریخ ایک دن آگے ہو تو ‎-1، ایک دن پیچھے ہو تو 1 لکھیں۔', 'Write -1 if the Hijri date is a day ahead, or 1 if it is a day behind.'],
];

/** One opening line per content type: what it is and where it appears. */
const MODULE_INTRO = [
    'posts' => ['یہاں سے بلاگ کے مضامین لکھے، بدلے اور حذف کیے جاتے ہیں۔ تازہ تین مضامین سرورق پر بھی آتے ہیں۔', 'Write, change and delete blog articles here. The newest three also appear on the home page.'],
    'columnists' => ['ادارے کے کالم نگار یہاں سے شامل، تبدیل اور حذف ہوتے ہیں۔ یہ سرورق پر، مینیو میں «نشر و اشاعت» کے نیچے، اور اپنے الگ صفحے پر نظر آتے ہیں۔', 'Add, change and remove the columnists here. They appear on the home page, in the menu under Publications, and each on their own page.'],
    'magazines' => ['سہ ماہی «عرفان» کا ہر شمارہ یہاں سے پی ڈی ایف کے ساتھ شامل ہوتا ہے۔', 'Add each issue of the quarterly Irfan here, with its PDF.'],
    'videos' => ['یوٹیوب کی ویڈیو کا لنک دیں، یا اپنی ویڈیو سیدھی یہاں اپ لوڈ کریں۔', 'Paste a YouTube link, or upload your own video here.'],
    'departments' => ['ادارے کے شعبے، جیسے ناظرہ، حفظ اور درسِ نظامی۔ ہر شعبے کا اپنا صفحہ بنتا ہے۔', 'The departments, such as Nazra, Hifz and Dars-e-Nizami. Each one gets its own page.'],
    'courses' => ['کورسز اور ان کی مدت کی فہرست، جو سرورق اور کورسز کے صفحے پر آتی ہے۔', 'The list of courses and how long they last, shown on the home page and the Courses page.'],
    'admission_rules' => ['ہر شعبے کی عمر، شرائط اور کاغذات، جو داخلہ کے صفحے پر نظر آتے ہیں۔', 'Age, conditions and documents for each department, shown on the Admissions page.'],
    'books' => ['کتب خانے کی کتابیں۔ پی ڈی ایف لگائیں تو لوگ کتاب آن لائن پڑھ سکیں گے۔', 'Books in the library. Add a PDF and visitors can read the book online.'],
    'notices' => ['داخلہ، امتحان، چھٹی یا جلسے کے اعلانات۔ تازہ اعلانات سرورق پر بھی آتے ہیں۔', 'Notices about admissions, exams, holidays and events. The latest also appear on the home page.'],
    'gallery' => ['ادارے اور پروگراموں کی تصویریں۔', 'Photos of the Idarah and its events.'],
    'faqs' => ['وہ سوال جواب جو داخلہ کے صفحے پر نظر آتے ہیں۔', 'The questions and answers shown on the Admissions page.'],
    'pages' => ['تعارف، مشن، بانی کا تعارف اور پیغامِ مہتمم جیسے مستقل صفحے۔ نیا صفحہ بھی یہیں سے بنتا ہے۔', 'Lasting pages such as About, Mission and the Founder. New pages are made here too.'],
];

const MODULE_TIPS = [
    'columnists' => [['کسی کالم نگار کو کچھ دن کے لیے چھپانا ہو تو حذف نہ کریں، فہرست میں «شائع» دبا کر مسودہ کر دیں۔', 'To hide a columnist for a while, do not delete them. Press “Live” in the list to make the entry a draft.'], ['دوسرے صارفین (مینیجر) کو یہ حصہ تب نظر آئے گا جب «کردار و اختیارات» میں انہیں کالم نگار کی اجازت دی جائے۔', 'Managers see this section only after their role is given permission for Columnists under Roles.']],
    'videos' => [['بڑی ویڈیو کے لیے یوٹیوب بہتر ہے۔ اس سے ویب سائٹ تیز رہتی ہے اور ہوسٹنگ کی جگہ بھی بچتی ہے۔', 'YouTube is better for long videos. The website stays fast and hosting space is saved.']],
    'pages' => [['«تعارف» صفحے کا لنک (about) نہ بدلیں۔ سرورق پر تعارف اسی سے آتا ہے۔', 'Do not change the link of the About page (about). The home page takes its introduction from it.']],
    'magazines' => [['پی ڈی ایف بہت بڑی ہو تو پہلے اسے چھوٹا (compress) کر لیں، تاکہ موبائل پر جلدی کھلے۔', 'Compress a very large PDF first, so it opens quickly on phones.']],
];

function field_points(array $fields, string $module): array
{
    $out = [];
    foreach ($fields as $name => $f) {
        $help = FIELD_HELP["$module.$name"] ?? FIELD_HELP[$name] ?? ['', ''];
        $out[] = ["field:$name", $f[1], $f[2], ...$help];
    }
    return $out;
}

function guide_topics(): array
{
    static $topics;
    if ($topics) return $topics;
    $topics = [
        'login' => ['group' => 'start', 'icon' => 'key', 'title' => ['لاگ اِن اور پاس ورڈ', 'Signing in and your password'], 'open' => 'profile',
            'intro' => ['ایڈمن پینل کا پتہ idarahaliblagh.org/admin ہے۔ یہ موبائل اور کمپیوٹر دونوں پر چلتا ہے۔', 'The admin panel is at idarahaliblagh.org/admin. It works on phones and computers.'],
            'shots' => [
                ['login', 'login', ['لاگ اِن کریں', 'Sign in'], [
                    ['field:email', 'ای میل', 'Email', 'وہ ای میل لکھیں جس پر آپ کا اکاؤنٹ بنا ہے۔', 'The email your account was made with.'],
                    ['field:password', 'پاس ورڈ', 'Password', 'اپنا پاس ورڈ لکھیں۔ آٹھ بار غلط ہو تو ۱۵ منٹ انتظار کرنا پڑتا ہے۔', 'Your password. After eight wrong tries you must wait 15 minutes.'],
                    ['[data-eye]', 'آنکھ کا نشان', 'The eye', 'اسے دبائیں تو لکھا ہوا پاس ورڈ نظر آتا ہے۔ دوبارہ دبانے سے چھپ جاتا ہے۔', 'Press it to see the password you typed. Press again to hide it.'],
                    ['button.btn-a', 'داخل ہوں', 'Sign in', 'یہ بٹن دبائیں، ڈیش بورڈ کھل جائے گا۔', 'Press this and the dashboard opens.'],
                ]],
                ['profile', 'profile', ['نام یا پاس ورڈ بدلیں', 'Change your name or password'], [
                    ['.topbar a[href="/admin/profile"]', 'میرا اکاؤنٹ', 'My account', 'اوپر آدمی والا نشان دبائیں تو یہ صفحہ کھلتا ہے۔', 'The person icon at the top opens this page.'],
                    ['field:name', 'نام', 'Name', 'آپ کا نام، جو پینل میں نظر آتا ہے۔', 'Your name as shown in the panel.'],
                    ['field:password', 'موجودہ پاس ورڈ', 'Current password', 'پاس ورڈ بدلنے کے لیے پہلے پرانا پاس ورڈ لکھیں۔', 'To change your password, enter the old one first.'],
                    ['field:new_password', 'نیا پاس ورڈ', 'New password', 'کم از کم ۱۰ حروف کا نیا پاس ورڈ لکھیں۔', 'Write a new one with at least 10 characters.'],
                    ['main .btn-a', 'محفوظ کریں', 'Save', 'آخر میں یہ بٹن دبائیں۔ پاس ورڈ بدلنے پر باقی موبائل اور کمپیوٹر خود لاگ آؤٹ ہو جاتے ہیں۔', 'Press this at the end. After a password change, your other phones and computers are signed out.'],
                ]],
            ],
            'tips' => [['اپنا پاس ورڈ کسی کو نہ دیں۔ ہر شخص کا الگ اکاؤنٹ بنائیں۔', 'Do not share your password. Make a separate account for each person.']]],
        'dashboard' => ['group' => 'start', 'icon' => 'grid', 'title' => ['ڈیش بورڈ اور مینیو', 'Dashboard and menu'], 'open' => '',
            'intro' => ['لاگ اِن کے بعد یہی صفحہ کھلتا ہے۔ نئی درخواستیں، پیغامات اور تمام حصے یہیں سے ملتے ہیں۔', 'This opens after you sign in. New applications, messages and every section are reached from here.'],
            'shots' => [
                ['dashboard', '', ['صفحے کے حصے', 'What is on the page'], [
                    ['.sidebar .side:nth-of-type(3)', 'مینیو', 'Menu', 'ہر حصہ یہاں سے کھلتا ہے۔ آپ کو صرف وہی حصے نظر آتے ہیں جن کی آپ کو اجازت ہے۔', 'Every section opens from here. You see only the ones you are allowed to use.'],
                    ['main .panel:nth-of-type(1) h2', 'نئی درخواستیں اور پیغامات', 'New applications and messages', 'جو چیز ابھی دیکھی نہیں گئی وہ یہاں آتی ہے۔ نام دبا کر کھولیں۔', 'Anything not handled yet appears here. Press a name to open it.'],
                    ['main .grid-cols-2 .panel:nth-child(1) a:first-child', 'مواد', 'Content', 'ہر حصے میں کتنے اندراج ہیں۔ دبانے سے اس کی فہرست کھلتی ہے۔', 'How many entries each section has. Press one to open its list.'],
                    ['main .grid-cols-2 .panel:nth-child(1) a.icon-btn', 'جمع کا نشان', 'Plus button', 'یہاں سے سیدھا نیا اندراج شروع ہوتا ہے۔', 'Starts a new entry straight away.'],
                ]],
                ['topbar', '', ['اوپر والی پٹی کے بٹن', 'The buttons at the top'], [
                    ['.topbar .guide-btn', 'گائیڈ لائن', 'Guideline', 'یہی رہنمائی کھولتا ہے۔ آپ جس صفحے پر ہوں، اسی کا طریقہ سامنے آتا ہے۔', 'Opens this guide, at the part about the page you are on.'],
                    ['.topbar a[target]', 'ویب سائٹ دیکھیں', 'View website', 'ویب سائٹ نئے ٹیب میں کھولتا ہے، تاکہ آپ اپنی تبدیلی دیکھ سکیں۔', 'Opens the website in a new tab, so you can see your change.'],
                    ['[data-admin-lang]', 'زبان', 'Language', 'ایڈمن پینل کو اردو یا انگریزی میں بدلتا ہے۔', 'Switches the admin panel between Urdu and English.'],
                    ['[data-theme-toggle]', 'لائٹ یا ڈارک', 'Light or dark', 'رات کو آنکھوں کے آرام کے لیے ڈارک موڈ۔', 'Dark mode is easier on the eyes at night.'],
                    ['.topbar a[href="/admin/profile"]', 'میرا اکاؤنٹ', 'My account', 'اپنا نام یا پاس ورڈ بدلیں۔', 'Change your name or password.'],
                    ['.topbar form .icon-btn', 'لاگ آؤٹ', 'Sign out', 'کام ختم ہو تو یہ دبائیں، خاص طور پر دوسرے کے کمپیوٹر پر۔', 'Press this when you finish, above all on someone else’s computer.'],
                ], ['clip' => '.topbar']],
                ['phone', '', ['موبائل پر', 'On a phone'], [
                    ['.topbar [data-drawer]', 'تین لکیریں', 'Three lines', 'موبائل پر مینیو چھپا ہوتا ہے۔ اسے کھولنے کے لیے یہ نشان دبائیں۔', 'On a phone the menu is hidden. Press this to open it.'],
                    ['main .guide-btn', 'گائیڈ لائن', 'Guideline', 'موبائل پر گائیڈ لائن کا بٹن ہر صفحے کے شروع میں ہوتا ہے۔', 'On a phone the Guideline button is at the start of every page.'],
                    ['main .panel:nth-of-type(1) h2', 'باقی صفحہ', 'The rest of the page', 'باقی سب کچھ کمپیوٹر جیسا ہے، بس حصے اوپر نیچے آ جاتے ہیں۔', 'Everything else is the same as on a computer, only stacked.'],
                ], ['phone' => true]],
            ]],
        'writing' => ['group' => 'start', 'icon' => 'pen', 'title' => ['اردو، انگریزی اور لکھنے کا خانہ', 'Urdu, English and the text editor'], 'open' => null,
            'intro' => ['ہر فارم ایک ہی طرح کام کرتا ہے۔ یہ طریقہ ایک بار سمجھ لیں تو ہر حصے میں کام آئے گا۔', 'Every form works the same way. Learn it once and you can use every section.'],
            'needs' => 'posts',
            'shots' => [
                ['writing', 'posts/1', ['تحریر لکھنا اور سنوارنا', 'Writing and shaping the text'], [
                    ['.a-tabs [data-lang=ur]', 'اردو', 'Urdu', 'اس ٹیب میں اردو تحریر لکھیں۔', 'Write the Urdu text under this tab.'],
                    ['.a-tabs [data-lang=en]', 'English', 'English', 'اس ٹیب میں انگریزی لکھیں۔ ایک زبان خالی ہو تو دونوں جگہ دوسری زبان نظر آتی ہے۔', 'Write the English text under this one. If one language is empty, the other is shown in its place.'],
                    ['.tools [title=Bold]', 'B اور I', 'B and I', 'لفظ چنیں، پھر B سے موٹا اور I سے ترچھا کریں۔', 'Select some words, then press B for bold or I for italic.'],
                    ['.tools [title=Heading]', 'H2 اور H3', 'H2 and H3', 'H2 بڑی سرخی اور H3 چھوٹی سرخی بناتا ہے۔ ¶ سے دوبارہ عام تحریر ہو جاتی ہے۔', 'H2 makes a large heading and H3 a small one. ¶ turns it back into normal text.'],
                    ['.tools [title=List]', 'فہرست', 'Lists', '• نقطوں والی اور 1. نمبروں والی فہرست بناتا ہے۔ ❝ اقتباس کے لیے ہے۔', '• makes a bulleted list and 1. a numbered one. ❝ is for a quotation.'],
                    ['.tools [title=Link]', 'Link', 'Link', 'لفظ چنیں، Link دبائیں، پتہ چسپاں کریں اور OK دبائیں۔', 'Select some words, press Link, paste the address and press OK.'],
                    ['.tools [title=Image]', 'Image', 'Image', 'تحریر کے درمیان تصویر لگاتا ہے۔', 'Puts a picture inside the text.'],
                    ['.tools [title="Clear formatting"]', 'Clear', 'Clear', 'چنے ہوئے لفظوں سے موٹا، ترچھا وغیرہ ہٹا دیتا ہے۔', 'Removes bold, italic and similar styles from the selected words.'],
                ], ['clip' => 'main [data-langs]']],
            ],
            'tips' => [
                ['واٹس ایپ یا ورڈ سے تحریر کاپی کر کے سیدھی یہاں چسپاں کر سکتے ہیں۔', 'You can copy text from WhatsApp or Word and paste it straight in.'],
                ['محفوظ کیے بغیر صفحہ چھوڑیں تو پینل پہلے پوچھ لیتا ہے۔', 'If you leave without saving, the panel asks you first.'],
            ]],
    ];

    $status = ['[name=status]', 'حالت', 'Status', 'رابطہ کرنے کے بعد حالت بدلیں: رابطہ ہو گیا، منظور یا بند۔ پھر محفوظ کریں۔', 'After you have been in touch, change the status to Contacted, Accepted or Closed, then save.'];
    $reply = ['main a[href^="tel:"]', 'فون اور واٹس ایپ', 'Call and WhatsApp', 'ایک بٹن سے فون ملائیں یا واٹس ایپ کھولیں۔', 'One press calls the person or opens WhatsApp.'];
    $delete = ['main form[data-confirm]', 'حذف', 'Delete', 'فالتو اندراج مٹاتا ہے۔ پہلے تصدیق پوچھی جاتی ہے، کیونکہ یہ واپس نہیں آ سکتا۔', 'Removes an entry you do not need. It asks first, because this cannot be undone.'];
    foreach (inboxes() as $key => $m) {
        $app = $key === 'applications';
        $topics[$key] = ['group' => 'inbox', 'icon' => $m['icon'], 'title' => [$m['ur'], $m['en']], 'open' => $key, 'needs' => $key,
            'intro' => $app
                ? ['ویب سائٹ کا آن لائن داخلہ فارم بھرنے والوں کی درخواستیں یہاں آتی ہیں۔', 'Applications from the online admission form on the website arrive here.']
                : ['رابطہ کے صفحے سے بھیجے گئے پیغامات یہاں آتے ہیں۔', 'Messages sent from the Contact page arrive here.'],
            'shots' => [
                ["$key-list", $key, ['فہرست', 'The list'], [
                    ['.rowline .dot', 'نیا', 'New', 'یہ نشان بتاتا ہے کہ اندراج نیا ہے اور ابھی کسی نے اس پر کام نہیں کیا۔', 'This mark means the entry is new and nobody has dealt with it yet.'],
                    ['.rowline:nth-child(3) a', 'نام', 'Name', 'پوری تفصیل دیکھنے کے لیے نام دبائیں۔', 'Press the name to see all the details.'],
                    ['.rowline .status', 'حالت', 'Status', 'اس وقت کام کہاں تک پہنچا ہے۔', 'How far the work has gone.'],
                ]],
                ["$key-item", "$key/1", $app ? ['ایک درخواست', 'One application'] : ['ایک پیغام', 'One message'], [
                    ['main dl', 'تفصیل', 'Details', $app ? 'طالب علم کی وہ معلومات جو فارم میں بھری گئیں۔' : 'بھیجنے والے کا نام، رابطہ اور پورا پیغام۔', $app ? 'What was filled in about the student.' : 'The sender’s name, contact details and full message.'],
                    $reply, $status, $delete,
                ]],
            ],
            'tips' => $app ? [['داخلے بند ہوں تو ترتیبات میں «آن لائن داخلہ فارم» بند کر دیں۔', 'When admissions close, an admin can turn off the online form in Settings.']] : []];
    }

    foreach (modules() as $key => $m) {
        $topics[$key] = ['group' => 'content', 'icon' => $m['icon'], 'title' => [$m['ur'], $m['en']], 'open' => $key, 'needs' => $key, 'intro' => MODULE_INTRO[$key],
            'shots' => [
                ["$key-list", $key, ['فہرست', 'The list'], [
                    ['main a[href$="/new"]', 'نیا شامل کریں', 'Add new', 'نیا اندراج بنانے کے لیے یہ دبائیں۔', 'Press this to make a new entry.'],
                    ['main [name=q]', 'تلاش', 'Search', 'عنوان کا کوئی لفظ لکھ کر Enter دبائیں۔', 'Type a word from the title and press Enter.'],
                    ['.rowline > a', 'ترمیم', 'Edit', 'کسی اندراج کو بدلنے کے لیے اس کا نام دبائیں۔', 'Press an entry’s name to change it.'],
                    ['.rowline button.status', 'شائع یا مسودہ', 'Live or draft', 'ایک بار دبانے سے اندراج ویب سائٹ سے چھپ جاتا ہے، دوبارہ دبانے سے واپس آ جاتا ہے۔', 'One press hides the entry from the website. Press again to bring it back.'],
                    ['.rowline form[data-confirm]', 'حذف', 'Delete', 'ہمیشہ کے لیے مٹا دیتا ہے۔ صرف چھپانا ہو تو مسودہ کر دیں۔', 'Removes it for good. To hide it only, make it a draft instead.'],
                ]],
                ["$key-form", $key === 'gallery' ? 'gallery/new' : "$key/1", ['اندراج کا فارم', 'The form'], [
                    ['.a-tabs', 'اردو / English', 'Urdu / English', 'دونوں زبانیں الگ ٹیب میں ہیں۔ پہلے اردو لکھیں، پھر English دبا کر انگریزی۔', 'Each language has its own tab. Fill in one, then the other.'],
                    ...field_points($m['fields'], $key),
                    ['.savebar .a-switch', 'ویب سائٹ پر شائع', 'Published on the website', 'آن ہو تو سب کو نظر آئے گا۔ بند ہو تو مسودہ رہے گا۔', 'On means everyone can see it. Off keeps it as a draft.'],
                    ['.savebar button.btn-a', 'محفوظ کریں', 'Save', 'آخر میں یہ ضرور دبائیں، ورنہ تبدیلی محفوظ نہیں ہوگی۔', 'Always press this at the end, or your changes are not kept.'],
                ]],
            ],
            'tips' => MODULE_TIPS[$key] ?? []];
    }

    $topics['media'] = ['group' => 'content', 'icon' => 'image', 'title' => ['فائلیں', 'Media files'], 'open' => 'media', 'needs' => 'media',
        'intro' => ['ویب سائٹ پر اپ لوڈ ہونے والی ہر تصویر، ویڈیو اور پی ڈی ایف یہاں جمع ہوتی ہے۔', 'Every picture, video and PDF uploaded to the website is kept here.'],
        'shots' => [['media', 'media', ['فائلیں دیکھیں اور اپ لوڈ کریں', 'See and upload files'], [
            ['main .uploader label', 'اپ لوڈ', 'Upload', 'تصویر (JPG، PNG، WebP)، ویڈیو (MP4، WebM، MOV) یا پی ڈی ایف چنیں۔', 'Choose a picture (JPG, PNG, WebP), a video (MP4, WebM, MOV) or a PDF.'],
            ['main .panel a[target]', 'دیکھیں', 'Open', 'فائل دبائیں تو پوری کھل جاتی ہے۔', 'Press a file to open it in full.'],
            ['main [data-copy]', 'لنک کاپی', 'Copy link', 'فائل کا لنک کاپی ہو جاتا ہے، جسے واٹس ایپ یا کسی تحریر میں لگا سکتے ہیں۔', 'Copies the file’s link, to use on WhatsApp or in an article.'],
            ['main form[data-confirm]', 'حذف', 'Delete', 'فائل ہمیشہ کے لیے مٹ جاتی ہے۔', 'Removes the file for good.'],
        ]]],
        'tips' => [['جو فائل کسی مضمون یا صفحے میں لگی ہو اسے حذف نہ کریں، ورنہ وہاں خالی جگہ رہ جائے گی۔', 'Do not delete a file that an article or page still uses, or an empty space is left there.']]];

    $topics['roles'] = ['group' => 'admin', 'icon' => 'key', 'title' => ['کردار و اختیارات', 'Roles and permissions'], 'open' => 'roles', 'needs' => 'admin',
        'intro' => ['کردار طے کرتا ہے کہ مینیجر کیا کر سکتا ہے۔ پہلے کردار بنائیں، پھر وہ کردار مینیجر کو دیں۔', 'A role decides what a manager can do. Make the role first, then give it to a manager.'],
        'shots' => [
            ['roles-list', 'roles', ['کرداروں کی فہرست', 'The list of roles'], [
                ['main a[href$="/new"]', 'نیا کردار', 'New role', 'نیا کردار بنانے کے لیے یہ دبائیں۔', 'Press this to make a new role.'],
                ['.rowline > a', 'کردار', 'Role', 'نام کے نیچے وہ حصے لکھے ہیں جن کی اجازت ہے۔ بدلنے کے لیے دبائیں۔', 'The sections it allows are listed under its name. Press to change it.'],
                ['.rowline .status', 'صارف', 'Users', 'کتنے لوگوں کے پاس یہ کردار ہے۔', 'How many people have this role.'],
                ['.rowline form[data-confirm]', 'حذف', 'Delete', 'جو کردار کسی کے پاس ہو وہ حذف نہیں ہوتا۔', 'A role that someone still has cannot be deleted.'],
            ]],
            ['roles-form', 'roles/1', ['اجازتیں چنیں', 'Choose what is allowed'], [
                ['field:name', 'کردار کا نام', 'Role name', 'آسان نام رکھیں، جیسے «بلاگ مینیجر»۔', 'Use a clear name, such as “Blog manager”.'],
                ['.perm thead th:nth-child(2)', 'دیکھنا', 'View', 'مینیجر یہ حصہ صرف دیکھ سکے گا۔ کوئی اور اجازت دیں تو یہ خود مل جاتی ہے۔', 'The manager can only look at the section. Any other permission includes this one.'],
                ['.perm thead th:nth-child(3)', 'نیا بنانا', 'Create', 'نیا اندراج شامل کر سکے گا۔', 'Can add new entries.'],
                ['.perm thead th:nth-child(4)', 'ترمیم', 'Edit', 'پہلے سے موجود اندراج بدل سکے گا۔', 'Can change existing entries.'],
                ['.perm thead th:nth-child(5)', 'حذف', 'Delete', 'اندراج مٹا سکے گا۔ یہ اجازت سوچ سمجھ کر دیں۔', 'Can delete entries. Give this one with care.'],
                ['.savebar button.btn-a', 'محفوظ کریں', 'Save', 'اس کردار والے ہر مینیجر پر نئی اجازتیں فوراً لاگو ہو جاتی ہیں۔', 'The new permissions apply at once to every manager with this role.'],
            ]],
        ],
        'tips' => [['صارفین، کردار اور ترتیبات صرف ایڈمن کے لیے ہیں۔ یہ کسی مینیجر کو نہیں ملتے۔', 'Users, Roles and Settings are for admins only. No manager can reach them.']]];

    $topics['users'] = ['group' => 'admin', 'icon' => 'users', 'title' => ['صارفین', 'Users'], 'open' => 'users', 'needs' => 'admin',
        'intro' => ['پینل استعمال کرنے والوں کے اکاؤنٹ۔ ایڈمن سب کچھ کر سکتا ہے، مینیجر صرف وہ جو اس کے کردار میں ہو۔', 'Accounts for the people who use the panel. An admin can do everything, a manager only what the role allows.'],
        'shots' => [
            ['users-list', 'users', ['صارفین کی فہرست', 'The list of users'], [
                ['main a[href$="/new"]', 'نیا صارف', 'New user', 'نئے شخص کا اکاؤنٹ بنائیں۔', 'Make an account for a new person.'],
                ['.rowline > a', 'صارف', 'User', 'نام دبا کر تفصیل، کردار یا پاس ورڈ بدلیں۔', 'Press a name to change the details, role or password.'],
                ['.rowline .status', 'قسم', 'Type', 'ایڈمن ہے یا کون سا کردار ہے۔ اکاؤنٹ بند ہو تو «بند» لکھا آتا ہے۔', 'Shows Admin or the person’s role. A closed account shows “Off”.'],
                ['.rowline form[data-confirm]', 'حذف', 'Delete', 'اکاؤنٹ مٹا دیتا ہے۔ آپ اپنا اکاؤنٹ حذف نہیں کر سکتے۔', 'Deletes the account. You cannot delete your own.'],
            ]],
            ['users-form', 'users/2', ['صارف کا فارم', 'The user form'], [
                ['field:name', 'نام', 'Name', 'صارف کا نام۔', 'The person’s name.'],
                ['field:email', 'ای میل', 'Email', 'وہ اسی ای میل سے لاگ اِن کرے گا۔', 'They sign in with this email.'],
                ['field:password', 'پاس ورڈ', 'Password', 'کم از کم ۱۰ حروف۔ صارف پاس ورڈ بھول جائے تو یہاں نیا لکھ دیں۔', 'At least 10 characters. If someone forgets theirs, set a new one here.'],
                ['field:type', 'قسم', 'Type', 'مینیجر چنیں۔ ایڈمن صرف اسے بنائیں جسے پورا اختیار دینا ہو۔', 'Choose Manager. Pick Admin only for someone who should have full control.'],
                ['field:role_id', 'مینیجر کا کردار', 'Manager’s role', 'وہ کردار چنیں جو آپ نے بنایا ہے۔', 'Choose a role you have made.'],
                ['field:active', 'اکاؤنٹ فعال', 'Account is active', 'کوئی ادارہ چھوڑ دے تو اسے بند کر دیں۔ وہ لاگ اِن نہیں کر سکے گا۔', 'Turn this off when someone leaves. They can no longer sign in.'],
                ['.savebar button.btn-a', 'محفوظ کریں', 'Save', 'محفوظ کریں، پھر ای میل اور پاس ورڈ اس شخص کو دے دیں۔ وہ اپنے اکاؤنٹ میں جا کر پاس ورڈ بدل لے۔', 'Save, then give the person the email and password. They can change the password under My account.'],
            ]],
        ]];

    $groups = [];
    foreach (setting_groups() as $i => [$ur, $en, $fields]) $groups[] = ["settings-$i", 'settings', [$ur, $en], field_points($fields, 'settings'), ['clip' => 'main section.panel:nth-of-type(' . ($i + 1) . ')']];
    $topics['settings'] = ['group' => 'admin', 'icon' => 'gear', 'title' => ['ترتیبات', 'Settings'], 'open' => 'settings', 'needs' => 'admin',
        'intro' => ['لوگو، فون نمبر، سوشل میڈیا اور سرورق کی باتیں یہاں سے بدلتی ہیں۔ صفحے کے نیچے «ترتیبات محفوظ کریں» دبانا نہ بھولیں۔', 'Logos, phone number, social media and home page text are changed here. Remember to press “Save settings” at the bottom.'],
        'shots' => $groups];

    return $topics;
}

function guide_groups(): array
{
    return ['start' => ['یہاں سے شروع کریں', 'Start here'], 'inbox' => ['موصول', 'Received'], 'content' => ['مواد', 'Content'], 'admin' => ['انتظام', 'Administration']];
}

/** Managers see only the topics that their role lets them use. */
function guide_visible(): array
{
    return array_filter(guide_topics(), fn($t) => match ($t['needs'] ?? '') {
        '' => true,
        'admin' => user()['type'] === 'admin',
        default => can($t['needs']),
    });
}

function guide_page(string $key): never
{
    $topics = guide_visible();
    if ($key === '') admin_page('guide', ['title' => t('گائیڈ لائن', 'Guideline'), 'topics' => $topics]);
    $topic = $topics[$key] ?? redirect('/admin/guide');
    $keys = array_keys($topics);
    $at = array_search($key, $keys, true);
    admin_page('guide_topic', ['title' => t(...$topic['title']), 'topic' => $topic, 'topics' => $topics, 'before' => $keys[$at - 1] ?? null, 'after' => $keys[$at + 1] ?? null]);
}
