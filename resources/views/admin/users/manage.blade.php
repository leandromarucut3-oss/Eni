@extends('admin.layout')

@section('title', 'User Management')

@section('content')

@foreach($users as $user)
<div id="user-modal-{{ $user->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl p-0 relative border border-gray-200 flex flex-col" style="color: #111; min-height: 600px;">
        <button onclick="closeUserModal({{ $user->id }})" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-3xl font-light">&times;</button>
        <div class="flex flex-col md:flex-row">
            <div class="md:w-1/3 bg-gradient-to-b from-eni-yellow/10 to-white border-r border-gray-100 p-8 flex flex-col items-center justify-center">
                <div class="w-24 h-24 rounded-full bg-eni-yellow/20 flex items-center justify-center mb-4">
                    <i class="fas fa-user text-eni-yellow text-5xl"></i>
                </div>
                <div class="text-xl font-bold mb-1">{{ $user->name }}</div>
                <div class="text-sm text-gray-500 mb-2">{{ $user->email }}</div>
                <div class="text-xs text-gray-400 mb-2">ID: {{ $user->account_id }}</div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-2 {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                </span>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-2 bg-gray-100 text-gray-700">{{ ucfirst($user->role) }}</span>
                <div class="text-xs text-gray-400 mb-2">Joined: {{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}</div>
                <div class="text-xs text-gray-400 mb-2">Username: {{ $user->username ?? '-' }}</div>
                <div class="text-xs text-gray-400 mb-2">Referred By: @if($user->referralReceived && $user->referralReceived->referrer) {{ $user->referralReceived->referrer->name }} @else <span class="italic text-gray-400">Direct signup</span> @endif</div>
                <div class="flex gap-2 mt-4">
                    <button class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors text-xs" onclick="showSuspendModal({{ $user->id }}, '{{ $user->isSuspended() ? 'Unsuspend' : 'Suspend' }}', {{ $user->isSuspended() ? 'true' : 'false' }}, '{{ route('admin.users.suspend', $user) }}')">{{ $user->isSuspended() ? 'Unsuspend' : 'Suspend' }}</button>
                </div>
            </div>
            <div class="md:w-2/3 p-8">
                <div class="mb-6 border-b border-gray-200 pb-2 flex gap-4">
                    <button class="modal-tab active" onclick="showUserTab({{ $user->id }}, 'profile')">Profile</button>
                    <button class="modal-tab" onclick="showUserTab({{ $user->id }}, 'bank')">Bank</button>
                    <button class="modal-tab" onclick="showUserTab({{ $user->id }}, 'investments')">Investments</button>
                    <button class="modal-tab" onclick="showUserTab({{ $user->id }}, 'activity')">Activity</button>
                </div>
                <div id="user-modal-profile-{{ $user->id }}" class="user-modal-tab">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 mb-6">
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Name</span><span class="text-base font-medium">{{ $user->name }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Email</span><span class="text-base font-medium">{{ $user->email }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Username</span><span class="text-base font-medium">{{ $user->username ?? '-' }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Account ID</span><span class="text-base font-medium">{{ $user->account_id }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Role</span><span class="text-base font-medium">{{ ucfirst($user->role) }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Joined</span><span class="text-base font-medium">{{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Status</span>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} w-fit">
                                {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                            </span>
                        </div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Referred By</span>
                            @if($user->referralReceived && $user->referralReceived->referrer)
                                <span class="text-base font-medium">{{ $user->referralReceived->referrer->name }}</span>
                            @else
                                <span class="italic text-gray-400">Direct signup</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div id="user-modal-bank-{{ $user->id }}" class="user-modal-tab hidden">
                    <h3 class="text-lg font-semibold mb-2">Bank Account Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Bank Name</span><span class="text-base font-medium">{{ $user->bank_name ?? '-' }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Account Number</span><span class="text-base font-medium">{{ $user->account_number ?? '-' }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Account Holder</span><span class="text-base font-medium">{{ $user->account_holder_name ?? '-' }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Routing Number</span><span class="text-base font-medium">{{ $user->routing_number ?? '-' }}</span></div>
                        <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">SWIFT Code</span><span class="text-base font-medium">{{ $user->swift_code ?? '-' }}</span></div>
                    </div>
                </div>
                <div id="user-modal-investments-{{ $user->id }}" class="user-modal-tab hidden">
                    <h3 class="text-lg font-semibold mb-2">Investments</h3>
                    @if($user->investments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 mb-4">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Package</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Started</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($user->investments as $inv)
                                    <tr>
                                        <td class="px-4 py-2">{{ $inv->investmentPackage->name ?? '-' }}</td>
                                        <td class="px-4 py-2">${{ number_format($inv->amount, 2) }}</td>
                                        <td class="px-4 py-2">{!! $inv->active ? '<span class="text-green-600 font-semibold">Yes</span>' : '<span class="text-red-500">No</span>' !!}</td>
                                        <td class="px-4 py-2">{{ $inv->started_at ? $inv->started_at->format('M d, Y') : '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-gray-500">No investments found.</div>
                    @endif
                </div>
                <div id="user-modal-activity-{{ $user->id }}" class="user-modal-tab hidden">
                    <h3 class="text-lg font-semibold mb-2">Recent Activity</h3>
                    @php
                        $recentTransactions = $user->transactions->sortByDesc('created_at')->take(5);
                    @endphp
                    @if($recentTransactions->count() > 0)
                        <ul class="divide-y divide-gray-100">
                            @foreach($recentTransactions as $tx)
                            <li class="py-2 flex items-center gap-3">
                                <span class="inline-block w-2 h-2 rounded-full {{ $tx->type === 'deposit' ? 'bg-green-400' : ($tx->type === 'withdrawal' ? 'bg-red-400' : 'bg-blue-400') }}"></span>
                                <span class="text-xs text-gray-500">{{ ucfirst($tx->type) }}</span>
                                <span class="text-sm font-semibold">${{ number_format($tx->amount, 2) }}</span>
                                <span class="text-xs text-gray-400 ml-auto">{{ $tx->created_at ? $tx->created_at->format('M d, Y H:i') : '-' }}</span>
                                <span class="text-xs px-2 py-1 rounded {{ $tx->status === 'approved' ? 'bg-green-100 text-green-700' : ($tx->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ ucfirst($tx->status) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-gray-500">No recent activity found.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
.modal-tab {
    @apply px-4 py-2 rounded-t font-semibold text-sm text-gray-600 bg-gray-100 hover:bg-eni-yellow/20 focus:outline-none transition;
}
.modal-tab.active {
    @apply bg-eni-yellow text-eni-dark shadow;
}
.user-modal-tab { display: block; }
.user-modal-tab.hidden { display: none; }
</style>

<script>
function showUserTab(userId, tab) {
    const tabs = ['profile', 'bank', 'investments', 'activity'];
    tabs.forEach(function(t) {
        const el = document.getElementById(`user-modal-${t}-${userId}`);
        if (el) el.classList.add('hidden');
        const btn = document.querySelector(`#user-modal-${userId} .modal-tab[onclick*="'${t}'"]`);
        if (btn) btn.classList.remove('active');
    });
    const activeTab = document.getElementById(`user-modal-${tab}-${userId}`);
    if (activeTab) activeTab.classList.remove('hidden');
    const activeBtn = document.querySelector(`#user-modal-${userId} .modal-tab[onclick*="'${tab}'"]`);
    if (activeBtn) activeBtn.classList.add('active');
}
</script>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Active Referrers</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($activeReferrers) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-percentage text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Referral Rate</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($referralRate, 1) }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700">Filter by:</label>
                <select class="border border-gray-300 rounded-md px-3 py-1 text-sm" id="userFilter">
                    <option value="all">All Users</option>
                    <option value="referred">Referred Users Only</option>
                    <option value="referrers">Active Referrers Only</option>
                    <option value="direct">Direct Signups</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input type="text" placeholder="Search by name or email..."
                       class="border border-gray-300 rounded-md px-3 py-1 text-sm w-64"
                       id="searchInput">
            </div>
            <button onclick="resetFilters()" class="px-4 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-sm">
                Reset
            </button>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden" style="color: #111;">
        @if($users->count() > 0)
            <div class="overflow-x-auto">
                    <table class="table-auto w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Active Deposit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referred By</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                        <tr class="cursor-pointer hover:bg-gray-100" style="color: #111;" onclick="openUserModal({{ $user->id }})">
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->role }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${{ number_format($user->account_balance ?? 0, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${{ number_format($user->total_active_deposit ?? 0, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->referralReceived && $user->referralReceived->referrer)
                                    {{ $user->referralReceived->referrer->name }}
                                @else
                                    <span class="italic text-gray-400">Direct signup</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->created_at ? $user->created_at->format('M d, Y') : '' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} w-fit">
                                    {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- No pagination: all users shown on one page -->
            <!-- User Modals -->
            @foreach($users as $user)
            <div id="user-modal-{{ $user->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative" style="color: #111;">
                    <button onclick="closeUserModal({{ $user->id }})" class="absolute top-2 right-2 text-gray-700 hover:text-black text-2xl">&times;</button>
                    <h2 class="text-xl font-bold mb-2" style="color: #111;">User Details</h2>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Name:</span> {{ $user->name }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Email:</span> {{ $user->email }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Account ID:</span> {{ $user->account_id }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Role:</span> {{ ucfirst($user->role) }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Balance:</span> ${{ number_format($user->account_balance ?? 0, 2) }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Active Deposit:</span> ${{ number_format($user->total_active_deposit ?? 0, 2) }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Referred By:</span> 
                        @if($user->referralReceived && $user->referralReceived->referrer)
                            {{ $user->referralReceived->referrer->name }}
                        @else
                            <span class="italic text-gray-400">Direct signup</span>
                        @endif
                    </div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Joined:</span> {{ $user->created_at ? $user->created_at->format('M d, Y') : '' }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Status:</span> 
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} w-fit">
                            {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                        </span>
                    </div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Phone:</span> {{ $user->phone ?? '-' }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Address:</span> {{ $user->address ?? '-' }}</div>
                    <div class="mb-2" style="color: #111;"><span class="font-semibold">Recent Deposit:</span>
                        @php
                            $recentDeposit = $user->transactions->where('type', 'deposit')->where('status', 'approved')->sortByDesc('processed_at')->first();
                        @endphp
                        @if($recentDeposit)
                            <div class="text-sm mb-1" style="color: #111;">
                                Amount: ${{ number_format($recentDeposit->amount, 2) }}<br>
                                Date: {{ optional($recentDeposit->processed_at)->format('M d, Y H:i') }}<br>
                                Ref: {{ $recentDeposit->reference ?? 'N/A' }}
                            </div>
                        @else
                            <span style="color: #555;">No approved deposit found</span>
                        @endif
                    </div>
                    <div class="flex gap-2 mt-4">
                        <form action="{{ route('admin.users.suspend', $user) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 rounded text-sm {{ $user->isSuspended() ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-red-600 hover:bg-red-700' }} text-white">
                                {{ $user->isSuspended() ? 'Unsuspend' : 'Suspend' }}
                            </button>
                        </form>
                        {{-- Upgrade logic: Only show upgrade buttons if not already on Capital Prime --}}
                        @php
                            $hasActiveBalance = ($user->account_balance ?? 0) > 0;
                        @endphp
                        @if($user->role !== 'admin' && !$user->isOnCapitalPrime())
                            @if($user->totalInvestedAmount() >= 7000 && $hasActiveBalance && !$user->isOnCapitalPrime())
                                <form action="{{ route('admin.users.upgrade-capital-prime', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Upgrade to Capital Prime</button>
                                </form>
                            @elseif($user->totalInvestedAmount() >= 900 && $hasActiveBalance && !$user->isOnGrowthPower())
                                <form action="{{ route('admin.users.upgrade', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Upgrade to Growth Power</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="text-center py-12">
                <div class="text-gray-500 text-lg">No users found.</div>
                <p class="text-gray-400 mt-2">No users have registered yet.</p>
            </div>
        @endif
    </div>
<!-- User Details Modal and script remain here, outside the table and loop. -->

<script>
// Filter and search functionality
document.addEventListener('DOMContentLoaded', function() {
    const userFilter = document.getElementById('userFilter');
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('tbody tr');

    function applyFilters() {
        const filterValue = userFilter.value;
        const searchValue = searchInput.value.toLowerCase();

        tableRows.forEach(row => {
            const nameCell = row.querySelector('td:first-child .text-gray-900');
            const emailCell = row.querySelector('td:first-child .text-gray-500');
            const referredByCell = row.querySelector('td:nth-child(4)');
            const referralBadge = row.querySelector('.bg-eni-yellow');

            const name = nameCell ? nameCell.textContent.toLowerCase() : '';
            const email = emailCell ? emailCell.textContent.toLowerCase() : '';
            const hasReferrer = referredByCell && !referredByCell.textContent.includes('Direct signup');
            const isReferrer = referralBadge !== null;

            // Search filter
            const matchesSearch = name.includes(searchValue) || email.includes(searchValue);

            // Category filter
            let matchesFilter = true;
            switch(filterValue) {
                case 'referred':
                    matchesFilter = hasReferrer;
                    break;
                case 'referrers':
                    matchesFilter = isReferrer;
                    break;
                case 'direct':
                    matchesFilter = !hasReferrer;
                    break;
                default:
                    matchesFilter = true;
            }

            // Show/hide row
            row.style.display = (matchesSearch && matchesFilter) ? '' : 'none';
        });
    }

    userFilter.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
});

function resetFilters() {
    document.getElementById('userFilter').value = 'all';
    document.getElementById('searchInput').value = '';
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = '';
    });
}

// User modal open/close logic
function openUserModal(userId) {
    const modal = document.getElementById('user-modal-' + userId);
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.style.display = 'flex';
    }
}
function closeUserModal(userId) {
    const modal = document.getElementById('user-modal-' + userId);
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.style.display = 'none';
    }
}
// Suspend/Unsuspend modal functionality
function showSuspendModal(userId, action, isSuspended) {
    const modal = document.getElementById('suspendModal');
    const form = document.getElementById('suspendForm');
    const title = document.getElementById('modalTitle');
    const message = document.getElementById('modalMessage');
    const button = document.getElementById('suspendButton');

    title.textContent = action + ' User';
    message.textContent = 'To ' + action.toLowerCase() + ' this user, please enter the suspension password:';
    button.textContent = action;

    form.action = '/admin/users/' + userId + '/suspend';

    if (action === 'Suspend') {
        button.className = 'px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded';
    } else {
        button.className = 'px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded';
    }

    modal.style.display = 'flex';
    document.getElementById('suspensionPassword').focus();
}

function closeSuspendModal() {
    document.getElementById('suspendModal').style.display = 'none';
    document.getElementById('suspensionPassword').value = '';
}

function submitSuspendForm() {
    document.getElementById('suspendForm').submit();
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('suspendModal');
    if (modal) {
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeSuspendModal();
            }
        });
    }
});
</script>

<!-- Suspend Modal -->
<div id="suspendModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center" style="display: none;">
    <div class="bg-eni-dark border border-eni-yellow/20 rounded-lg p-6 w-96 shadow-lg">
        <h3 id="modalTitle" class="text-xl font-bold text-white mb-4">Suspend User</h3>
        <p id="modalMessage" class="text-gray-300 mb-6">To suspend this user, please enter the suspension password:</p>

        <form id="suspendForm" method="POST">
            @csrf
            @method('PATCH')


            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">User Management</h1>
                <div class="mt-2 text-gray-600 flex items-center gap-4">
                    <span>Manage platform users and their accounts</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-eni-yellow/20 text-eni-dark font-semibold text-sm">Total Users: {{ number_format($totalUsers) }}</span>
                </div>
            </div>
                       id="suspensionPassword"
                       name="suspension_password"
                       class="w-full px-3 py-2 bg-eni-dark border border-gray-600 rounded text-white focus:outline-none focus:border-eni-yellow"
                       placeholder="Enter suspension password"
                       required>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button"
                        onclick="closeSuspendModal()"
                        class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded">
                    Cancel
                </button>
                <button type="button"
                        id="suspendButton"
                        onclick="submitSuspendForm()"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">
                    Suspend
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

