<?php

namespace App\Http\Controllers\Moderation;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlockController extends Controller
{
    public function store(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorizeTarget($request->user(), $user);

        $data = $request->validate([
            'block_reason' => [
                'required',
                'string',
                'min:5',
                'max:500',
            ],
            'confirmation' => [
                'required',
                'accepted',
            ],
        ], [
            'block_reason.required' =>
                'Укажите причину блокировки.',
            'block_reason.min' =>
                'Причина должна содержать минимум 5 символов.',
            'block_reason.max' =>
                'Причина не должна превышать 500 символов.',
            'confirmation.required' =>
                'Подтвердите блокировку пользователя.',
            'confirmation.accepted' =>
                'Подтвердите блокировку пользователя.',
        ]);

        DB::transaction(function () use ($request, $user, $data) {

            $this->lockRoles();

            $actor = User::query()
                ->lockForUpdate()
                ->findOrFail($request->user()->id);

            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $this->authorizeTarget($actor, $target);

            if ($target->isBlocked()) {
                return;
            }

            $target->is_blocked = true;
            $target->block_reason = $data['block_reason'];
            $target->blocked_at = now();
            $target->blocked_by = $actor->id;

            $target->setRememberToken(Str::random(60));

            $target->save();

            DB::table('sessions')
                ->where('user_id', $target->id)
                ->delete();

        }, 3);

        return back()->with(
            'success',
            'Пользователь заблокирован.'
        );
    }

    public function destroy(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorizeTarget($request->user(), $user);

        $request->validate([
            'confirmation' => [
                'required',
                'accepted',
            ],
        ], [
            'confirmation.required' =>
                'Подтвердите разблокировку пользователя.',
            'confirmation.accepted' =>
                'Подтвердите разблокировку пользователя.',
        ]);

        DB::transaction(function () use ($request, $user) {

            $this->lockRoles();

            $actor = User::query()
                ->lockForUpdate()
                ->findOrFail($request->user()->id);

            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $this->authorizeTarget($actor, $target);

            if (!$target->isBlocked()) {
                return;
            }

            $target->is_blocked = false;
            $target->block_reason = null;
            $target->blocked_at = null;
            $target->blocked_by = null;

            $target->setRememberToken(Str::random(60));

            $target->save();

            DB::table('sessions')
                ->where('user_id', $target->id)
                ->delete();

        }, 3);

        return back()->with(
            'success',
            'Пользователь разблокирован.'
        );
    }

    private function authorizeTarget(
        User $actor,
        User $target
    ): void {
        abort_unless(
            $actor->canModerate(),
            403,
            'Недостаточно прав.'
        );

        abort_if(
            (int) $actor->id === (int) $target->id,
            403,
            'Нельзя блокировать собственный аккаунт.'
        );

        abort_if(
            $target->isAdmin(),
            403,
            'Аккаунт администратора защищён.'
        );

        abort_unless(
            $target->isReader()
            || ($actor->isAdmin() && $target->isModerator()),
            403,
            'Недостаточно прав для управления этим аккаунтом.'
        );
    }

    private function lockRoles(): void
    {
        Role::query()
            ->orderBy('id')
            ->lockForUpdate()
            ->get();
    }
}
