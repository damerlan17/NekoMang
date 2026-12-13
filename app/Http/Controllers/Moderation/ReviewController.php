<?php

namespace App\Http\Controllers\Moderation;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function destroy(
        Request $request,
        Review $review
    ): RedirectResponse {
        $request->validate([
            'confirmation' => [
                'required',
                'accepted',
            ],
        ], [
            'confirmation.required' =>
                'Подтвердите удаление отзыва.',
            'confirmation.accepted' =>
                'Подтвердите удаление отзыва.',
        ]);

        DB::transaction(function () use ($request, $review) {

            Role::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $actor = User::query()
                ->lockForUpdate()
                ->findOrFail($request->user()->id);

            abort_unless(
                $actor->canModerate(),
                403,
                'Недостаточно прав.'
            );

            $author = User::query()
                ->lockForUpdate()
                ->findOrFail($review->user_id);

            $target = Review::query()
                ->lockForUpdate()
                ->findOrFail($review->id);

            abort_unless(
                (int) $target->user_id === (int) $author->id,
                403
            );

            abort_unless(
                $actor->isAdmin() || $author->isReader(),
                403,
                'Модератор может удалять только отзывы читателей.'
            );

            $target->delete();

        }, 3);

        return back()->with(
            'success',
            'Отзыв успешно удалён.'
        );
    }
}
