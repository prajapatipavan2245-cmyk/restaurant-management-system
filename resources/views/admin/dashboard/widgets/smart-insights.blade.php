<div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">📊 Smart Insights</h3>
    
    <div class="space-y-4">
        <!-- Peak Hours -->
        <div class="bg-indigo-50 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Peak Hours</p>
                    <p class="text-lg font-bold text-indigo-600">
                        @foreach($peakHours ?? [] as $hour)
                            {{ $hour['time'] }}@if(!$loop->last), @endif
                        @endforeach
                    </p>
                </div>
                <div class="bg-indigo-100 p-2 rounded-full">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">
                {{ $peakHours[0]['orders'] ?? 0 }} orders during these hours
            </div>
        </div>

        <!-- Staffing Recommendation -->
        <div class="bg-green-50 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Staffing Recommendation</p>
                    <p class="text-lg font-bold text-green-600">
                        {{ $staffingRecommendations[0]['required_staff'] ?? 0 }} staff needed
                    </p>
                </div>
                <div class="bg-green-100 p-2 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">
                Additional {{ $staffingRecommendations[0]['additional_needed'] ?? 0 }} staff needed during peak
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-red-50 p-4 rounded-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Low Stock Alert</p>
                    <p class="text-lg font-bold text-red-600">
                        {{ $lowStockCount ?? 0 }} items low on stock
                    </p>
                </div>
                <div class="bg-red-100 p-2 rounded-full">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">
                Reorder suggested for {{ $reorderNeeded ?? 0 }} items
            </div>
        </div>
    </div>
</div>