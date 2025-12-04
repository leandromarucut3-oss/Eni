<!-- Achievements Section -->
<div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-eni-yellow mb-6">
            <i class="fas fa-trophy mr-2"></i>Your Achievements
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($achievements ?? [] as $achievement)
                @php
                    $config = \App\Models\UserAchievement::BADGES[$achievement['badge_type']] ?? null;
                    if (!$config) continue;
                @endphp
                <div class="achievement-card bg-gradient-to-br {{ $achievement['unlocked'] ? 'from-' . $config['color'] . '-900/50 to-' . $config['color'] . '-900/20 border-' . $config['color'] . '-500/50' : 'from-gray-700 to-gray-800 border-gray-600' }} border rounded-lg p-4 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 rounded-full {{ $achievement['unlocked'] ? 'bg-' . $config['color'] . '-500/20 text-' . $config['color'] . '-400' : 'bg-gray-600 text-gray-400' }} flex items-center justify-center text-xl">
                            <i class="fas {{ $config['icon'] }}"></i>
                        </div>
                        @if($achievement['unlocked'])
                            <span class="px-2 py-1 bg-yellow-500/20 text-yellow-400 text-xs font-semibold rounded-full">
                                <i class="fas fa-star mr-1"></i>Level {{ $achievement['level'] }}
                            </span>
                        @else
                            <span class="px-2 py-1 bg-gray-600 text-gray-400 text-xs font-semibold rounded-full">
                                Locked
                            </span>
                        @endif
                    </div>

                    <h4 class="font-semibold {{ $achievement['unlocked'] ? 'text-white' : 'text-gray-400' }} mb-1">
                        {{ $config['name'] }}
                    </h4>
                    <p class="text-xs text-gray-400 mb-3">{{ $config['description'] }}</p>

                    <!-- Progress Bar -->
                    <div class="w-full bg-gray-700 rounded-full h-2 mb-2 overflow-hidden">
                        <div class="bg-gradient-to-r {{ $achievement['unlocked'] ? 'from-eni-yellow to-yellow-500' : 'from-gray-600 to-gray-500' }} h-2 rounded-full transition-all duration-500"
                             style="width: {{ \App\Models\UserAchievement::find($achievement['id'])?->getProgressPercentage() ?? 0 }}%"></div>
                    </div>

                    <div class="text-xs text-gray-400">
                        Progress: {{ $achievement['progress'] }}/{{ $config['levels'][$achievement['level'] - 1] ?? $config['levels'][0] }}
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8">
                    <i class="fas fa-trophy text-gray-600 text-3xl mb-3 block"></i>
                    <p class="text-gray-400">Start investing to unlock achievements!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
