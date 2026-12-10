<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\ChapterPage;
use App\Models\Manga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CatalogContentSeeder extends Seeder
{
    // Авторские аннотации и подписи к ознакомительным иллюстрациям.
    private const BOOKS = [
        'naruto' => ['#c76528', 'Наруто Удзумаки мечтает стать Хокаге. Но прежде чем деревня признает его, ему предстоит научиться работать с Саскэ и Сакурой, выполнять задания команды и отвечать за друзей.', 'Коноха', 'Команда Какаси', 'Повязка ниндзя', 'Экзамен на чунина', 'Путь к признанию'],
        'one-piece' => ['#206684', 'Монки Д. Луффи отправляется в море за сокровищем Гол Д. Роджера. По дороге он собирает команду, и у каждого нового спутника оказывается собственная причина идти до конца Гранд-Лайн.', 'Ист-Блю', 'Соломенная шляпа', 'Пиратская команда', 'Гранд-Лайн', 'Свобода в море'],
        'attack-on-titan' => ['#81543e', 'Эрен, Микаса и Армин выросли за стенами, которые отделяют людей от титанов. После прорыва стены привычная жизнь рушится. Чтобы узнать, что находится снаружи, друзьям приходится самим выйти на передовую.', 'Город у стены', 'Эрен и Микаса', 'Разведкорпус', 'Ворота', 'Мир снаружи'],
        'solo-leveling' => ['#574585', 'Сон Джину берётся за опасные рейды, хотя его способности едва позволяют выжить в подземелье. После встречи с загадочной системой он получает редкую для охотника возможность развиваться с каждым новым испытанием.', 'Врата', 'Отряд охотников', 'Двойное подземелье', 'Система заданий', 'Новый уровень'],
        'death-note' => ['#594755', 'Лайт Ягами подбирает тетрадь с правилами на внутренней стороне обложки. Когда он проверяет её силу, смерти начинают складываться в закономерность. Детектив L пытается вычислить человека, который считает себя судьёй.', 'На школьном дворе', 'Имя на листе', 'Правила тетради', 'Расследование L', 'Цена решения'],
        'demon-slayer' => ['#336e64', 'Вернувшись домой с гор, Тандзиро находит свою семью погибшей, а сестру Нэдзуко — превращённой в демона. Он вступает на путь истребителя, чтобы защитить сестру и отыскать способ вернуть ей человеческую жизнь.', 'Заснеженный склон', 'Брат и сестра', 'Обучение мечу', 'Корпус истребителей', 'Дорога Нэдзуко'],
    ];

    public function run(): void
    {
        $disk = Storage::disk('public');
        foreach (Manga::with('chapters.pages')->get() as $book) {
            $info = self::BOOKS[$book->slug] ?? ['#40596a', $book->description, 'Начало пути', 'Знакомство', 'Перекрёсток', 'Встреча', 'Новый день'];
            if (isset(self::BOOKS[$book->slug])) {
                $book->description = $info[1];
            }
            if (!$book->cover || !$disk->exists($book->cover)) {
                $source = public_path("nekomang/img/{$book->slug}.jpg");
                $id = $book->id;
                $book->cover = is_file($source) ? "covers/catalog-$id.jpg" : "covers/catalog-$id.svg";
                $disk->put($book->cover, is_file($source) ? file_get_contents($source) : $this->illustration($book, $info, 1, 0));
            }
            $book->save();
            $chapters = $book->chapters;
            if ($chapters->isEmpty()) {
                $chapters->push(Chapter::create(['manga_id' => $book->id, 'number' => 1, 'title' => 'Ознакомительный выпуск']));
            }
            foreach ($chapters as $chapter) {
                $pages = $chapter->pages;
                if ($pages->isEmpty()) {
                    for ($n = 1; $n <= 5; $n++) {
                        $pages->push(new ChapterPage(['chapter_id' => $chapter->id, 'page_number' => $n]));
                    }
                }
                foreach ($pages as $page) {
                    if ($page->image_path && !str_starts_with($page->image_path, 'demo/') && $disk->exists($page->image_path)) continue;
                    $page->image_path = "demo/book-{$book->id}/{$chapter->id}/{$page->page_number}.svg";
                    $disk->put($page->image_path, $this->illustration($book, $info, $page->page_number, (int) $chapter->number));
                    $page->save();
                }
            }
        }
    }

    private function illustration(Manga $book, array $info, int $page, int $chapter): string
    {
        $accent = $info[0];
        $title = htmlspecialchars($book->title, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $caption = $info[2 + (($page + max(0, $chapter - 1) - 1) % 5)];
        $angle = ($page - 3) * 5;
        $sun = 110 + ($page * 73 + $chapter * 31) % 560;
        $motifs = [
            'naruto' => '<path d="M225 510q175-110 350 0l-18 83q-157-75-314 0z" fill="#222"/><rect x="322" y="490" width="156" height="70" rx="14" fill="#bbb"/><path d="M360 532q72-55 67-8q-8 26-35 9q-12-17 10-19" fill="none" stroke="#222" stroke-width="8"/>',
            'death-note' => '<path d="M265 443l220-30 68 200-230 40z" fill="#181619" stroke="#eee" stroke-width="6"/><text x="311" y="507" fill="#eee" font-size="29" transform="rotate(-8 311 507)">DEATH NOTE</text>',
            'solo-leveling' => '<path d="M270 640V510q0-200 130-205q130 5 130 205v130z" fill="#282036" stroke="#bea8ff" stroke-width="13"/><path d="M348 640l39-114-21-26 64-96-23 96 24 24z" fill="#baa4ef"/>',
            'demon-slayer' => '<path d="M280 611Q402 466 553 319Q505 418 306 628z" fill="#eee" stroke="#262528" stroke-width="5"/><path d="M264 600l55 45m-26-26l-65 76" stroke="#222" stroke-width="18"/>',
            'one-piece' => '<path d="M215 575h368l-89 84H301z" fill="#292322"/><path d="M400 350v226m0-204l-131 171h131m15-162l108 152H415" fill="#f3e7c7" stroke="#292322" stroke-width="8"/>',
            'attack-on-titan' => '<path d="M170 640V438l460-68v270z" fill="#c6b6a4" stroke="#272321" stroke-width="8"/><path d="M325 640V525q66-105 132 0v115z" fill="#332b29"/><path d="M170 478l460-65m-460 111l460-56" stroke="#66594d" stroke-width="5"/>',
        ];
        $motif = $motifs[$book->slug] ?? '<path d="M255 638l146-244 145 244z" fill="#eadfc5"/><path d="M401 394l-28 160 173 84z" fill="#615b58"/>';
        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="800" height="1100" viewBox="0 0 800 1100">
        <defs><pattern id="dots" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.6" fill="#fff" opacity=".26"/></pattern></defs>
        <rect width="800" height="1100" fill="#f2ede3"/><g font-family="Arial,sans-serif" fill="#201e20">
        <text x="48" y="72" font-size="22" letter-spacing="3">NEKOMANG / ОЗНАКОМИТЕЛЬНЫЙ ВЫПУСК</text>
        <rect x="47" y="112" width="706" height="640" fill="{$accent}"/><rect x="47" y="112" width="706" height="640" fill="url(#dots)"/>
        <circle cx="{$sun}" cy="290" r="75" fill="#e7d4ad"/><path d="M47 679l142-105 139 71 205-129 220 121v115H47z" fill="#292529"/>
        <g transform="rotate({$angle} 400 530)">{$motif}</g>
        <text x="48" y="840" font-size="37" font-weight="bold">{$caption}</text><text x="48" y="913" font-size="26">{$title}</text>
        <path d="M48 970h704" stroke="#201e20"/><text x="48" y="1018" font-size="22">Иллюстрация NekoMang</text><text x="740" y="1018" text-anchor="end" font-size="24">{$page}</text></g></svg>
        SVG;
    }
}
