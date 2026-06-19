@extends('layouts.app')

@section('title', 'Home - Sadam Art')

@section('content')
<div class="container mx-auto px-4 py-16">
    <!-- Logo Section -->
    <div class="text-center mb-12 ">
        <div class="inline-block">
            <div class="w-48 h-48 mx-auto mb-4">
                <img src="{{ asset('images/logo.png') }}" 
                     alt="Sadam Art Logo" 
                     class="w-48 h-48 object-contain transform hover:scale-110 transition-transform duration-500">
            </div>
        </div>
    </div>
    
    <!-- Hero Image Section -->
    <div class="max-w-4xl mx-auto mb-8">
        <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
            <img src="{{ asset('images/hero.jpeg') }}" 
                 alt="Furniture" 
                 class="w-full h-96 object-cover transform hover:scale-105 transition-transform duration-700">
        </div>
    </div>
    
    <!-- Description Section -->
    <div class="max-w-3xl mx-auto text-center mb-12">
        <p class="text-gray-700 text-lg leading-relaxed" id="typing-text">
            "Selamat datang di Sadam Art, Meuble kami siap membantu Anda dalam merancang furniture yang anda inginkan. <br>
            <br> klik Catalog untuk melihat koleksi kami."
        </p>
    </div>
    
    <!-- Catalog Button -->
    <div class="text-center opacity-0 animate-[fadeInUp_0.8s_ease-out_0.6s_forwards]">
        <a href="{{ route('catalog') }}" 
           class="inline-block bg-[#502B1C] text-white px-12 py-4 rounded-lg font-semibold text-lg hover:bg-[#3d2015] transition-all duration-300 shadow-md transform hover:scale-110 hover:shadow-xl active:scale-95">
            Catalog
        </a>
    </div>
</div>

<style>
/* Custom Keyframe Animations - Tailwind arbitrary values don't support complex keyframes */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        transform: scale(1);
    }
}

/* Typing Animation Cursor */
#typing-text::after {
    content: '|';
    color: #502B1C;
    animation: blink-caret 0.75s step-end infinite;
    margin-left: 2px;
}

#typing-text.typing-complete::after {
    display: none;
}

@keyframes blink-caret {
    from, to {
        opacity: 1;
    }
    50% {
        opacity: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typingElement = document.getElementById('typing-text');
    const originalText = typingElement.textContent.trim();
    const duration = 4000; // 4 seconds for smoother typing
    
    // Set initial state
    typingElement.textContent = '';
    
    // Calculate delay per character
    const charDelay = duration / originalText.length;
    
    let currentIndex = 0;
    
    function typeText() {
        if (currentIndex < originalText.length) {
            typingElement.textContent = originalText.substring(0, currentIndex + 1);
            currentIndex++;
            setTimeout(typeText, charDelay);
        } else {
            // Animation complete - remove cursor
            typingElement.classList.add('typing-complete');
        }
    }
    
    // Start typing animation after a delay (after hero image animation)
    setTimeout(typeText, 1200);
});
</script>
@endsection