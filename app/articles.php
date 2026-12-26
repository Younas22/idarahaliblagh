<?php
declare(strict_types=1);

/** Articles the client sent for publishing. Each is added to the blog once; after that it is edited in the admin panel. */
function seed_articles(): void
{
    if (val("SELECT id FROM posts WHERE slug='hurmat-e-qahwa'")) return;
    insert('posts', [
        'slug' => 'hurmat-e-qahwa',
        'title_ur' => 'حرمتِ قہوہ کے بارے میں غلط فہمیاں', 'title_en' => 'Misconceptions about the prohibition of coffee',
        'category_ur' => 'فقہ', 'category_en' => 'Fiqh',
        'author_ur' => 'عرفات فانی', 'author_en' => 'Arafat Fani',
        'cover' => seed_photo('articles/hurmat-e-qahwa.jpg', 'hurmat-e-qahwa.jpg'),
        'excerpt_ur' => 'علماء کبھی کافی کی حرمت پر متفق نہیں تھے۔ یہ ایک شدید فقہی اختلاف تھا، جس میں اکثریت جواز کی قائل تھی۔',
        'excerpt_en' => 'Scholars never agreed that coffee was forbidden. It was an intense legal dispute, in which the majority held it to be permissible.',
        'body_ur' => file_get_contents(ROOT . '/app/articles/hurmat-e-qahwa.html'), 'body_en' => '',
        'published_at' => '2026-12-26',
    ]);
}
