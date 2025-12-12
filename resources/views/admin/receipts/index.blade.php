@extends('admin.layout')

@section('title', 'Receipt Management')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Header -->
    <div class="border-b border-eni-yellow/30 pb-4 mb-6">
        <h1 class="text-3xl font-bold leading-tight text-white">Receipt Management</h1>
        <p class="mt-2 text-sm text-gray-300">View and manage all submitted deposit receipts</p>
    </div>

    <!-- Search and Filter -->
    <div class="bg-eni-dark border border-eni-yellow/20 rounded-lg p-6 mb-6">
        <form method="GET" class="flex flex-col sm:flex-row gap-4">
            <input type="text" name="search" placeholder="Search by user email or name..." 
                   value="{{ request('search') }}"
                   class="flex-1 px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:border-eni-yellow">
            
            <select name="status" class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:border-eni-yellow">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>

            <button type="submit" class="px-6 py-2 bg-eni-yellow text-eni-dark font-semibold rounded-lg hover:bg-yellow-400 transition-colors">
                <i class="fas fa-search mr-2"></i>Search
            </button>
        </form>
    </div>

    <!-- Receipts List -->
    @if($transactions->count() > 0)
        <div class="space-y-4">
            @foreach($transactions as $transaction)
                <div class="bg-eni-dark border border-eni-yellow/20 rounded-lg overflow-hidden hover:border-eni-yellow/40 transition-colors">
                    <div class="px-6 py-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                            <!-- User Info -->
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide">User</p>
                                <p class="text-white font-semibold">{{ $transaction->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $transaction->user->email }}</p>
                            </div>

                            <!-- Amount -->
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide">Amount</p>
                                <p class="text-xl font-bold text-green-400">${{ number_format($transaction->amount, 2) }}</p>
                            </div>

                            <!-- Date -->
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide">Submitted</p>
                                <p class="text-white font-semibold">{{ $transaction->receipt_uploaded_at?->format('M d, Y') ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ $transaction->receipt_uploaded_at?->format('H:i A') ?? '' }}</p>
                            </div>

                            <!-- Status -->
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide">Status</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $transaction->status === 'approved' ? 'bg-green-500/20 text-green-400 border border-green-500/40' : 
                                       ($transaction->status === 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/40' : 
                                       'bg-orange-500/20 text-orange-400 border border-orange-500/40') }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-3 pt-4 border-t border-white/10">
                            @if($transaction->receipt_path)
                                <a href="{{ route('transaction.receipt.file', $transaction) }}" target="_blank"
                                   class="inline-flex items-center px-4 py-2 bg-blue-600/80 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                                    <i class="fas fa-eye mr-2"></i>View Receipt
                                </a>
                            @else
                                <button disabled class="inline-flex items-center px-4 py-2 bg-white/10 text-white/50 rounded-lg text-sm font-medium cursor-not-allowed">
                                    <i class="fas fa-eye mr-2"></i>No Receipt
                                </button>
                            @endif

                            @if($transaction->status === 'pending')
                                <a href="{{ route('admin.deposits.pending') }}"
                                   class="inline-flex items-center px-4 py-2 bg-green-600/80 hover:bg-green-600 text-white rounded-lg text-sm font-medium transition-colors">
                                    <i class="fas fa-check mr-2"></i>Review
                                </a>
                            @endif

                            <span class="text-xs text-gray-500 ml-auto">
                                <i class="fas fa-file-alt mr-1"></i>{{ $transaction->reference }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $transactions->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-eni-dark border border-eni-yellow/20 rounded-lg p-12 text-center">
            <div class="w-24 h-24 bg-white/10 border border-white/20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-file-archive text-white/40 text-4xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-white mb-2">No Receipts Found</h3>
            <p class="text-white/60 mb-6">
                @if(request('search') || request('status'))
                    No receipts match your search criteria.
                @else
                    No receipts have been submitted yet.
                @endif
            </p>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.receipts.index') }}" class="inline-flex items-center px-6 py-3 bg-eni-yellow text-eni-dark font-semibold rounded-lg hover:bg-yellow-400 transition-colors">
                    <i class="fas fa-times mr-2"></i>Clear Filters
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
