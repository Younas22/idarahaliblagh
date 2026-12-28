<?php
declare(strict_types=1);

/**
 * The columnists supplied by the institution. Each is added once: at install, or when a site older than
 * its SCHEMA_VERSION (the last value; 2 when left out) is upgraded. After that they are edited in the admin panel.
 */
function seed_columnists(int $from = 0): void
{
    foreach ([
        ['jahangir-hanif', 'جہانگیر حنیف', 'Jahangir Hanif',
            ['جہانگیر حنیف پیشے کے اعتبار سے چارٹرڈ اکاؤنٹنٹ ہیں۔ علومِ دینیہ اور فلسفے سے ان کا تعلق ذاتی ذوق اور جستجو کا ہے۔ عربی زبان سیکھنے اور دینی علوم کے بنیادی مآخذ تک رسائی میں انھیں اپنے اساتذہ کی خصوصی شفقت اور رہنمائی حاصل رہی۔ فلسفے سے ان کا شغف الاستاذ احمد جاوید صاحب کے دروس میں شرکت سے پروان چڑھا، اور انھی کے لیکچرز کی بدولت اور ذاتی مطالعے سے وہ اس کی مبادیات سے واقف ہوئے۔ اصولِ دین کے چند موضوعات، بالخصوص خبرِ واحد اور تفہیمِ کلام، پر وہ اپنا فہم قلم بند کر چکے ہیں۔ علم العلم (Epistemology) اور علم الحقیقت (Ontology) ان کی دلچسپی کے خاص میدان ہیں، اور وہ انھی پر مزید کام کا ارادہ رکھتے ہیں۔'],
            ['Jahangir Hanif is a chartered accountant by profession, drawn to the religious sciences and philosophy by personal interest and inquiry. Learning Arabic and reaching the primary sources of the religious sciences came with the special kindness and guidance of teachers. An interest in philosophy grew through attending the lessons of Ustad Ahmad Javaid, whose lectures, together with private study, opened up its fundamentals. Jahangir Hanif has written on several topics in the principles of religion, in particular the solitary report (khabar al-wahid) and the understanding of speech. Epistemology and ontology are the fields of special interest, with further work on both intended.']],
        ['samiullah-bukhari', 'سمیع اللہ بخاری', 'Samiullah Bukhari',
            ['سمیع اللہ بخاری کا تعلیمی پس منظر فلسفے اور ادب کا ہے۔ وہ پیشے کے اعتبار سے ذاتی کاروبار سے وابستہ ہیں، تاہم علمی و فکری مشاغل سے ان کا تعلق برابر قائم ہے۔ فلسفے کے بنیادی سوالات ان کی دلچسپی کا خاص محور ہیں، اور ان کے باب میں اکابر مفکرین کے افکار کا مطالعہ و تفہیم ان کی علمی جستجو کا حصہ ہے۔ فلسفے کے ساتھ ساتھ ادب سے بھی شغف رکھتے ہیں۔ ان کے فلسفیانہ تأملات اور ادبی تحریریں مختلف جرائد میں شائع ہوتی رہتی ہیں۔'],
            ['Samiullah Bukhari has an academic background in philosophy and literature, and runs a private business while keeping up scholarly and intellectual pursuits. The fundamental questions of philosophy are the main interest, and studying what the great thinkers have said about them is part of that inquiry. Literature is an equal attachment. Samiullah Bukhari’s philosophical reflections and literary writings appear in various journals.']],
        ['muhammad-arslan', 'محمد ارسلان', 'Muhammad Arslan',
            ['محمد ارسلان حافظ اور فاضل درس نظامی ہیں، دینی علوم کی تدریس کرتے ہیں اور پیشے کے اعتبار سے تجارت سے وابستہ ہیں۔ دینی علوم کے ساتھ ساتھ فلسفے اور ادب سے بھی بطورِ طالب علم گہرا شغف رکھتے ہیں۔ مذہب، فلسفہ اور شاعری ان کی دلچسپی کے خاص میدان ہیں، اور مذہبی علوم میں قرآنیات ان کے مطالعے کا بالخصوص محور ہے۔'],
            ['Muhammad Arslan is a hafiz and a graduate of the Dars-e-Nizami who teaches the religious sciences and works in trade by profession. Alongside the religious sciences comes a deep interest, as a student, in philosophy and literature. Religion, philosophy and poetry are the fields of special interest, and within the religious sciences the main focus of study is the Qur’an.']],
        ['arafat-fani', 'عرفات فانی', 'Arafat Fani',
            ['عرفات فانی فزکس میں پی ایچ ڈی کر رہے ہیں۔ سائنسی علوم کے ساتھ ساتھ دینی علوم سے بھی گہرا شغف رکھتے ہیں۔ دینی مدارس میں علماء سے باضابطہ طور پر درس نظامی کی کتب پڑھ رکھی ہیں۔ ان کی علمی دلچسپیوں کا خاص محور فلسفۂ سائنس، علمِ کلام اور جدید الحاد (New Atheism) ہے۔ بالخصوص جدید الحادی فکر، اس کے فلسفیانہ مقدمات اور مذہب و سائنس کے باہمی تعلق کا مطالعہ اور تجزیہ ان کے علمی مشاغل میں شامل ہے۔'],
            ['Arafat Fani is a doctoral student in physics with a deep interest in the religious sciences as well as the natural ones, and has formally studied the books of the Dars-e-Nizami with scholars in religious seminaries. The philosophy of science, theology (kalam) and New Atheism are the main scholarly interests, in particular the study and analysis of modern atheist thought, its philosophical premises, and the relationship between religion and science.']],
        ['basit-pitafi', 'باسط پتافی', 'Basit Pitafi',
            ['باسط پتافی مدرسے کے طالب علم ہیں لہذا روایتی علوم پڑھتے پڑھاتے ہیں خصوصا قرآنیات میں دلچسپی رکھتے ہیں اور متعدد موضوعات پر مضامین لکھ چکے ہیں۔', 'اس کے علاوہ زبان و ادب سے بھی گہرا شغف رکھتے ہیں کیونکہ خود شاعر بھی ہیں، ان کا کچھ کلام "ریختہ" پر بھی موجود ہے۔', 'اس کے پہلو بہ پہلو زبان سے دلچسپی کے سبب لسانیات، ہرمینیات (Hermeneutics)، ادبی تنقید اور فلسفہء زبان (Philosophy of Language) ان کے مرکزی موضوعات میں سے ہیں۔'],
            ['Basit Pitafi is a madrasa student who studies and teaches the traditional sciences, with a particular interest in the study of the Qur’an, and has written articles on many subjects.', 'Language and literature are also a deep interest: Basit Pitafi is a poet, and some of the poems can be read on Rekhta.', 'From this interest in language come the central subjects: linguistics, hermeneutics, literary criticism and the philosophy of language.']],
        ['muhammad-saqib', 'محمد ثاقب', 'Muhammad Saqib',
            ['علمِ کلام ان کی دلچسپی کا میدان ہے اور اس فن پر متعدد مضامین تحریر کر چکے ہیں۔ اسی کے ساتھ رد الحاد ان کی علمی سرگرمیوں کا خاص میدان ہے، جس پر انھوں نے خصوصی مضامین بھی لکھے ہیں۔ امام زاہد الکوثریؒ کی علمیات کے مترجم ہیں، نیز ڈاکٹر حمزہ محمد وسیم البکری کی کتب اور محاضرات کی ترجمانی بھی کرتے ہیں۔ ان کی علمی کاوشوں میں "نور الیقین فی تبیین اہل سنت المعتبرین"، "انجینئر محمد علی مرزا جہلمی کون ہے؟" اور "کتاب السنہ شیخ زاہد الکوثری کی نظر میں" شامل ہیں۔'],
            ['Muhammad Saqib is interested in theology (kalam) and has written many articles on it. The refutation of atheism is a special area of scholarly work, and the subject of dedicated articles. Muhammad Saqib translates the scholarly works of Imam Zahid al-Kawthari, and also renders the books and lectures of Dr Hamza Muhammad Waseem al-Bakri. These scholarly efforts include “Nur al-Yaqin fi Tabyin Ahl Sunnat al-Mu‘tabarin”, “Who is Engineer Muhammad Ali Mirza Jhelumi?” and “Kitab al-Sunnah in the view of Shaykh Zahid al-Kawthari”.'], 5],
        ['maimoona-babar', 'میمونہ بابر', 'Maimoona Babar',
            ['میمونہ بابر حافظۂ قرآن ہیں اور درسِ نظامی کی تحصیل کر چکی ہیں۔ دینی تعلیم کے ساتھ ساتھ انھوں نے بی اے بھی کیا ہے۔ مترجم ہیں اور قرآنیات، تاریخ اور تہذیب ان کی علمی دلچسپی کے خاص میدان ہیں۔'],
            ['Maimoona Babar is a hafiza of the Qur’an and has completed the Dars-e-Nizami, along with a BA. She is a translator, and her main scholarly interests are Qur’anic studies, history and civilisation.'], 7],
    ] as $i => $columnist) {
        [$slug, $nameUr, $nameEn, $bioUr, $bioEn] = $columnist;
        if (($columnist[5] ?? 2) <= $from || val('SELECT id FROM columnists WHERE slug=?', [$slug])) continue;
        insert('columnists', [
            'slug' => $slug, 'title_ur' => $nameUr, 'title_en' => $nameEn, 'role_ur' => 'مضمون نگار', 'role_en' => 'Columnist', 'cover' => seed_photo("columnists/" . ($i + 1) . '.webp', "$slug.webp"),
            'body_ur' => '<p>' . implode('</p><p>', $bioUr) . '</p>', 'body_en' => '<p>' . implode('</p><p>', $bioEn) . '</p>', 'sort' => (int) val('SELECT COALESCE(MAX(sort), 0) + 1 FROM columnists'),
        ]);
    }
}

/** The client spells the name Pitafi; earlier entries on the site said Patafi, or used the older name Abdul Basit. */
function fix_pitafi_spelling(): void
{
    foreach (modules() as $table => $m) {
        foreach (array_keys(columns($m['fields'])) as $col) {
            if (str_ends_with($col, '_en')) q("UPDATE `$table` SET `$col` = REPLACE(`$col`, 'Patafi', 'Pitafi') WHERE `$col` LIKE '%Patafi%'");
        }
    }
    q("UPDATE columnists SET slug='basit-pitafi' WHERE slug IN ('basit-patafi', 'abdul-basit')");
    q("UPDATE columnists SET body_en = REPLACE(body_en, 'Abdul Basit', 'Basit Pitafi') WHERE slug='basit-pitafi'");
}

/** Puts a picture from the project into the uploads folder, so the admin panel can manage it like any other. */
function seed_photo(string $file, string $name): string
{
    $tmp = tempnam(sys_get_temp_dir(), 'seed');
    try {
        copy(ROOT . "/assets/img/$file", $tmp);
        return store_upload($tmp, $name, 'image')['path'];
    } catch (Throwable $e) {
        error_log("Seed photo $file: " . $e->getMessage());
        return '';
    } finally {
        if (is_file($tmp)) unlink($tmp);
    }
}
