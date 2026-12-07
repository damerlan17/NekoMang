<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $data = $request->validate([
            'rating' => [
                'required',
                'integer',
                'between:1,5',
            ],
            'comment' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'rating.required' =>
                'Выберите оценку произведения.',
            'rating.integer' =>
                'Оценка должна быть целым числом.',
            'rating.between' =>
                'Оценка должна быть от 1 до 5.',
            'comment.string' =>
                'Отзыв должен содержать текст.',
            'comment.max' =>
                'Отзыв не должен превышать 2000 символов.',
        ]);

        $request->user()->reviews()->updateOrCreate(
            [
                'manga_id' => $manga->id,
            ],
            [
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        return redirect(
            route('manga.show', [
                'manga' => $manga->slug,
            ]) . '#reviews'
        )->with(
            'success',
            'Спасибо! Ваша оценка и отзыв сохранены.'
        );
    }

    public function destroy(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->user()
            ->reviews()
            ->where('manga_id', $manga->id)
            ->delete();

        return redirect(
            route('manga.show', [
                'manga' => $manga->slug,
            ]) . '#reviews'
        )->with(
            'success',
            'Оценка и отзыв удалены.'
        );
    }
}
