<div class="dropdown-menu dropdown-menu-end">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
            <i class="me-2 bi bi-box-arrow-right"></i> {{ __('Logout') }}
        </a>
    </form>
</div>

