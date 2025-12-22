@extends('admin.layout')

@section('title', 'User Management')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">User Management</h1>

        <p class="mt-2 text-gray-600">Manage platform users and their accounts</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Referral Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalUsers) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-user-plus text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Referred Users</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($referredUsers) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-md flex items-center justify-center">
                        <i class="fas fa-handshake text-purple-600"></i>
                    </div>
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
                <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl p-0 flex relative" style="color: #111; min-height: 420px;">
                    <!-- Left Profile Panel -->
                    <div class="w-1/3 bg-yellow-50 flex flex-col items-center justify-center py-10 px-6 border-r border-gray-200">
                        <div class="mb-6">
                            <div class="w-24 h-24 rounded-full bg-yellow-200 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user text-yellow-600 text-5xl"></i>
                            </div>
                            <div class="text-xl font-bold text-gray-900 text-center">{{ $user->name }}</div>
                            <div class="text-gray-600 text-center text-sm">{{ $user->email }}</div>
                            <div class="mt-2 text-xs text-gray-500 text-center">ID: {{ $user->account_id }}</div>
                            <div class="mt-2 flex justify-center">
                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">{{ ucfirst($user->role) }}</span>
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-gray-500 text-center">Joined: {{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}</div>
                        <div class="mt-2 text-xs text-gray-500 text-center">Username: {{ $user->username ?? '-' }}</div>
                        <div class="mt-2 text-xs text-gray-500 text-center">Referred By: @if($user->referralReceived && $user->referralReceived->referrer){{ $user->referralReceived->referrer->name }}@else - @endif</div>
                        <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="mt-8">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-5 py-2 rounded bg-red-500 hover:bg-red-600 text-white font-semibold text-base w-full">Suspend</button>
                        </form>
                    </div>
                    <!-- Right Info Tabs -->
                    <div class="w-2/3 px-8 py-8 relative">
                        <button onclick="closeUserModal({{ $user->id }})" class="absolute top-6 right-8 text-gray-400 hover:text-gray-700 text-2xl font-light">&times;</button>
                        <div class="border-b mb-6">
                            <nav class="flex space-x-8" aria-label="Tabs">
                                <button class="tab-link font-semibold text-gray-700 border-b-2 border-transparent py-2 px-1" onclick="showTab(this, 'profile-{{ $user->id }}')">Profile</button>
                                <button class="tab-link font-semibold text-gray-700 border-b-2 border-transparent py-2 px-1" onclick="showTab(this, 'bank-{{ $user->id }}')">Bank</button>
                                <button class="tab-link font-semibold text-gray-700 border-b-2 border-transparent py-2 px-1" onclick="showTab(this, 'investments-{{ $user->id }}')">Investments</button>
                                <button class="tab-link font-semibold text-gray-700 border-b-2 border-transparent py-2 px-1" onclick="showTab(this, 'activity-{{ $user->id }}')">Activity</button>
                            </nav>
                        </div>
                        <!-- Profile Tab -->
                        <div id="profile-{{ $user->id }}" class="tab-content">
                            <div class="grid grid-cols-2 gap-x-8 gap-y-3 mb-6">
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
                        <!-- Bank Tab -->
                        <div id="bank-{{ $user->id }}" class="tab-content hidden">
                            <div class="grid grid-cols-2 gap-x-8 gap-y-3 mb-6">
                                <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Bank Name</span><span class="text-base font-medium">{{ $user->bank_name ?? '-' }}</span></div>
                                <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Account Number</span><span class="text-base font-medium">{{ $user->account_number ?? '-' }}</span></div>
                                <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Account Holder</span><span class="text-base font-medium">{{ $user->account_holder_name ?? '-' }}</span></div>
                                <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">Routing Number</span><span class="text-base font-medium">{{ $user->routing_number ?? '-' }}</span></div>
                                <div><span class="block text-xs text-gray-500 uppercase font-semibold mb-1">SWIFT Code</span><span class="text-base font-medium">{{ $user->swift_code ?? '-' }}</span></div>
                            </div>
                        </div>
                        <!-- Investments Tab -->
                        <div id="investments-{{ $user->id }}" class="tab-content hidden">
                            <div class="mb-3 font-semibold text-gray-700">Active Deposit: ${{ number_format($user->total_active_deposit ?? 0, 2) }}</div>
                            <div class="mb-3 font-semibold text-gray-700">Balance: ${{ number_format($user->account_balance ?? 0, 2) }}</div>
                            <div class="mb-3 font-semibold text-gray-700">Recent Deposit:
                                @php
                                    $recentDeposit = $user->transactions->where('type', 'deposit')->where('status', 'approved')->sortByDesc('processed_at')->first();
                                @endphp
                                @if($recentDeposit)
                                    <div class="text-sm mb-1 text-gray-900">
                                        <span class="font-semibold">Amount:</span> ${{ number_format($recentDeposit->amount, 2) }}<br>
                                        <span class="font-semibold">Date:</span> {{ optional($recentDeposit->processed_at)->format('M d, Y H:i') }}<br>
                                        <span class="font-semibold">Ref:</span> {{ $recentDeposit->reference ?? 'N/A' }}
                                    </div>
                                @else
                                    <span class="text-gray-500">No approved deposit found</span>
                                @endif
                            </div>
                        </div>
                        <!-- Activity Tab -->
                        <div id="activity-{{ $user->id }}" class="tab-content hidden">
                            <div class="mb-3 font-semibold text-gray-700">Phone: <span class="font-normal">{{ $user->phone ?? '-' }}</span></div>
                            <div class="mb-3 font-semibold text-gray-700">Address: <span class="font-normal">{{ $user->address ?? '-' }}</span></div>
                        </div>
                        <script>
                        function showTab(btn, tabId) {
                            const modal = btn.closest('.w-2\/3');
                            modal.querySelectorAll('.tab-link').forEach(link => link.classList.remove('border-yellow-500', 'text-yellow-700'));
                            btn.classList.add('border-yellow-500', 'text-yellow-700');
                            modal.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
                            modal.querySelector('#' + tabId).classList.remove('hidden');
                        }
                        // Default to Profile tab
                        document.querySelectorAll('[id^="user-modal-"]').forEach(modal => {
                            const firstTab = modal.querySelector('.tab-link');
                            if (firstTab) firstTab.click();
                        });
                        </script>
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

            <div class="mb-4">
                <label for="suspensionPassword" class="block text-sm font-medium text-gray-300 mb-2">
                    Suspension Password
                </label>
                <input type="password"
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

