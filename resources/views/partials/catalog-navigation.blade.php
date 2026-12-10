<a href="{{ route('home') }}">Главная</a>
<a href="{{ route('catalog.index') }}">Каталог</a>
<a href="{{ route('catalog.index', ['sort' => 'popular']) }}">Популярное</a>
<a href="{{ route('catalog.index', ['sort' => 'newest']) }}">Новинки</a>
