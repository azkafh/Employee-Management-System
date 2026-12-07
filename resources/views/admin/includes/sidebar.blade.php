<aside class="left-sidebar" data-sidebarbg="skin5">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="p-t-30">
                @foreach(config('menu', []) as $item)
                    @if(empty($item['can']) || Gate::allows($item['can']))
                        <li class="sidebar-item {{ request()->routeIs($item['active']) ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark {{ request()->routeIs($item['active']) ? 'active' : '' }}"
                               href="{{ route($item['route']) }}" aria-expanded="false">
                                <i class="{{ $item['icon'] }}"></i>
                                <span class="hide-menu">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
</aside>