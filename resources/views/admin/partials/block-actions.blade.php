@if ($user->isBlocked())

    <details class="moderation-action">

        <summary class="admin-button moderation-button-success">

            Разблокировать

        </summary>

        <form action="{{ route('moderation.users.unblock', $user) }}"
              method="POST"
              class="moderation-action-form">

            @csrf
            @method('DELETE')

            <p>
                Разрешить пользователю
                <strong>{{ $user->username }}</strong>
                снова входить на сайт?
            </p>

            <label class="moderation-checkbox">

                <input type="checkbox"
                       name="confirmation"
                       value="1"
                       required>

                Подтверждаю разблокировку

            </label>

            <button type="submit"
                    class="admin-button moderation-button-success">

                Разблокировать

            </button>

        </form>

    </details>

@else

    <details class="moderation-action">

        <summary class="admin-button admin-button-danger">

            Заблокировать

        </summary>

        <form action="{{ route('moderation.users.block', $user) }}"
              method="POST"
              class="moderation-action-form">

            @csrf

            <div class="crud-field">

                <label for="block-reason-{{ $user->id }}">

                    Причина блокировки

                </label>

                <textarea id="block-reason-{{ $user->id }}"
                          name="block_reason"
                          minlength="5"
                          maxlength="500"
                          rows="3"
                          placeholder="Укажите нарушение..."
                          required></textarea>

                <small class="management-muted">

                    От 5 до 500 символов.

                </small>

            </div>

            <p class="management-muted">

                Пользователь потеряет доступ к аккаунту,
                но его данные сохранятся.

            </p>

            <label class="moderation-checkbox">

                <input type="checkbox"
                       name="confirmation"
                       value="1"
                       required>

                Подтверждаю блокировку

            </label>

            <button type="submit"
                    class="admin-button admin-button-danger">

                Подтвердить блокировку

            </button>

        </form>

    </details>

@endif
