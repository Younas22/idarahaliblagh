<?php
declare(strict_types=1);

/** First content of the site, exactly as supplied by the institution. Runs once, at install. */
function seed(): void
{
    $yt = 'https://www.youtube.com/watch?v=0ov25MrnvVU';
    $p = fn(string ...$x) => '<p>' . implode('</p><p>', $x) . '</p>';
    $today = date('Y-m-d');

    foreach ([
        'phone' => '03035068499',
        'email' => 'idarahalibalaghofficialalibala@gmail.com',
        'address_ur' => 'شفقت گارڈن، صمدانی روڈ، صادق آباد، پاکستان',
        'address_en' => 'Shafqat Garden, Samdani Road, Sadiqabad, Pakistan',
        'youtube' => 'https://www.youtube.com/@idarahalibalaghofficialalibala',
        'facebook' => 'https://www.facebook.com/share/1ZnuCynQJL/',
        'instagram' => 'https://www.instagram.com/drhlblgsdq?hvrq=amlzcTJ0bmFlMGFn',
        'tiktok' => 'https://www.tiktok.com/@idara_al_iblagh?_r=1&_t=ZS-9CPUb6jROPR',
        'tagline_ur' => 'علم، تعلیم اور خدمت',
        'tagline_en' => 'Knowledge, education and service',
        'hero_ur' => 'صادق آباد کا ایک علمی اور دینی مرکز، جہاں قرآن و سنت کی تعلیم عصرِ حاضر کی علمی ضرورتوں کے ساتھ دی جاتی ہے۔',
        'hero_en' => 'A centre of Islamic learning in Sadiqabad, where the Qur’an and Sunnah are taught alongside the scholarly needs of the present age.',
        'admissions_open' => '1',
        'features_ur' => 'ادارہ قرآنِ کریم کی تعلیم سے لے کر اعلیٰ دینی علوم تک ایک مربوط اور منظم تعلیمی نظام پیش کرتا ہے۔',
        'features_en' => 'The Idarah offers a coherent and well-ordered system of education, from the teaching of the Holy Qur’an to the higher religious sciences.',
        'director_ur' => 'محمد ارسلان اویسی',
        'director_en' => 'Muhammad Arslan Owaisi',
        'director_quote_ur' => 'علم دین کی امانت ہے اور اس کی خدمت ایک عظیم ذمہ داری۔',
        'director_quote_en' => 'Religious knowledge is a trust, and serving it is a great responsibility.',
        'lat' => '28.3062', 'lng' => '70.1307', 'hijri_offset' => '-1',
    ] as $k => $v) save_setting($k, $v);

    /* ---- Pages ---- */
    $pages = [
        ['about', 'تعارف و مقاصد', 'Introduction and objectives',
            $p('ادارہ الابلاغ ایک علمی اور دینی مرکز ہے جس کا مقصد دینِ اسلام کی ابدی تعلیمات کو نسلِ نو کے قلوب و اذہان تک پہنچانا ہے، اور ان کی فکری، اخلاقی اور علمی تربیت کرنا ہے۔', 'یہ ادارہ اس عزم کے ساتھ قائم ہوا ہے کہ یہاں قرآن و سنت کی روشنی میں ایسا نصاب فراہم کیا جائے گا جو طلباء کو دینی علوم میں راسخ کرنے کے ساتھ ساتھ انہیں عصرِ حاضر کی علمی و ادبی ضرورتوں سے بھی ہم آہنگ کرے۔')
            . '<h2>ادارے کی نمایاں خصوصیات</h2>' . $p('ادارہ قرآنِ کریم کی تعلیم سے لے کر اعلیٰ دینی علوم تک ایک مربوط اور منظم تعلیمی نظام پیش کرتا ہے۔ شعبۂ حفظ و ناظرہ میں قرآنِ کریم کی تعلیم صحتِ تلفظ اور اتقان کے ساتھ دی جاتی ہے، جب کہ مڈل تک کی اسکولنگ کے ذریعے دینی تعلیم کے ساتھ عصری مضامین کی بنیاد بھی مضبوط کی جاتی ہے۔', 'اس کے بعد درسِ نظامی کے تحت روایتی علومِ اسلامیہ کی معیاری تدریس کا اہتمام ہے، اور طلبہ و عام افراد کی ضرورت کے مطابق مختلف علمی و دینی کورسز بھی کرائے جاتے ہیں۔ علمی و فکری خدمت کے سلسلے میں ادارے کی جانب سے سہ ماہی «عرفان» شائع ہوتا ہے، جو تحقیقی اور تعلیمی مضامین کے ذریعے اہلِ علم اور قارئین کی رہنمائی کرتا ہے۔'),
            $p('Idarah al-Iblagh is a centre of learning and religious scholarship dedicated to conveying the timeless teachings of Islam to the hearts and minds of the rising generation and to nurturing them intellectually, morally and academically.', 'The institution was founded with the resolve to offer, in the light of the Qur’an and the Sunnah, a curriculum that grounds students firmly in the Islamic sciences while keeping them attuned to the scholarly and literary needs of the present age.')
            . '<h2>Distinctive features</h2>' . $p('The Idarah offers a coherent and well-ordered system of education, from the teaching of the Holy Qur’an to the higher religious sciences. In the Department of Hifz and Nazra, the Qur’an is taught with correct pronunciation and precision, while schooling up to the middle level strengthens the foundation in contemporary subjects alongside religious education.', 'This is followed by the Dars-e-Nizami, which provides standard instruction in the traditional Islamic sciences, and a variety of scholarly and religious courses are also offered according to the needs of students and the general public. In the service of scholarship and thought, the Idarah publishes the quarterly Irfan, which guides scholars and readers through research and educational articles.')],
        ['mission', 'مشن و مقصد', 'Mission and purpose',
            $p('ادارہ الابلاغ ایک علمی ادارہ ہے جس کا مقصد دینی، علمی، تعلیمی اور اصلاحی میدانوں میں تحقیق، ترجمہ اور اشاعت کے ذریعے خدمت انجام دینا ہے۔ ہمارا مشن یہ ہے کہ علم کو فہمِ دین، فکری پختگی اور اخلاقی اصلاح کا ذریعہ بنایا جائے، اور علمی دیانت اور سلیس اسلوب کے ساتھ ایسا مواد پیش کیا جائے جس سے اہلِ علم اور عام قارئین دونوں استفادہ کر سکیں۔', 'اس مقصد کے لیے ادارہ کلاسیکی عربی علمی متون کے معیاری اردو تراجم اور مستند تحقیقی و تعلیمی مواد کی تیاری کو اپنی ترجیح بناتا ہے، طلبہ اور علمی ذوق رکھنے والوں کے لیے ایک جدید اور باوقار کتب خانہ قائم کرنے کا عزم رکھتا ہے، اور ایک ریسرچ سینٹر کے ذریعے اسلاف کے علمی و فکری ورثے پر تحقیق و تدقیق کا سلسلہ جاری رکھنا چاہتا ہے۔', 'ساتھ ہی ہمارا ہدف ایسے اہلِ علم تیار کرنا ہے جو روایت سے جڑے ہوں اور عصرِ حاضر کے علمی و ادبی ذوق کے بھی حامل ہوں۔ آئیے، ادارے کے علمی، تعلیمی، دینی اور اصلاحی کاموں میں معاون بنیں۔'),
            $p('Idarah al-Iblagh is a scholarly institution whose purpose is to serve in the religious, scholarly, educational and reformative spheres through research, translation and publication. Our mission is to make knowledge a means of understanding the religion, intellectual maturity and moral reform, and to present material, with scholarly integrity and a clear, accessible style, from which both scholars and general readers may benefit.', 'To this end, the Idarah gives priority to producing standard Urdu translations of classical Arabic scholarly texts and authoritative research and educational material. It aspires to establish a modern and dignified library for students and lovers of learning, and, through a research centre, to continue the study and critical examination of the intellectual and scholarly heritage of our predecessors.', 'Our further aim is to prepare scholars who remain rooted in tradition while sharing the scholarly and literary sensibility of the present age. We invite you to join us and support the scholarly, educational, religious and reformative work of the Idarah.')],
        ['founder', 'بانی کا تعارف', 'About the founder',
            $p('محمد ارسلان قرآنِ کریم کے حافظ و قاری اور عالمِ دین ہیں۔ انہوں نے درسِ نظامی کی تکمیل کی اور اسی نصاب کی تدریس کے ساتھ وابستہ ہیں۔ فقہ، عربی زبان اور قرآنِ کریم ان کی تدریس کے بنیادی موضوعات ہیں، جب کہ مختلف علمی و دینی کورسز بھی وہ کامیابی سے پڑھا چکے ہیں۔', 'تدریس کے ساتھ ساتھ تحریر و ترجمہ ان کے علمی مشاغل کا حصہ ہے۔ ان کا مزاج یہ ہے کہ روایتی علوم کی گہرائی کو سلیس اور مؤثر اسلوب میں طلبہ تک پہنچایا جائے، تاکہ علم محض معلومات نہ رہے بلکہ فہم اور کردار کا حصہ بنے۔'),
            $p('Muhammad Arslan is a hafiz and qari of the Holy Qur’an and a scholar of the religion. He completed the Dars-e-Nizami and has remained engaged in teaching the same curriculum. Fiqh, the Arabic language and the Qur’an are the main subjects he teaches, and he has also taught a range of scholarly and religious courses with success.', 'Alongside teaching, writing and translation form part of his scholarly pursuits. His approach is to convey the depth of the traditional sciences to students in a clear and effective style, so that knowledge does not remain mere information but becomes part of understanding and character.')],
        ['director-message', 'پیغامِ مہتمم', 'Message from the director',
            $p('بسم اللہ الرحمن الرحیم', 'علم دین کی امانت ہے اور اس کی خدمت ایک عظیم ذمہ داری۔ ہمارے اسلاف نے اپنے علمی ورثے کو دیانت، گہرائی اور اخلاص کے ساتھ منتقل کیا، اور آج ہمارا فرض ہے کہ اسی روایت کو عصرِ حاضر کے تقاضوں کے مطابق سلیس اور مؤثر اسلوب میں اگلی نسلوں تک پہنچائیں۔', 'ہماری کوشش ہے کہ ادارہ علمی دیانت، تحقیق اور حسنِ تربیت کا ایسا مرکز بنے جہاں طلبہ قرآن و سنت اور علومِ اسلامیہ کی بنیادوں سے مضبوطی کے ساتھ جڑیں، اور علم ان کے لیے فہم، کردار اور خدمتِ خلق کا ذریعہ بنے۔', 'میں تمام اہلِ علم، طلبہ، اساتذہ اور دینی ذوق رکھنے والے احباب سے گزارش کرتا ہوں کہ اس علمی سفر میں ہمارے شریکِ کار بنیں اور اپنی دعاؤں اور مشوروں سے نوازتے رہیں۔ اللہ تعالیٰ ہمیں اخلاص، استقامت اور خدمتِ دین کی توفیق عطا فرمائے۔ آمین') . '<p><strong>محمد ارسلان</strong><br>مہتمم</p>',
            $p('In the name of God, the Most Gracious, the Most Merciful.', 'Religious knowledge is a trust, and serving it is a great responsibility. Our predecessors transmitted their scholarly heritage with integrity, depth and sincerity, and it is our duty today to carry the same tradition to coming generations in a clear and effective style, suited to the needs of our age.', 'It is our endeavour that the Idarah become a centre of scholarly integrity, research and sound upbringing, where students are firmly connected to the foundations of the Qur’an, the Sunnah and the Islamic sciences, and where knowledge becomes for them a source of understanding, character and service to humanity.', 'I request all scholars, students, teachers and friends with an interest in the religion to join us as partners on this scholarly journey and to favour us with their prayers and counsel. May God grant us sincerity, steadfastness and the ability to serve the religion. Amen.') . '<p><strong>Muhammad Arslan</strong><br>Director (Muhtamim)</p>'],
    ];
    foreach ($pages as $i => [$slug, $tu, $te, $bu, $be]) insert('pages', ['slug' => $slug, 'title_ur' => $tu, 'title_en' => $te, 'body_ur' => $bu, 'body_en' => $be, 'in_menu' => 1, 'sort' => $i + 1]);

    /* ---- Departments ---- */
    foreach ([
        ['hifz-nazra', 'حفظ و ناظرہ', 'Hifz and Nazra', 'قرآنِ کریم کی تعلیم صحتِ تلفظ اور اتقان کے ساتھ۔', 'The Qur’an taught with correct pronunciation and precision.',
            $p('شعبۂ ناظرہ میں تلفظ اور مخارجِ حروف کی رعایت کے ساتھ تعلیم کم از کم ایک سال میں مکمل کرائی جاتی ہے، جب کہ حفظِ قرآنِ کریم کا دورانیہ دو سے اڑھائی سال ہے۔'),
            $p('In Nazra, instruction with due regard for pronunciation and the points of articulation of the letters is completed in a minimum of one year. The memorisation of the Holy Qur’an takes two to two and a half years.')],
        ['school', 'عصری تعلیم', 'Contemporary education', 'مڈل تک اسکولنگ، دینی تعلیم کے ساتھ عصری مضامین کی مضبوط بنیاد۔', 'Schooling up to middle level, alongside religious education.',
            $p('مڈل تک کی اسکولنگ کے ذریعے دینی تعلیم کے ساتھ عصری مضامین کی بنیاد بھی مضبوط کی جاتی ہے۔'),
            $p('Schooling up to the middle level strengthens the foundation in contemporary subjects alongside religious education.')],
        ['dars-e-nizami', 'درسِ نظامی', 'Dars-e-Nizami', 'روایتی علومِ اسلامیہ کی چھ سالہ معیاری تدریس۔', 'Six years of standard instruction in the traditional Islamic sciences.',
            $p('درسِ نظامی کے تحت روایتی علومِ اسلامیہ کی معیاری تدریس کا اہتمام ہے۔ یہ نصاب چھ سالوں پر مشتمل ہے۔'),
            $p('The Dars-e-Nizami provides standard instruction in the traditional Islamic sciences and spans six years.')],
        ['short-courses', 'شارٹ کورسز', 'Short courses', 'عقائد، حدیث، سیرت، ترجمہ و تفسیر اور دیگر علمی کورسز۔', 'Beliefs, Hadith, Seerah, translation, tafsir and other courses.',
            $p('اصلاحی کورسز کے ذریعے عقائد و اعمال کی اصلاح پر توجہ دی جاتی ہے، جب کہ علمی کورسز میں الحاد کورس جیسے موضوعات شامل ہیں۔', 'اس کے علاوہ سیرت اور حدیث کے کورسز، ترجمۂ قرآن کے کورسز، اور ترجمۂ قرآن کے ساتھ تفسیر کے کورسز بھی ادارے کے نصاب کا حصہ ہیں، اور ان کے علاوہ چند دیگر کورسز بھی وقتاً فوقتاً منعقد کیے جاتے ہیں۔'),
            $p('Reformative courses attend to the correction of beliefs and practices, while the scholarly courses include subjects such as the course on atheism (ilhad).', 'Courses on the Seerah and Hadith, on the translation of the Qur’an, and on translation together with exegesis (tafsir) also form part of the curriculum, and a few other courses are held from time to time.')],
    ] as $i => [$slug, $tu, $te, $xu, $xe, $bu, $be]) insert('departments', ['slug' => $slug, 'title_ur' => $tu, 'title_en' => $te, 'excerpt_ur' => $xu, 'excerpt_en' => $xe, 'body_ur' => $bu, 'body_en' => $be, 'sort' => $i + 1]);

    /* ---- Courses ---- */
    foreach ([
        ['ناظرہ قرآن', 'Nazra Qur’an', 'کم از کم ۱ سال', 'At least 1 year', '', '', 'regular', 'تلفظ اور مخارجِ حروف کی رعایت کے ساتھ۔', 'With due regard for pronunciation and articulation.'],
        ['حفظِ قرآن', 'Hifz of the Qur’an', '۲ تا ۲.۵ سال', '2 to 2.5 years', '', '', 'regular', 'صحتِ تلفظ اور اتقان کے ساتھ مکمل حفظ۔', 'Complete memorisation with precision.'],
        ['درسِ نظامی', 'Dars-e-Nizami', '۶ سال', '6 years', '', '', 'regular', 'روایتی علومِ اسلامیہ کا مکمل نصاب۔', 'The full curriculum of the traditional Islamic sciences.'],
        ['عقائد و اعمال کورس', 'Beliefs and practices', '۴۰ دن', '40 days', 'روزانہ مسلسل کلاسیں', 'Continuous daily classes', 'short', 'عقائد و اعمال کی اصلاح کا کورس۔', 'A reformative course on beliefs and practices.'],
        ['حدیث کورس', 'Hadith course', 'تقریباً ۴۰ دن', 'About 40 days', '', '', 'short', '', ''],
        ['سیرت کورس', 'Seerah course', '۲ ماہ', '2 months', '', '', 'short', '', ''],
        ['الحاد کورس', 'Course on atheism (ilhad)', '۲ ماہ', '2 months', 'ہفتہ وار کلاسیں', 'Weekly classes', 'short', '', ''],
        ['ترجمۂ قرآن', 'Translation of the Qur’an', '۵ ماہ', '5 months', '', '', 'short', '', ''],
        ['تفسیرِ قرآن', 'Qur’anic exegesis (tafsir)', '۲.۵ سال', '2.5 years', '', '', 'short', 'ترجمے کے ساتھ تفصیلی تفسیر کا کورس۔', 'A detailed course on exegesis with translation.'],
    ] as $i => $c) insert('courses', array_combine(['title_ur', 'title_en', 'duration_ur', 'duration_en', 'schedule_ur', 'schedule_en', 'kind', 'excerpt_ur', 'excerpt_en', 'sort'], [...$c, $i + 1]));

    /* ---- Admission rules ---- */
    $docsU = "مکمل شدہ داخلہ فارم\nب فارم یا برتھ سرٹیفکیٹ کی نقل\nسرپرست کے شناختی کارڈ کی نقل\nپاسپورٹ سائز تصاویر";
    $docsE = "Completed admission form\nCopy of the B-Form or birth certificate\nCopy of the guardian’s national identity card\nPassport-size photographs";
    foreach ([
        ['ناظرہ', 'Nazra', 'کم از کم ۵ سال', 'At least 5 years', '۵۰۰ روپے', 'Rs 500', 'شوال کے آغاز سے، اور ضرورت کے مطابق سال بھر', 'From the beginning of Shawwal, and through the year as required',
            '<ul><li>کسی سابقہ تعلیم کی شرط نہیں</li><li>سرپرست کی رضامندی</li><li>بچے کی باقاعدہ حاضری کی پابندی</li></ul>', '<ul><li>No previous education required</li><li>Consent of the guardian</li><li>Commitment to regular attendance</li></ul>', $docsU, $docsE],
        ['حفظ', 'Hifz', '۶ تا ۱۲ سال بہتر', '6 to 12 years preferred', '۱٬۰۰۰ روپے', 'Rs 1,000', 'شوال کے آغاز سے، اور ضرورت کے مطابق سال بھر', 'From the beginning of Shawwal, and through the year as required',
            '<ul><li>ناظرہ قرآن درست تلفظ کے ساتھ مکمل ہو</li><li>اچھی صحت، صاف گفتگو اور مناسب یادداشت</li><li>داخلہ امتحان یا انٹرویو میں کامیابی</li><li>سرپرست کا حاضری اور گھر پر دہرائی میں تعاون کا تحریری عہد</li></ul>', '<ul><li>Nazra completed with correct pronunciation</li><li>Good health, clear speech and a suitable memory</li><li>Success in the admission test or interview</li><li>Guardian’s written undertaking on attendance and revision at home</li></ul>',
            $docsU . "\nسابقہ ادارے سے کارکردگی کی تصدیق (ہو تو مفید ہے)", $docsE . "\nConfirmation of performance from the previous institution (helpful)"],
        ['درسِ نظامی', 'Dars-e-Nizami', '۱۳ سال یا زائد', '13 years or above', '۲٬۰۰۰ روپے', 'Rs 2,000', 'یکم شوال تا ۱۵ ذیقعدہ', '1 Shawwal to 15 Dhu al-Qa’dah',
            '<ul><li>مڈل (آٹھویں جماعت) یا اس کے مساوی تعلیم</li><li>قرآنِ کریم درست پڑھ سکتا ہو</li><li>اردو روانی سے پڑھ سکتا ہو</li><li>تحریری امتحان اور زبانی انٹرویو</li><li>ادارے کے نظم و ضبط کی پابندی</li></ul>', '<ul><li>Middle level (Grade 8) or equivalent</li><li>Correct recitation of the Holy Qur’an</li><li>Fluent reading of Urdu</li><li>Written test and oral interview</li><li>Adherence to the discipline of the institution</li></ul>',
            $docsU . "\nمڈل یا مساوی تعلیم کی سند یا نتیجہ\nسابقہ ادارے کا کردار کا تصدیق نامہ", $docsE . "\nMiddle-level certificate or result\nCertificate of good character from the previous institution"],
    ] as $i => $r) insert('admission_rules', array_combine(['title_ur', 'title_en', 'age_ur', 'age_en', 'fee_ur', 'fee_en', 'dates_ur', 'dates_en', 'body_ur', 'body_en', 'documents_ur', 'documents_en', 'sort'], [...$r, $i + 1]));

    /* ---- FAQs, from the admission rules ---- */
    foreach ([
        ['ناظرہ میں داخلے کے لیے بچے کی عمر کتنی ہو؟', 'How old should a child be for Nazra?', 'عموماً کم از کم پانچ سال، اور کسی سابقہ تعلیم کی شرط نہیں۔', 'Generally at least five years. No previous education is required.'],
        ['کیا حفظ کے لیے امتحان ہوتا ہے؟', 'Is there a test for Hifz?', 'جی ہاں، داخلہ امتحان یا انٹرویو میں کامیابی ضروری ہے، اور ناظرہ قرآن درست تلفظ کے ساتھ مکمل ہو۔', 'Yes. The student must succeed in an admission test or interview and should have completed Nazra with correct pronunciation.'],
        ['درسِ نظامی کے لیے کم از کم تعلیم کیا ہے؟', 'What education is needed for the Dars-e-Nizami?', 'مڈل (آٹھویں جماعت) یا اس کے مساوی تعلیم۔', 'Middle level (Grade 8) or its equivalent.'],
        ['کیا سال کے دوران بھی داخلہ مل سکتا ہے؟', 'Can I apply during the year?', 'حفظ و ناظرہ میں ضرورت کے مطابق سال بھر داخلہ ممکن ہے۔ درسِ نظامی کے داخلے یکم شوال تا ۱۵ ذیقعدہ ہوتے ہیں۔', 'Hifz and Nazra accept students through the year as required. Dars-e-Nizami admissions run from 1 Shawwal to 15 Dhu al-Qa’dah.'],
    ] as $i => [$tu, $te, $bu, $be]) insert('faqs', ['title_ur' => $tu, 'title_en' => $te, 'body_ur' => $p($bu), 'body_en' => $p($be), 'sort' => $i + 1]);

    /* ---- Notices ---- */
    insert('notices', ['title_ur' => 'درسِ نظامی کے داخلے یکم شوال تا ۱۵ ذیقعدہ', 'title_en' => 'Dars-e-Nizami admissions: 1 Shawwal to 15 Dhu al-Qa’dah', 'body_ur' => $p('تحریری امتحان اور زبانی انٹرویو کے ذریعے داخلہ ہوگا۔'), 'body_en' => $p('Admission is by written test and oral interview.'), 'pinned' => 1, 'published_at' => $today]);
    insert('notices', ['title_ur' => 'حفظ و ناظرہ میں داخلے شوال کے آغاز سے', 'title_en' => 'Hifz and Nazra admissions from the beginning of Shawwal', 'body_ur' => $p('ضرورت کے مطابق سال بھر بھی داخلہ ممکن ہے۔'), 'body_en' => $p('Admission is also possible through the year as required.'), 'published_at' => $today]);

    seed_columnists();
    seed_articles();

    /* ---- Blog ---- */
    foreach ([
        ['hifz-admission-guide', 'حفظ میں داخلہ: والدین کے لیے رہنمائی', 'Hifz admission: a guide for parents', 'داخلہ', 'Admissions', 'عمر، شرائط، کاغذات اور گھر پر دہرائی: داخلے سے پہلے کیا جاننا ضروری ہے۔', 'Age, conditions, documents and revision at home: what to know before applying.',
            '<p>شعبۂ حفظ میں داخلے کے لیے عمر عموماً چھ سے بارہ سال کے درمیان بہتر سمجھی جاتی ہے۔</p><h2>طالب علم کی تیاری</h2><p>طالب علم ناظرہ قرآن درست تلفظ کے ساتھ مکمل کر چکا ہو، اچھی صحت، صاف گفتگو اور مناسب یادداشت کا حامل ہو، اور داخلہ امتحان یا انٹرویو میں کامیاب ہو۔</p><h2>سرپرست کی ذمہ داری</h2><p>سرپرست باقاعدہ حاضری اور گھر پر دہرائی میں تعاون کا تحریری عہد کریں۔</p>',
            '<p>The age of six to twelve years is generally considered suitable for the Department of Hifz.</p><h2>Preparing the student</h2><p>The student should have completed Nazra with correct pronunciation, be in good health, speak clearly, have a suitable memory, and succeed in the admission test or interview.</p><h2>The guardian’s part</h2><p>Guardians are asked to give a written undertaking to ensure regular attendance and to cooperate in revision at home.</p>'],
        ['quarterly-irfan', 'سہ ماہی «عرفان»: علمی و فکری خدمت', 'The quarterly Irfan: scholarship and thought', 'اشاعت', 'Publications', 'ادارے کا سہ ماہی رسالہ تحقیقی اور تعلیمی مضامین پیش کرتا ہے۔', 'The Idarah’s quarterly brings research and educational articles to its readers.',
            '<p>علمی و فکری خدمت کے سلسلے میں ادارے کی جانب سے سہ ماہی «عرفان» شائع ہوتا ہے، جو تحقیقی اور تعلیمی مضامین کے ذریعے اہلِ علم اور قارئین کی رہنمائی کرتا ہے۔</p>',
            '<p>In the service of scholarship and thought, the Idarah publishes the quarterly Irfan, which guides scholars and readers through research and educational articles.</p>'],
        ['courses-overview', 'چالیس دن سے چھ سال تک: ہمارے کورسز', 'From forty days to six years: our courses', 'تعلیم', 'Education', 'مختصر اصلاحی کورس سے مکمل درسِ نظامی تک، ہر کورس کی مدت ایک نظر میں۔', 'From a short reformative course to the full Dars-e-Nizami, every duration at a glance.',
            '<p>عقائد و اعمال کا اصلاحی کورس چالیس دن کا ہے اور اس کی کلاسیں مسلسل ہوتی ہیں۔ حدیث کا کورس بھی تقریباً چالیس دن کا ہے، جب کہ سیرت کورس دو ماہ کا ہے۔</p><p>الحاد کورس بھی دو ماہ کا ہے اور اس کی کلاسیں ہفتہ وار ہوتی ہیں۔ ترجمۂ قرآن کا کورس پانچ ماہ میں مکمل ہوتا ہے، اور تفسیرِ قرآن کا تفصیلی کورس اڑھائی سال میں پورا ہوتا ہے۔</p>',
            '<p>The reformative course on beliefs and practices lasts forty days, with continuous daily classes. The Hadith course also lasts approximately forty days, and the Seerah course two months.</p><p>The course on atheism lasts two months, with weekly classes. The course on the translation of the Qur’an is completed in five months, and the detailed course on exegesis takes two and a half years.</p>'],
    ] as [$slug, $tu, $te, $cu, $ce, $xu, $xe, $bu, $be]) insert('posts', ['slug' => $slug, 'title_ur' => $tu, 'title_en' => $te, 'category_ur' => $cu, 'category_en' => $ce, 'author_ur' => 'ادارہ الابلاغ', 'author_en' => 'Idarah al-Iblagh', 'excerpt_ur' => $xu, 'excerpt_en' => $xe, 'body_ur' => $bu, 'body_en' => $be, 'published_at' => $today]);

    /* ---- Videos: every entry uses the sample link the institution asked for ---- */
    foreach ([['نمونہ ویڈیو ۱', 'Sample video 1', 1], ['نمونہ ویڈیو ۲', 'Sample video 2', 0], ['نمونہ ویڈیو ۳', 'Sample video 3', 0]] as $i => [$tu, $te, $f])
        insert('videos', ['title_ur' => $tu, 'title_en' => $te, 'youtube' => $yt, 'category_ur' => 'بیان', 'category_en' => 'Lecture', 'featured' => $f, 'sort' => $i + 1]);

    /* ---- Ready-made roles for managers ---- */
    $all = array_keys(ACTIONS);
    insert('roles', ['name' => 'Content manager', 'permissions' => json_encode(array_fill_keys(['posts', 'magazines', 'videos', 'books', 'gallery', 'notices', 'media'], $all))]);
    insert('roles', ['name' => 'Admissions manager', 'permissions' => json_encode(['applications' => ['view', 'edit'], 'messages' => ['view', 'edit'], 'admission_rules' => ['view', 'edit'], 'faqs' => $all, 'notices' => $all])]);
}
