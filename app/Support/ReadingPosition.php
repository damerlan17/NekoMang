<?php

namespace App\Support;

use App\Models\ReadingProgress;

class ReadingPosition
{
    public static function from(?ReadingProgress $progress): ?array
    {
        $page = $progress?->chapterPage;
        $chapter = $page?->chapter;
        if (!$chapter || (int) $chapter->manga_id !== (int) $progress->manga_id) {
            return null;
        }
        $pages = $chapter->pages()->reorder('page_number')->pluck('id');
        $index = $pages->search(fn ($id) => (int) $id === (int) $page->id);
        if ($index === false) return null;
        return [
            'chapter' => rtrim(rtrim((string) $chapter->number, '0'), '.'),
            'page' => $index + 1,
            'total' => $pages->count(),
            'url' => route('reader.show', ['manga' => $progress->manga->slug, 'chapter' => $chapter->id, 'page' => $index + 1, 'resume' => (int) $progress->scroll_position]),
        ];
    }
}
