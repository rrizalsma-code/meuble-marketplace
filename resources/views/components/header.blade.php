<header class="bg-[#CDC6BF] shadow-md">
    <div class="container mx-auto px-4">
        <nav class="flex items-center justify-between py-4">
            <!-- Logo/Brand -->
            <div class="text-2xl font-bold text-gray-800">
                <span class="typing-animation-header" id="header-brand-text">SADAM ART</span>
            </div>
            
            <!-- Navigation Menu -->
            <ul class="flex items-center space-x-8">
                <li>
                    <a href="{{ route('home') }}" class="text-gray-800 hover:text-gray-600 transition duration-200 font-medium">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('catalog') }}" class="text-gray-800 hover:text-gray-600 transition duration-200 font-medium">
                        Catalog
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}" class="text-gray-800 hover:text-gray-600 transition duration-200 font-medium">
                        About
                    </a>
                </li>
                <li>
                    <a href="{{ route('cart') }}" class="text-gray-800 hover:text-gray-600 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </a>
                </li>
                <li>
                    @if(session()->has('id_pengguna'))
                        <!-- User Initial Avatar -->
                        <a href="{{ route('profil') }}" class="flex items-center justify-center w-10 h-10 rounded-full bg-[#502B1C] text-white font-semibold hover:bg-[#3d2015] transition duration-200" title="{{ session('nama') ?? 'Profil' }}">
                            {{ strtoupper(substr(session('nama') ?? 'U', 0, 1)) }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-800 hover:text-gray-600 transition duration-200" title="Login">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </a>
                    @endif
                </li>
            </ul>
        </nav>
    </div>
</header>

<style>
/* Typing Animation for Header */
.typing-animation-header {
    position: relative;
    display: inline-block;
}

.typing-animation-header::after {
    content: '|';
    color: #502B1C;
    animation: blink-caret-header 0.75s step-end infinite;
    margin-left: 2px;
}

.typing-animation-header.typing-complete::after {
    display: none;
}

@keyframes blink-caret-header {
    from, to {
        opacity: 1;
    }
    50% {
        opacity: 0;
    }
}

/* User Initial Avatar Styles */
.user-initial-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #502B1C;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.2s ease;
}

.user-initial-avatar:hover {
    background-color: #3d2015;
    transform: scale(1.05);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const headerBrandElement = document.getElementById('header-brand-text');
    if (!headerBrandElement) return;
    
    const originalText = headerBrandElement.textContent.trim();
    const duration = 2000; // 2 seconds for header (faster than home text)
    const delay = 500; // Delay 500ms before starting
    
    // Set initial state
    headerBrandElement.textContent = '';
    
    // Calculate delay per character
    const charDelay = duration / originalText.length;
    
    let currentIndex = 0;
    
    function typeText() {
        if (currentIndex < originalText.length) {
            headerBrandElement.textContent = originalText.substring(0, currentIndex + 1);
            currentIndex++;
            setTimeout(typeText, charDelay);
        } else {
            // Animation complete - remove cursor
            headerBrandElement.classList.add('typing-complete');
        }
    }
    
    // Start typing animation after delay
    setTimeout(typeText, delay);
});
</script>