<?php
/**
 * Every content type in one place. The database tables, the admin lists and
 * the admin forms are all generated from this array, so a new content type or
 * field is one entry here plus a higher SCHEMA_VERSION in schema.php.
 *
 * Field: [type, Urdu label, English label, options]
 * Types: text, textarea, rich, image, pdf, video, date, number, select, bool, slug
 * 'tr' => true makes the field bilingual (name_ur, name_en).
 */
const ACTIONS = ['view' => ['دیکھنا', 'View'], 'create' => ['نیا بنانا', 'Create'], 'edit' => ['ترمیم', 'Edit'], 'delete' => ['حذف', 'Delete']];

function modules(): array
{
    static $m;
    return $m ??= [
        'posts' => ['ur' => 'بلاگ', 'en' => 'Blog posts', 'one' => 'Blog post', 'icon' => 'pen', 'order' => 'published_at DESC, id DESC', 'public' => 'blog', 'fields' => [
            'title' => ['text', 'عنوان', 'Title', ['tr' => true, 'required' => true]],
            'slug' => ['slug', 'لنک', 'Link (slug)'],
            'category' => ['text', 'موضوع', 'Category', ['tr' => true]],
            'author' => ['text', 'مصنف', 'Author', ['tr' => true]],
            'cover' => ['image', 'تصویر', 'Cover image'],
            'excerpt' => ['textarea', 'خلاصہ', 'Summary', ['tr' => true]],
            'body' => ['rich', 'مضمون', 'Article', ['tr' => true]],
            'published_at' => ['date', 'تاریخ', 'Date'],
        ]],
        'columnists' => ['ur' => 'کالم نگار', 'en' => 'Columnists', 'one' => 'Columnist', 'icon' => 'feather', 'order' => 'sort, id', 'public' => 'columnists', 'fields' => [
            'title' => ['text', 'نام', 'Name', ['tr' => true, 'required' => true]],
            'slug' => ['slug', 'لنک', 'Link (slug)'],
            'role' => ['text', 'حیثیت', 'Role', ['tr' => true]],
            'cover' => ['image', 'تصویر', 'Photo'],
            'body' => ['rich', 'تعارف', 'About the columnist', ['tr' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'magazines' => ['ur' => 'رسالہ عرفان', 'en' => 'Irfan magazine', 'one' => 'Issue', 'icon' => 'book', 'order' => 'published_at DESC, id DESC', 'public' => 'magazine', 'fields' => [
            'title' => ['text', 'عنوان', 'Title', ['tr' => true, 'required' => true]],
            'slug' => ['slug', 'لنک', 'Link (slug)'],
            'issue' => ['text', 'شمارہ', 'Issue (e.g. Vol 1, No 1)', ['tr' => true]],
            'cover' => ['image', 'سرورق', 'Cover'],
            'file' => ['pdf', 'پی ڈی ایف', 'PDF file'],
            'body' => ['rich', 'فہرست و تعارف', 'Contents and introduction', ['tr' => true]],
            'published_at' => ['date', 'تاریخ', 'Date'],
        ]],
        'videos' => ['ur' => 'ویڈیوز', 'en' => 'Videos', 'one' => 'Video', 'icon' => 'play', 'order' => 'featured DESC, sort, id DESC', 'public' => 'videos', 'fields' => [
            'title' => ['text', 'عنوان', 'Title', ['tr' => true, 'required' => true]],
            'youtube' => ['text', 'یوٹیوب لنک', 'YouTube link', ['ltr' => true]],
            'file' => ['video', 'یا ویڈیو اپ لوڈ کریں', 'Or upload a video'],
            'cover' => ['image', 'تصویر', 'Thumbnail (optional for YouTube)'],
            'category' => ['text', 'موضوع', 'Category', ['tr' => true]],
            'excerpt' => ['textarea', 'تفصیل', 'Description', ['tr' => true]],
            'featured' => ['bool', 'سرورق پر نمایاں', 'Feature on home page'],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'departments' => ['ur' => 'شعبہ جات', 'en' => 'Departments', 'one' => 'Department', 'icon' => 'arch', 'order' => 'sort, id', 'public' => 'departments', 'fields' => [
            'title' => ['text', 'نام', 'Name', ['tr' => true, 'required' => true]],
            'slug' => ['slug', 'لنک', 'Link (slug)'],
            'excerpt' => ['textarea', 'خلاصہ', 'Summary', ['tr' => true]],
            'cover' => ['image', 'تصویر', 'Image'],
            'body' => ['rich', 'تفصیل', 'Details', ['tr' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'courses' => ['ur' => 'کورسز', 'en' => 'Courses', 'one' => 'Course', 'icon' => 'cap', 'order' => 'sort, id', 'public' => 'courses', 'fields' => [
            'title' => ['text', 'نام', 'Name', ['tr' => true, 'required' => true]],
            'duration' => ['text', 'مدت', 'Duration', ['tr' => true]],
            'schedule' => ['text', 'اوقات', 'Classes', ['tr' => true]],
            'kind' => ['select', 'قسم', 'Type', ['options' => ['regular' => ['باقاعدہ شعبہ', 'Regular'], 'short' => ['مختصر کورس', 'Short course']]]],
            'excerpt' => ['textarea', 'تفصیل', 'Description', ['tr' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'admission_rules' => ['ur' => 'داخلہ شرائط', 'en' => 'Admission rules', 'one' => 'Admission rule', 'icon' => 'check', 'order' => 'sort, id', 'public' => 'admissions', 'fields' => [
            'title' => ['text', 'شعبہ', 'Department', ['tr' => true, 'required' => true]],
            'age' => ['text', 'عمر', 'Age', ['tr' => true]],
            'fee' => ['text', 'ماہانہ فیس', 'Monthly fee', ['tr' => true]],
            'dates' => ['text', 'داخلے کی تاریخ', 'Admission dates', ['tr' => true]],
            'body' => ['rich', 'اہلیت و شرائط', 'Eligibility', ['tr' => true]],
            'documents' => ['textarea', 'کاغذات (ہر سطر میں ایک)', 'Documents (one per line)', ['tr' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'books' => ['ur' => 'کتب خانہ', 'en' => 'Library', 'one' => 'Book', 'icon' => 'books', 'order' => 'sort, id DESC', 'public' => 'library', 'fields' => [
            'title' => ['text', 'نام', 'Title', ['tr' => true, 'required' => true]],
            'author' => ['text', 'مصنف / مترجم', 'Author or translator', ['tr' => true]],
            'cover' => ['image', 'سرورق', 'Cover'],
            'file' => ['pdf', 'پی ڈی ایف', 'PDF file'],
            'excerpt' => ['textarea', 'تعارف', 'About the book', ['tr' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'notices' => ['ur' => 'اعلانات', 'en' => 'Notices', 'one' => 'Notice', 'icon' => 'bell', 'order' => 'pinned DESC, published_at DESC, id DESC', 'public' => 'notices', 'fields' => [
            'title' => ['text', 'عنوان', 'Title', ['tr' => true, 'required' => true]],
            'body' => ['rich', 'تفصیل', 'Details', ['tr' => true]],
            'file' => ['pdf', 'پی ڈی ایف', 'PDF file'],
            'pinned' => ['bool', 'سب سے اوپر', 'Keep at the top'],
            'published_at' => ['date', 'تاریخ', 'Date'],
        ]],
        'gallery' => ['ur' => 'تصویری گیلری', 'en' => 'Gallery', 'one' => 'Photo', 'icon' => 'image', 'order' => 'sort, id DESC', 'public' => 'gallery', 'fields' => [
            'title' => ['text', 'عنوان', 'Caption', ['tr' => true, 'required' => true]],
            'cover' => ['image', 'تصویر', 'Photo', ['required' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'faqs' => ['ur' => 'عام سوالات', 'en' => 'FAQs', 'one' => 'Question', 'icon' => 'help', 'order' => 'sort, id', 'public' => 'admissions', 'fields' => [
            'title' => ['text', 'سوال', 'Question', ['tr' => true, 'required' => true]],
            'body' => ['rich', 'جواب', 'Answer', ['tr' => true]],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
        'pages' => ['ur' => 'صفحات', 'en' => 'Pages', 'one' => 'Page', 'icon' => 'file', 'order' => 'sort, id', 'public' => 'page', 'fields' => [
            'title' => ['text', 'عنوان', 'Title', ['tr' => true, 'required' => true]],
            'slug' => ['slug', 'لنک', 'Link (slug)'],
            'cover' => ['image', 'تصویر', 'Image'],
            'body' => ['rich', 'مواد', 'Content', ['tr' => true]],
            'in_menu' => ['bool', 'مینیو میں دکھائیں', 'Show in the menu'],
            'sort' => ['number', 'ترتیب', 'Order'],
        ]],
    ];
}

/** Inboxes: visitors fill these, staff read them. */
function inboxes(): array
{
    return [
        'applications' => ['ur' => 'داخلہ درخواستیں', 'en' => 'Admission applications', 'icon' => 'inbox'],
        'messages' => ['ur' => 'پیغامات', 'en' => 'Messages', 'icon' => 'mail'],
    ];
}

/** Everything a role can be given access to: name => allowed actions. */
function permission_map(): array
{
    $map = array_fill_keys(array_keys(modules()), array_keys(ACTIONS));
    foreach (array_keys(inboxes()) as $i) $map[$i] = ['view', 'edit', 'delete'];
    $map['media'] = ['view', 'create', 'delete'];
    return $map;
}

function module_label(string $key): array
{
    $all = modules() + inboxes() + ['media' => ['ur' => 'فائلیں', 'en' => 'Media files']];
    return [$all[$key]['ur'] ?? $key, $all[$key]['en'] ?? $key];
}

/** Settings screen: group => fields. */
function setting_groups(): array
{
    $logos = ['options' => ['ur' => ['اردو لوگو', 'Urdu logo'], 'en' => ['انگریزی لوگو', 'English logo'], 'both' => ['دونوں لوگو', 'Both logos'], 'auto' => ['زبان کے مطابق خود بدلے', 'Follow the page language']]];
    return [
        ['لوگو', 'Logos', [
            'logo_ur' => ['image', 'اردو لوگو', 'Urdu logo', ['trim' => true]],
            'logo_en' => ['image', 'انگریزی لوگو', 'English logo', ['trim' => true]],
            'logo_nav' => ['select', 'اوپر والے مینیو میں کون سا لوگو دکھائیں', 'Logo in the top menu', $logos],
            'logo_foot' => ['select', 'فوٹر میں کون سا لوگو دکھائیں', 'Logo in the footer', $logos],
        ]],
        ['رابطہ', 'Contact', [
            'phone' => ['text', 'فون / واٹس ایپ', 'Phone and WhatsApp', ['ltr' => true]],
            'email' => ['text', 'ای میل', 'Email', ['ltr' => true]],
            'address' => ['text', 'پتہ', 'Address', ['tr' => true]],
        ]],
        ['سوشل میڈیا', 'Social media', [
            'youtube' => ['text', 'یوٹیوب', 'YouTube', ['ltr' => true]],
            'facebook' => ['text', 'فیس بک', 'Facebook', ['ltr' => true]],
            'instagram' => ['text', 'انسٹاگرام', 'Instagram', ['ltr' => true]],
            'tiktok' => ['text', 'ٹک ٹاک', 'TikTok', ['ltr' => true]],
        ]],
        ['سرورق', 'Home page', [
            'tagline' => ['text', 'نعرہ', 'Tagline', ['tr' => true]],
            'hero' => ['textarea', 'تعارفی جملہ', 'Opening line', ['tr' => true]],
            'admissions_open' => ['bool', 'آن لائن داخلہ فارم کھلا رکھیں', 'Accept online admission forms'],
            'show_fees' => ['bool', 'ویب سائٹ پر فیس دکھائیں', 'Show fees on the website'],
            'features' => ['textarea', 'نمایاں خصوصیات', 'Distinctive features', ['tr' => true]],
        ]],
        ['مہتمم', 'Director', [
            'director' => ['text', 'نام', 'Name', ['tr' => true]],
            'director_photo' => ['image', 'تصویر', 'Photo'],
            'director_quote' => ['textarea', 'سرورق پر اقتباس', 'Quote on the home page', ['tr' => true]],
        ]],
        ['تعاون', 'Support', [
            'donation' => ['textarea', 'بینک / ایزی پیسہ تفصیل (خالی ہو تو نظر نہیں آئے گی)', 'Bank or Easypaisa details (hidden while empty)', ['tr' => true]],
        ]],
        ['نماز و تاریخ', 'Prayer times and date', [
            'lat' => ['text', 'عرض بلد', 'Latitude', ['ltr' => true]],
            'lng' => ['text', 'طول بلد', 'Longitude', ['ltr' => true]],
            'hijri_offset' => ['number', 'ہجری تاریخ میں فرق (دن)', 'Hijri date adjustment in days'],
        ]],
    ];
}
