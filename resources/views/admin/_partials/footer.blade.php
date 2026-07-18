@if(!empty($categories))
    @foreach($categories as $category)
        <li>
            <a href="{{ route('category.product', $category->id) }}">
                {{ $category->name }}
            </a>
        </li>
    @endforeach
@endif