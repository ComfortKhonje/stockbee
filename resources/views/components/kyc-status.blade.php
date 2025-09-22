@props(['user' => null, 'showDescription' => false, 'size' => 'sm'])

@php
    $user = $user ?? auth()->user();
    $kycInfo = $user ? $user->getKycStatusInfo() : [
        'label' => 'Not Logged In',
        'color' => 'gray',
        'icon' => '⚪',
        'description' => 'Please log in to view your verification status.'
    ];
    
    $sizeClasses = [
        'xs' => 'text-xs px-2 py-1',
        'sm' => 'text-sm px-3 py-1.5',
        'md' => 'text-base px-4 py-2',
        'lg' => 'text-lg px-6 py-3'
    ];
    
    $colorClasses = [
        'yellow' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'orange' => 'bg-orange-100 text-orange-800 border-orange-200',
        'green' => 'bg-green-100 text-green-800 border-green-200',
        'red' => 'bg-red-100 text-red-800 border-red-200',
        'gray' => 'bg-gray-100 text-gray-800 border-gray-200'
    ];
@endphp

<div class="kyc-status inline-flex items-center {{ $sizeClasses[$size] }} {{ $colorClasses[$kycInfo['color']] }} rounded-full border font-medium cursor-pointer hover:opacity-80 transition-opacity"
     @if($user && $user->kyc_status !== 'verified')
     onclick="showKycModal()"
     @endif
     title="{{ $kycInfo['description'] }}">
    <span class="mr-2">{{ $kycInfo['icon'] }}</span>
    <span>{{ $kycInfo['label'] }}</span>
    
    @if($user && $user->kyc_status !== 'verified')
        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    @endif
</div>

@if($showDescription)
    <p class="text-sm text-gray-600 mt-1">{{ $kycInfo['description'] }}</p>
@endif

<!-- KYC Status Modal -->
@if($user && $user->kyc_status !== 'verified')
<div id="kyc-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <span class="text-2xl mr-3">{{ $kycInfo['icon'] }}</span>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $kycInfo['label'] }}</h3>
                </div>
                
                <p class="text-gray-600 mb-6">{{ $kycInfo['description'] }}</p>
                
                @if($user->kyc_status === 'pending')
                    <div class="space-y-3">
                        <h4 class="font-medium text-gray-900">To complete verification, please:</h4>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li class="flex items-center">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Upload a valid government-issued ID
                            </li>
                            <li class="flex items-center">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Provide proof of address
                            </li>
                            <li class="flex items-center">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Complete the verification form
                            </li>
                        </ul>
                    </div>
                @elseif($user->kyc_status === 'under_review')
                    <div class="space-y-3">
                        <h4 class="font-medium text-gray-900">Your documents are being reviewed</h4>
                        <p class="text-sm text-gray-600">
                            We typically review documents within 1-2 business days. 
                            You'll receive an email notification once the review is complete.
                        </p>
                    </div>
                @elseif($user->kyc_status === 'rejected')
                    <div class="space-y-3">
                        <h4 class="font-medium text-gray-900">Verification Required</h4>
                        <p class="text-sm text-gray-600">
                            Your previous submission was not approved. Please review the requirements 
                            and submit new documents.
                        </p>
                    </div>
                @elseif($user->kyc_status === 'suspended')
                    <div class="space-y-3">
                        <h4 class="font-medium text-gray-900">Account Suspended</h4>
                        <p class="text-sm text-gray-600">
                            Your account has been temporarily suspended. Please contact our support team 
                            for assistance.
                        </p>
                    </div>
                @endif
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button onclick="hideKycModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition-colors">
                        Close
                    </button>
                    @if($user->kyc_status === 'pending' || $user->kyc_status === 'rejected')
                        <a href="/kyc/verify" 
                           class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors">
                            Start Verification
                        </a>
                    @elseif($user->kyc_status === 'suspended')
                        <a href="/support" 
                           class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition-colors">
                            Contact Support
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showKycModal() {
    document.getElementById('kyc-modal').classList.remove('hidden');
}

function hideKycModal() {
    document.getElementById('kyc-modal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('kyc-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideKycModal();
    }
});
</script>
@endif
