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
                       class="border border-gray-300 rounded-md px-3 py-1 text-sm w-64" style="color: #111;"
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login IP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                        <tr class="cursor-pointer hover:bg-gray-100 {{ $user->has_new_active_deposit ? 'bg-green-50' : '' }}" style="color: #111;" onclick="openUserModal({{ $user->id }})">
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $user->name }}
                                @if($user->is_new_user)
                                    <span class="ml-2 inline-block px-2 py-1 text-xs font-semibold rounded bg-blue-200 text-blue-800">New User</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->role }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${{ number_format($user->account_balance ?? 0, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                ${{ number_format($user->total_active_deposit ?? 0, 2) }}
                                @if($user->has_new_active_deposit)
                                    <span class="ml-2 inline-block px-2 py-1 text-xs font-semibold rounded bg-green-200 text-green-800">New Deposit</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->referralReceived && $user->referralReceived->referrer)
                                    {{ $user->referralReceived->referrer->name }}
                                @else
                                    <span class="italic text-gray-400">Direct signup</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->created_at ? $user->created_at->format('M d, Y') : '' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->last_login_ip ?? '-' }}</td>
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
        </div>
        <div class="w-full flex justify-center bg-white py-4 border-t">
            {{ $users->links() }}
        </div>
            <!-- User Modals -->
            @foreach($users as $user)
            <div id="user-modal-{{ $user->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
                <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl p-8 relative border border-gray-200" style="color: #222; font-family: 'Segoe UI', Arial, sans-serif;">
                    <button onclick="closeUserModal({{ $user->id }})" class="absolute top-4 right-4 text-gray-500 hover:text-black text-3xl font-bold">&times;</button>
                    <h2 class="text-2xl font-bold mb-4 text-eni-yellow border-b pb-2">User Profile</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 mb-6">
                        <div><span class="font-semibold">Name:</span> {{ $user->name }}</div>
                        <div><span class="font-semibold">Email:</span> {{ $user->email }}</div>
                        <div><span class="font-semibold">Username:</span> {{ $user->username ?? '-' }}</div>
                        <div><span class="font-semibold">Account ID:</span> {{ $user->account_id }}</div>
                        <div><span class="font-semibold">Role:</span> {{ ucfirst($user->role) }}</div>
                        <div><span class="font-semibold">Status:</span> 
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} w-fit">
                                {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                            </span>
                        </div>
                        <div><span class="font-semibold">Joined:</span> {{ $user->created_at ? $user->created_at->format('M d, Y H:i') : '-' }}</div>
                        <div><span class="font-semibold">Last Login:</span> {{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : '-' }}</div>
                        <div><span class="font-semibold">Phone:</span> {{ $user->phone ?? '-' }}</div>
                        <div><span class="font-semibold">Address:</span> {{ $user->address ?? '-' }}</div>
                        <div><span class="font-semibold">Balance:</span> ${{ number_format($user->account_balance ?? 0, 2) }}</div>
                        <div><span class="font-semibold">Active Deposit:</span> ${{ number_format($user->total_active_deposit ?? 0, 2) }}</div>
                        <div><span class="font-semibold">Total Invested:</span> ${{ number_format($user->totalInvestedAmount(), 2) }}</div>
                        <div><span class="font-semibold">Total Interest:</span> ${{ number_format($user->totalInterestEarned(), 2) }}</div>
                        <div><span class="font-semibold">Total Referral Bonuses:</span> ${{ number_format($user->totalReferralBonuses(), 2) }}</div>
                        <div><span class="font-semibold">Referred By:</span> @if($user->referralReceived && $user->referralReceived->referrer) {{ $user->referralReceived->referrer->name }} @else <span class="italic text-gray-400">Direct signup</span> @endif</div>
                        <div><span class="font-semibold">Referral Code:</span> {{ $user->referralReceived->referral_code ?? '-' }}</div>
                        <div><span class="font-semibold">Bank Name:</span> {{ $user->bank_name ?? '-' }}</div>
                        <div><span class="font-semibold">Account Number:</span> {{ $user->account_number ?? '-' }}</div>
                        <div><span class="font-semibold">Account Holder:</span> {{ $user->account_holder_name ?? '-' }}</div>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-700 mb-2 border-b pb-1">Recent Deposit</h3>
                        @php
                            $recentDeposit = $user->transactions->where('type', 'deposit')->where('status', 'approved')->sortByDesc('processed_at')->first();
                        @endphp
                        @if($recentDeposit)
                            <div class="text-sm mb-1 text-gray-800">
                                <span class="font-semibold">Amount:</span> ${{ number_format($recentDeposit->amount, 2) }}<br>
                                <span class="font-semibold">Date:</span> {{ optional($recentDeposit->processed_at)->format('M d, Y H:i') }}<br>
                                <span class="font-semibold">Ref:</span> {{ $recentDeposit->reference ?? 'N/A' }}
                            </div>
                        @else
                            <span class="text-gray-500">No approved deposit found</span>
                        @endif
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-700 mb-2 border-b pb-1">Investments</h3>
                        @if($user->investments->count())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-xs text-left border">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-2 py-1">Package</th>
                                            <th class="px-2 py-1">Amount</th>
                                            <th class="px-2 py-1">Active</th>
                                            <th class="px-2 py-1">Started</th>
                                            <th class="px-2 py-1">Ended</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->investments as $inv)
                                            <tr class="border-b">
                                                <td class="px-2 py-1">{{ $inv->investmentPackage->name ?? '-' }}</td>
                                                <td class="px-2 py-1">${{ number_format($inv->amount, 2) }}</td>
                                                <td class="px-2 py-1">{!! $inv->active ? '<span class="text-green-600 font-bold">Yes</span>' : '<span class="text-red-600">No</span>' !!}</td>
                                                <td class="px-2 py-1">{{ $inv->started_at ? $inv->started_at->format('M d, Y') : '-' }}</td>
                                                <td class="px-2 py-1">{{ $inv->ended_at ? $inv->ended_at->format('M d, Y') : '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <span class="text-gray-500">No investments found</span>
                        @endif
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-700 mb-2 border-b pb-1">Franchise Application</h3>
                        @if($user->franchiseApplications && $user->franchiseApplications->count())
                            @foreach($user->franchiseApplications as $fa)
                                <div class="mb-2 p-2 border rounded bg-gray-50">
                                    <div><span class="font-semibold">Company:</span> {{ $fa->company_name }}</div>
                                    <div><span class="font-semibold">Contact:</span> {{ $fa->contact_person }}</div>
                                    <div><span class="font-semibold">Email:</span> {{ $fa->email }}</div>
                                    <div><span class="font-semibold">Phone:</span> {{ $fa->phone }}</div>
                                    <div><span class="font-semibold">Status:</span> {{ ucfirst($fa->status) }}</div>
                                    <div><span class="font-semibold">Approved At:</span> {{ $fa->approved_at ? $fa->approved_at->format('M d, Y') : '-' }}</div>
                                </div>
                            @endforeach
                        @else
                            <span class="text-gray-500">No franchise application found</span>
                        @endif
                    </div>
                    <div class="flex gap-2 mt-6 border-t pt-4">
                        <button type="button" class="px-4 py-2 rounded text-sm {{ $user->isSuspended() ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-red-600 hover:bg-red-700' }} text-white font-semibold" onclick="openSuspendModal({{ $user->id }}, '{{ $user->isSuspended() ? 'Unsuspend' : 'Suspend' }}', '{{ route('admin.users.suspend', $user) }}')">
                            {{ $user->isSuspended() ? 'Unsuspend' : 'Suspend' }}
                        </button>
                        <!-- Suspend/Unsuspend Modal -->
                        <div id="suspendModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center" style="display: none;">
                            <div class="bg-white border border-gray-200 rounded-xl p-8 w-full max-w-md mx-auto shadow-2xl relative">
                                <button onclick="closeSuspendModal()" class="absolute top-4 right-4 text-gray-500 hover:text-black text-2xl font-bold">&times;</button>
                                <h3 id="modalTitle" class="text-xl font-bold text-eni-yellow mb-4">Suspend User</h3>
                                <p id="modalMessage" class="text-gray-700 mb-6">To <span id="modalAction">suspend</span> this user, please enter your admin password:</p>
                                <form id="suspendForm" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-4">
                                        <label for="suspensionPassword" class="block text-sm font-medium text-gray-700 mb-2">
                                            Admin Password
                                        </label>
                                        <input type="password"
                                               id="suspensionPassword"
                                               name="admin_password"
                                               class="w-full px-3 py-2 border border-gray-400 rounded text-gray-900 focus:outline-none focus:border-eni-yellow"
                                               placeholder="Enter your admin password"
                                               required>
                                    </div>
                                    <div class="flex justify-end space-x-3">
                                        <button type="button"
                                                onclick="closeSuspendModal()"
                                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded">
                                            Cancel
                                        </button>
                                        <button type="submit"
                                                id="suspendButton"
                                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded font-semibold">
                                            <span id="modalActionBtn">Suspend</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <script>
                        function openSuspendModal(userId, action, formAction) {
                            document.getElementById('suspendModal').style.display = 'flex';
                            document.getElementById('modalTitle').textContent = action + ' User';
                            document.getElementById('modalMessage').innerHTML = 'To <span id="modalAction">' + action.toLowerCase() + '</span> this user, please enter your admin password:';
                            document.getElementById('modalActionBtn').textContent = action;
                            document.getElementById('suspendForm').action = formAction;
                            document.getElementById('suspensionPassword').value = '';
                            setTimeout(function() { document.getElementById('suspensionPassword').focus(); }, 200);
                        }
                        function closeSuspendModal() {
                            document.getElementById('suspendModal').style.display = 'none';
                            document.getElementById('suspensionPassword').value = '';
                        }
                        </script>
                        @php $hasActiveBalance = ($user->account_balance ?? 0) > 0; @endphp
                        @if($user->role !== 'admin' && !$user->isOnCapitalPrime())
                            @if($user->totalInvestedAmount() >= 7000 && $hasActiveBalance && !$user->isOnCapitalPrime())
                                <form action="{{ route('admin.users.upgrade-capital-prime', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold">Upgrade to Capital Prime</button>
                                </form>
                            @elseif($user->totalInvestedAmount() >= 900 && $hasActiveBalance && !$user->isOnGrowthPower())
                                <form action="{{ route('admin.users.upgrade', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold">Upgrade to Growth Power</button>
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
            // Get the name and email from the first cell (name cell)
            const nameCell = row.querySelector('td:first-child');
            let name = '';
            let email = '';
            if (nameCell) {
                // Try to extract name and email from the cell's text
                const cellText = nameCell.textContent.toLowerCase();
                name = cellText;
                // Try to extract email if present in a data attribute or similar (customize if needed)
                // If you want to add a hidden span with email, you can do so for more accuracy
            }
            // For now, only search by name (and email if you add it to the cell)

            const referredByCell = row.querySelector('td:nth-child(5)');
            const hasReferrer = referredByCell && !referredByCell.textContent.includes('Direct signup');
            const referralBadge = row.querySelector('.bg-eni-yellow');
            const isReferrer = referralBadge !== null;

            // Search filter
            const matchesSearch = name.includes(searchValue);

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

