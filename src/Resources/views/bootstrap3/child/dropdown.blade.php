<li class="dropdown-submenu {{ $child->hasActiveOnChild() ? 'active' : '' }}">
	<a tabindex="-1" href="#">{{ $child->title }}</a>
	<ul class="dropdown-menu">
		@foreach ($child->getChilds() as $subChild)
			@continue($subChild->hidden())
			@if ($subChild->hasChilds())
				@include('menu::bootstrap3.child.dropdown', ['child' => $subChild])
			@else
				@include('menu::bootstrap3.child.item', ['item' => $subChild])
			@endif
		@endforeach
	</ul>
</li>
