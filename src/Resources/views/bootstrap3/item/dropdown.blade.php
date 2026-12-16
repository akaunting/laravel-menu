<li class="dropdown {{ $item->hasActiveOnChild() ? 'active' : '' }}">
  <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
    {{ $item->title }}
    <span class="caret"></span>
  </a>
  <ul class="dropdown-menu" role="menu">
    @foreach ($item->getChilds() as $child)
    	@continue($child->hidden())
    	@if ($child->hasChilds())
  			@include('menu::bootstrap3.child.dropdown', ['child' => $child])
    	@else
  			@include('menu::bootstrap3.item.item', ['item' => $child])
    	@endif
    @endforeach
  </ul>
</li>
