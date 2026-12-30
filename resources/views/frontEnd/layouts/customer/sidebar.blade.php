<div class="customer-auth d-flex align-items-center gap-3 p-3 rounded shadow-sm bg-white mb-4">
    <div class="customer-img">
        <img src="{{ asset(Auth::guard('customer')->user()->image) }}" alt="Profile Image" class="rounded-circle border" style="width: 60px; height: 60px; object-fit: cover;">
    </div>
    <div class="customer-name">
        <p class="mb-1 text-muted" style="font-size: 14px;">👋 Hello,</p>
        <p class="mb-0 fw-semibold" style="font-size: 18px;">{{ Auth::guard('customer')->user()->name }}</p>
    </div>
</div>

<div class="sidebar-menu p-3 rounded shadow-sm bg-white">
    <ul class="list-unstyled mb-0">
        <li class="mb-2">
            <a href="{{ route('customer.account') }}" class="d-flex align-items-center gap-2 py-2 px-3 rounded {{ request()->is('customer/account') ? 'active text-white bg-primary' : 'text-dark' }}">
                <i data-feather="user" width="16"></i> My Account
            </a>
        </li>
        <li class="mb-2">
            <a href="{{ route('customer.orders') }}" class="d-flex align-items-center gap-2 py-2 px-3 rounded {{ request()->is('customer/orders') ? 'active text-white bg-primary' : 'text-dark' }}">
                <i data-feather="database" width="16"></i> My Order
            </a>
        </li>
        <li class="mb-2">
            <a href="{{ route('customer.profile_edit') }}" class="d-flex align-items-center gap-2 py-2 px-3 rounded {{ request()->is('customer/profile-edit') ? 'active text-white bg-primary' : 'text-dark' }}">
                <i data-feather="edit" width="16"></i> Profile Edit
            </a>
        </li>
        <li class="mb-2">
            <a href="{{ route('customer.change_pass') }}" class="d-flex align-items-center gap-2 py-2 px-3 rounded {{ request()->is('customer/change-password') ? 'active text-white bg-primary' : 'text-dark' }}">
                <i data-feather="lock" width="16"></i> Change Password
            </a>
        </li>
        <li>
            <a href="{{ route('customer.logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="d-flex align-items-center gap-2 py-2 px-3 rounded text-dark">
                <i data-feather="log-out" width="16"></i> Logout
            </a>
        </li>
        <form id="logout-form" action="{{ route('customer.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </ul>
</div>
