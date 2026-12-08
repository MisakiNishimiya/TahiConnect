<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    // Simple component - Anywear widget handles all try-on functionality
}; ?>

<div class="space-y-8">
    <!-- Header -->
    <div class="tc-card bg-gradient-to-br from-white to-cream-50 dark:from-zinc-800 dark:to-zinc-900">
        <div class="flex flex-col lg:flex-row lg:items-center gap-6">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-secondary-500 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-zinc-900 dark:text-white" style="font-family: 'Poppins';">AI Virtual Try-On</h1>
                        <p class="text-zinc-600 dark:text-zinc-400 mt-1">See yourself wearing any garment in real-time</p>
                    </div>
                </div>
                
                <!-- Anywear Widget Notice -->
                <div class="mt-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200 dark:border-blue-800 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-100">📸 Real-Time Camera Try-On</h3>
                            <p class="text-xs text-blue-700 dark:text-blue-300 mt-1">Hover over any garment below and click the <strong>"Try On"</strong> button to open your camera. You'll see the clothing on yourself in live video - move around and see how it looks!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="tc-card">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-4" style="font-family: 'Poppins';">How It Works</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-primary-600 dark:text-primary-400">1</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Hover & Click</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Hover over any garment image and click the "Try On" button that appears</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-primary-600 dark:text-primary-400">2</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Allow Camera</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Grant camera permission when prompted by your browser</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-primary-600 dark:text-primary-400">3</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">See Yourself!</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Watch yourself wearing the garment in real-time as you move</p>
            </div>
        </div>
    </div>
    
    <!-- Sample Garments for Anywear Widget -->
    <div class="tc-card">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-4" style="font-family: 'Poppins';">Try These On</h2>
        <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">Hover over any garment to reveal the "Try On" button</p>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Sample garment 1 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=600&fit=crop" 
                     alt="Classic White T-Shirt" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Classic White T-Shirt</p>
                    <p class="text-white/80 text-xs mt-1">Cotton blend, casual fit</p>
                </div>
            </div>
            
            <!-- Sample garment 2 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=600&fit=crop" 
                     alt="Blue Denim Jacket" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Blue Denim Jacket</p>
                    <p class="text-white/80 text-xs mt-1">Classic cut, vintage wash</p>
                </div>
            </div>
            
            <!-- Sample garment 3 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=400&h=600&fit=crop" 
                     alt="Black Hoodie" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Black Hoodie</p>
                    <p class="text-white/80 text-xs mt-1">Comfortable, oversized fit</p>
                </div>
            </div>
            
            <!-- Sample garment 4 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1594938291221-94f18cbb5660?w=400&h=600&fit=crop" 
                     alt="Red Dress Shirt" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Red Dress Shirt</p>
                    <p class="text-white/80 text-xs mt-1">Slim fit, formal style</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="tc-card bg-gradient-to-br from-zinc-50 to-zinc-100 dark:from-zinc-800/50 dark:to-zinc-900/50">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-6 text-center" style="font-family: 'Poppins';">Why Virtual Try-On?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">See Before You Buy</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Visualize how clothing looks on you without trying it on physically</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Instant Results</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Real-time video processing - no waiting, no uploads</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Save Time</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Try multiple outfits in seconds from the comfort of home</p>
            </div>
        </div>
    </div>
</div>

<!-- Anywear Virtual Try-On Widget -->
<script src="https://anywear.decart.ai/widget/latest/anywear.js?domain={{ parse_url(config('app.url'), PHP_URL_HOST) }}" async></script>
