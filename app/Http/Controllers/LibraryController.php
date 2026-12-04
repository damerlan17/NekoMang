<?php

namespace App\Http\Controllers;

use App\Models\Library;
use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $statuses = Library::STATUSES;

        $status = $request->query('status', 'all');

        if (
            !is_string($status) ||
            ($status !== 'all' && !array_key_exists($status, $statuses))
        ) {
            $status = 'all';
        }

        $counts = $user->libraries()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = $counts->sum();

        $entries = $user->libraries()
            ->with([
                'manga' => function ($query) {
                    $query->withCount('chapters');
                },
            ])
            ->when(
                $status !== 'all',
                fn ($query) => $query->where('status', $status)
            )
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->appends(['status' => $status]);

        return view('library.index', [
            'user' => $user,
            'entries' => $entries,
            'statuses' => $statuses,
            'status' => $status,
            'counts' => $counts,
            'total' => $total,
        ]);
    }

    public function store(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in(array_keys(Library::STATUSES)),
            ],
        ], [
            'status.required' => 'Выберите статус чтения.',
            'status.in' => 'Выбран недопустимый статус.',
        ]);

        $entry = $request->user()
            ->libraries()
            ->updateOrCreate(
                ['manga_id' => $manga->id],
                ['status' => $validated['status']]
            );

        $message = $entry->wasRecentlyCreated
            ? 'Произведение добавлено в библиотеку.'
            : 'Статус чтения успешно изменён.';

        return back()->with('success', $message);
    }

    public function destroy(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->user()
            ->libraries()
            ->where('manga_id', $manga->id)
            ->delete();

        return back()->with(
            'success',
            'Произведение удалено из библиотеки.'
        );
    }
}
