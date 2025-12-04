<!-- Christmas Investment Banner -->
<section class="relative w-full bg-gradient-to-b from-eni-dark to-eni-charcoal py-16 md:py-24 overflow-hidden">
    <!-- Full-Bleed Image Background Container -->
    <div class="absolute inset-0 w-full h-full">
        <!-- Christmas Image stretched across entire card -->
        <img 
            src="{{ asset('christmas.png') }}" 
            alt="Holiday Investment Campaign" 
            class="w-full h-full object-cover opacity-95"
        />
        
        <!-- Dark overlay for contrast with button -->
        <div class="absolute inset-0 bg-gradient-to-t from-eni-dark/40 via-transparent to-transparent"></div>
    </div>

    <!-- Content Container - Browse Packages Button Only -->
    <div class="relative z-10 container mx-auto px-6 h-full flex items-end justify-start pb-8">
        <a 
            href="{{ route('investments.index') ?? '#packages' }}" 
            class="inline-flex items-center justify-center gap-3 px-8 md:px-10 py-4 md:py-5 bg-eni-dark text-eni-yellow font-bold text-lg rounded-xl hover:bg-black transition-all duration-300 shadow-2xl hover:shadow-eni-yellow/50 hover:scale-105 hover:text-yellow-300"
        >
            <i class="fas fa-box-open text-xl"></i>
            <span>Browse Packages</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>
