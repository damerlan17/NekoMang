@if ($position)
    <div class="reading-position">
        <p>Глава {{ $position['chapter'] }} · страница {{ $position['page'] }} из {{ $position['total'] }}</p>
        <progress value="{{ $position['page'] }}" max="{{ $position['total'] }}" aria-label="Позиция в текущей главе"></progress>
        <a class="library-button" href="{{ $position['url'] }}">Продолжить чтение</a>
    </div>
@endif
