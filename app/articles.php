<?php
declare(strict_types=1);

/**
 * Articles the client sent for publishing, each under the SCHEMA_VERSION that adds it.
 * An article is added to the blog once; after that it is edited, or deleted, in the admin panel.
 * The text is in app/articles/<slug>.html and the picture in assets/img/articles/<slug>.jpg.
 */
const ARTICLES = [
    3 => ['slug' => 'hurmat-e-qahwa',
        'title_ur' => 'حرمتِ قہوہ کے بارے میں غلط فہمیاں', 'title_en' => 'Misconceptions about the prohibition of coffee',
        'category_ur' => 'فقہ', 'category_en' => 'Fiqh', 'author_ur' => 'عرفات فانی', 'author_en' => 'Arafat Fani',
        'excerpt_ur' => 'علماء کبھی کافی کی حرمت پر متفق نہیں تھے۔ یہ ایک شدید فقہی اختلاف تھا، جس میں اکثریت جواز کی قائل تھی۔',
        'excerpt_en' => 'Scholars never agreed that coffee was forbidden. It was an intense legal dispute, in which the majority held it to be permissible.',
        'published_at' => '2026-12-26'],
    4 => ['slug' => 'aini-hukmrani',
        'title_ur' => 'آئینی حکمرانی اور ہماری تاریخی روایت', 'title_en' => 'Constitutional rule and our historical tradition',
        'category_ur' => 'سیاست و تاریخ', 'category_en' => 'Politics and history', 'author_ur' => 'وحید مراد', 'author_en' => 'Waheed Murad',
        'excerpt_ur' => 'اب سوال یہ ہے کہ ہمیں ایک طاقتور حکمران چاہیے یا ایک طاقتور آئین؟',
        'excerpt_en' => 'The question now is whether we want a powerful ruler or a powerful constitution.',
        'published_at' => '2026-12-26'],
    6 => ['slug' => 'tehzeeb-tameer-jamaliyat-1',
        'title_ur' => 'تہذیب، تعمیر اور جمالیات: برصغیر کے تاریخی و ثقافتی تناظر میں (قسط اول)', 'title_en' => 'Civilisation, architecture and aesthetics in the history and culture of the subcontinent (Part 1)',
        'category_ur' => 'تہذیب و ثقافت', 'category_en' => 'Civilisation and culture', 'author_ur' => 'میمونہ بابر', 'author_en' => 'Maimoona Babar',
        'excerpt_ur' => 'عمارت ایک ایسی دستاویز ہے جسے کوئی بھی راہ گیر پڑھ سکتا ہے۔',
        'excerpt_en' => 'A building is a document that any passer-by can read.',
        'published_at' => '2026-12-27'],
    8 => ['slug' => 'riwayat-aur-jadeed-uloom',
        'title_ur' => 'روایت اور جدید علوم: تطبیق کی ضرورت یا آزادانہ ارتقا؟', 'title_en' => 'Tradition and modern knowledge: a need to reconcile, or independent evolution?',
        'category_ur' => 'فکر و فلسفہ', 'category_en' => 'Thought and philosophy', 'author_ur' => 'وحید مراد', 'author_en' => 'Waheed Murad',
        'excerpt_ur' => 'سماجی ہم آہنگی کے لیے فکری یکسانیت ضروری نہیں۔',
        'excerpt_en' => 'Social harmony does not require uniformity of thought.',
        'published_at' => '2026-12-28'],
    9 => ['slug' => 'zawal-e-saltanat-1',
        'title_ur' => 'زوالِ سلطنت سے زوالِ اقدار تک: انیسویں صدی کے مسلم برصغیر میں تعلیمی و تہذیبی انحطاط (قسط اول)',
        'title_en' => 'From the fall of an empire to the fall of values: educational and cultural decline in the nineteenth-century Muslim subcontinent (Part 1)',
        'category_ur' => 'تاریخ و تعلیم', 'category_en' => 'History and education', 'author_ur' => 'محمد ارسلان', 'author_en' => 'Muhammad Arslan',
        'excerpt_ur' => 'انیسویں صدی کا آغاز برصغیر کے مسلمانوں کےلئے سیاسی بے یقینی، معاشی زوال اور نفسیاتی اکھاڑ پچھاڑ کا دور تھا۔',
        'excerpt_en' => 'For the Muslims of the subcontinent, the nineteenth century opened as an age of political uncertainty, economic decline and psychological upheaval.',
        'published_at' => '2026-12-28'],
    10 => ['slug' => 'sainsi-inqilab-1',
        'title_ur' => 'سائنسی انقلاب کی مابعد الطبیعاتی بنیادیں (قسط اول)', 'title_en' => 'The metaphysical foundations of the scientific revolution (Part 1)',
        'category_ur' => 'فلسفہ و سائنس', 'category_en' => 'Philosophy and science', 'author_ur' => 'سمیع اللہ بخاری', 'author_en' => 'Samiullah Bukhari',
        'excerpt_ur' => 'گراں خواب مغرب تاریک دور سے بیدار ہو رہا تھا۔',
        'excerpt_en' => 'How a mathematical view of the universe, from Copernicus to Descartes and Hobbes, reshaped the idea of knowledge.',
        'published_at' => '2026-12-28'],
    12 => ['slug' => 'khutuwat-ush-shaitan-1',
        'title_ur' => 'خطوات الشیطان: خط نمبر ۱', 'title_en' => 'The Screwtape Letters by C. S. Lewis: Letter 1, in Urdu translation',
        'category_ur' => 'گوشۂ ادب', 'category_en' => 'Literary corner', 'author_ur' => 'سمیع اللہ بخاری', 'author_en' => 'Samiullah Bukhari',
        'excerpt_ur' => 'سی ایس لیوس کی کتاب سے پہلا خط، ترجمہ: سمیع اللہ بخاری۔',
        'excerpt_en' => 'The first letter from the book by C. S. Lewis, translated into Urdu by Samiullah Bukhari.',
        'published_at' => '2026-12-29'],
    14 => ['slug' => 'makan-ki-nafi',
        'title_ur' => 'خالقِ کائنات کے لیے مکان کی نفی اور اس پر وارد ہونے والے اعتراض کا کلامی جائزہ', 'title_en' => 'The Creator is beyond place: a theological answer to an objection',
        'category_ur' => 'علمِ کلام', 'category_en' => 'Theology (kalam)', 'author_ur' => 'محمد ثاقب', 'author_en' => 'Muhammad Saqib',
        'excerpt_ur' => '"مکان" کا لزوم صرف مادی دنیا اور مخلوقات تک محدود ہے، جب کہ ذاتِ حق اس سے منزہ ہے۔',
        'excerpt_en' => 'Being in a place is necessary only for the material world and created things; the Divine Being is free of it.',
        'published_at' => '2026-12-30'],
    15 => ['slug' => 'takween-e-alam',
        'title_ur' => 'مسئلۂ تکوینِ عالم اور امرِ ’’کُن‘‘', 'title_en' => 'The bringing of the world into being, and the command “Be”',
        'category_ur' => 'علمِ کلام', 'category_en' => 'Theology (kalam)', 'author_ur' => 'محمد ثاقب', 'author_en' => 'Muhammad Saqib',
        'excerpt_ur' => 'اللہ تعالیٰ کی مخلوقات کا وجود کس طرح ہوتا ہے؟ امام اشعریؒ، جمہور احناف اور امام سرخسیؒ و امام بزدویؒ کے اقوال۔',
        'excerpt_en' => 'How do created things come to exist? The views of Imam al-Ash‘ari, the majority of the Hanafis, and Imams al-Sarakhsi and al-Bazdawi.',
        'published_at' => '2026-12-30'],
    16 => ['slug' => 'lafz-maa-se-ijtinab',
        'title_ur' => 'ذات و صفات کے تعلق میں لفظ "مع" سے اجتناب کی حکمت', 'title_en' => 'Why scholars avoid the word “with” for the Divine Being and His attributes',
        'category_ur' => 'علمِ کلام', 'category_en' => 'Theology (kalam)', 'author_ur' => 'محمد ثاقب', 'author_en' => 'Muhammad Saqib',
        'excerpt_ur' => 'امام ابو شکور سالمی رحمہ اللہ نے صفاتِ الٰہیہ کے اثبات کے ضمن میں ایک نہایت دقیق اور اصولی نکتہ بیان کیا ہے۔',
        'excerpt_en' => 'A precise point from Imam Abu Shakur al-Salimi on how to speak of the Divine attributes.',
        'published_at' => '2026-12-30'],
    17 => ['slug' => 'iman-e-istidlali',
        'title_ur' => 'ایمانِ استدلالی اور دلیلِ عقلی: علامہ خادمی رحمہ اللہ کے تأمل کی علمی توضیح', 'title_en' => 'Reasoned faith and rational proof: explaining a remark by Allamah al-Khadimi',
        'category_ur' => 'علمِ کلام', 'category_en' => 'Theology (kalam)', 'author_ur' => 'محمد ثاقب', 'author_en' => 'Muhammad Saqib',
        'excerpt_ur' => 'علمِ عقائد میں ایک اہم بحث یہ ہے کہ کیا ایمان کے صحیح ہونے کے لیے ہر اعتقادی مسئلے پر عقلی دلیل کا قائم کرنا ضروری ہے؟',
        'excerpt_en' => 'Does sound faith require a rational proof for every article of belief? The Maturidi view, with the notes of Shaykh Saif Ali al-Asri.',
        'published_at' => '2026-12-30'],
    18 => ['slug' => 'khutuwat-ush-shaitan-2',
        'title_ur' => 'خطوات الشیطان: خط نمبر ۲', 'title_en' => 'The Screwtape Letters by C. S. Lewis: Letter 2, in Urdu translation',
        'category_ur' => 'گوشۂ ادب', 'category_en' => 'Literary corner', 'author_ur' => 'سمیع اللہ بخاری', 'author_en' => 'Samiullah Bukhari',
        'excerpt_ur' => 'سی ایس لیوس کی کتاب سے دوسرا خط، ترجمہ: سمیع اللہ بخاری۔',
        'excerpt_en' => 'The second letter from the book by C. S. Lewis, translated into Urdu by Samiullah Bukhari.',
        'published_at' => '2026-12-31'],
];

/** The introduction to the book came after its first letter was live: put it above the letter and move the post to گوشۂ ادب. */
function add_screwtape_intro(): void
{
    $slug = 'khutuwat-ush-shaitan-1';
    $letter = '<h2>خط نمبر ۱</h2>';
    $full = file_get_contents(ROOT . "/app/articles/$slug.html");
    $intro = substr($full, $start = strpos($full, '<h2>'), strpos($full, $letter) - $start);
    q("UPDATE posts SET category_ur='گوشۂ ادب', category_en='Literary corner' WHERE slug=?", [$slug]);
    q("UPDATE posts SET body_ur = REPLACE(body_ur, ?, ?) WHERE slug=? AND body_ur NOT LIKE '%کتاب کا تعارف%'", [$letter, $intro . $letter, $slug]);
}

function seed_articles(int $from = 0): void
{
    foreach (ARTICLES as $version => $a) {
        if ($version <= $from || val('SELECT id FROM posts WHERE slug=?', [$a['slug']])) continue;
        insert('posts', $a + [
            'cover' => seed_photo("articles/{$a['slug']}.jpg", "{$a['slug']}.jpg"),
            'body_ur' => file_get_contents(ROOT . "/app/articles/{$a['slug']}.html"), 'body_en' => '',
        ]);
    }
}
