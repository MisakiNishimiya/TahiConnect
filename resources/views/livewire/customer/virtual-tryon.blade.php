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
                
                <!-- Activation Status Notice -->
                <div class="mt-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border-2 border-blue-300 dark:border-blue-700 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-base font-bold text-blue-900 dark:text-blue-100">⏳ Activation In Progress!</h3>
                            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">Your domain has been registered with Anywear. The widget will activate automatically within 24-48 hours.</p>
                            
                            <div class="mt-3 p-3 bg-white/60 dark:bg-blue-900/30 rounded-lg border border-blue-200 dark:border-blue-800">
                                <p class="text-xs font-semibold text-blue-900 dark:text-blue-100 mb-2">📧 Watch for activation email:</p>
                                <ul class="text-xs text-blue-700 dark:text-blue-300 space-y-1">
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Subject: "Your Anywear Widget is Live!"
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        From: @anywear.decart.ai or @decart.ai
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Includes: Dashboard access link
                                    </li>
                                </ul>
                                <p class="text-xs text-blue-600 dark:text-blue-400 mt-2 italic">💡 Check spam folder if you don't see it!</p>
                            </div>
                            
                            <div class="mt-3 flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-xs font-semibold text-green-700 dark:text-green-300">Widget script already installed - no code changes needed!</p>
                            </div>
                            
                            <!-- Test Now Option -->
                            <div class="mt-3 pt-3 border-t border-blue-200 dark:border-blue-800">
                                <p class="text-xs font-semibold text-blue-800 dark:text-blue-200 mb-2">🧪 Want to test the experience now?</p>
                                <a href="https://chromewebstore.google.com/detail/anywear-live-virtual-try/hijnklblgecbdlhjiofhlhjpndpifejh" 
                                   target="_blank"
                                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                    Test with Chrome Extension (Instant)
                                </a>
                                <p class="text-xs text-blue-600 dark:text-blue-400 mt-2">Extension lets you test immediately while waiting for full activation</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="text-center p-3 bg-white/50 dark:bg-zinc-800/50 rounded-lg">
                        <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">∞</div>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Unlimited Tries</p>
                    </div>
                    <div class="text-center p-3 bg-white/50 dark:bg-zinc-800/50 rounded-lg">
                        <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">0s</div>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Wait Time</p>
                    </div>
                    <div class="text-center p-3 bg-white/50 dark:bg-zinc-800/50 rounded-lg">
                        <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">HD</div>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Quality</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="tc-card">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-4" style="font-family: 'Poppins';">Two Ways to Try On</h2>
        
        <!-- Tabs -->
        <div class="flex gap-2 mb-6 border-b border-zinc-200 dark:border-zinc-700">
            <button onclick="switchTab('sample')" 
                    id="tab-sample"
                    class="tab-button px-4 py-2 font-semibold border-b-2 transition-colors border-primary-500 text-primary-600 dark:text-primary-400">
                📸 Use Sample Garments
            </button>
            <button onclick="switchTab('upload')" 
                    id="tab-upload"
                    class="tab-button px-4 py-2 font-semibold border-b-2 transition-colors border-transparent text-zinc-600 dark:text-zinc-400">
                📤 Upload Your Own
            </button>
        </div>

        <!-- Sample Garments Instructions -->
        <div id="content-sample" class="tab-content grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-primary-600 dark:text-primary-400">1</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Hover & Click</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Hover over any sample garment and click the "Try On" button</p>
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

        <!-- Upload Your Own Instructions -->
        <div id="content-upload" class="tab-content hidden grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">1</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Upload Garment</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Use the upload box below to add your own garment image</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">2</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">Click Try On</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Your uploaded image will appear with a "Try On" button</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                    <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">3</span>
                </div>
                <h3 class="font-semibold text-zinc-900 dark:text-white mb-2">See Your Design!</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">View your custom garment on yourself in real-time</p>
            </div>
        </div>
    </div>

    <!-- Upload Your Own Garment -->
    <div class="tc-card bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 border-2 border-emerald-200 dark:border-emerald-800">
        <div class="flex items-start gap-4 mb-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-2" style="font-family: 'Poppins';">Upload Your Own Garment</h2>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Have a specific design? Upload your garment image and try it on instantly!</p>
            </div>
        </div>

        <div class="relative group">
            <label for="garment-upload" id="upload-label" class="block border-2 border-dashed border-emerald-300 dark:border-emerald-700 rounded-2xl p-8 text-center cursor-pointer transition-all hover:border-emerald-400 dark:hover:border-emerald-500 hover:bg-emerald-100/50 dark:hover:bg-emerald-900/30 bg-white dark:bg-zinc-800">
                <input type="file" id="garment-upload" accept="image/*" class="hidden" onchange="handleGarmentUpload(event)">
                <div class="space-y-3">
                    <svg class="w-16 h-16 mx-auto text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="text-lg font-semibold text-zinc-900 dark:text-white">Click to upload garment image</p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">or drag and drop here</p>
                    </div>
                    <p class="text-xs text-zinc-400 dark:text-zinc-500">PNG, JPG, WEBP up to 10MB</p>
                </div>
            </label>
        </div>

        <!-- Upload Tips -->
        <div class="mt-4 p-4 bg-white/50 dark:bg-zinc-800/50 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <h3 class="text-sm font-semibold text-zinc-900 dark:text-white mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Tips for Best Results
            </h3>
            <ul class="space-y-1 text-xs text-zinc-600 dark:text-zinc-400">
                <li class="flex items-start gap-2">
                    <span class="text-emerald-500 mt-0.5">•</span>
                    <span>Use clear, well-lit photos of the garment</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-emerald-500 mt-0.5">•</span>
                    <span>Front-facing view works best (like a product photo)</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-emerald-500 mt-0.5">•</span>
                    <span>Simple backgrounds give better results</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-emerald-500 mt-0.5">•</span>
                    <span>Works with shirts, jackets, dresses, hoodies, and more!</span>
                </li>
            </ul>
        </div>

        <!-- Uploaded Garment Preview -->
        <div id="uploaded-garment-container" class="mt-6 hidden">
            <p class="text-sm font-semibold text-zinc-700 dark:text-zinc-300 mb-3">Your Uploaded Garment:</p>
            <div class="relative aspect-[3/4] max-w-xs rounded-xl overflow-hidden border-2 border-emerald-400 dark:border-emerald-500 hover:shadow-xl transition-all">
                <img id="uploaded-garment-preview" src="" alt="Your garment" class="w-full h-full object-cover" data-anywear-product>
                <div class="absolute top-2 right-2">
                    <button onclick="removeUploadedGarment()" class="bg-red-500 hover:bg-red-600 text-white rounded-full p-2 shadow-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Your Custom Design</p>
                    <p class="text-white/80 text-xs mt-1">Hover to try on!</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sample Garments for Anywear Widget -->
    <div class="tc-card">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-4" style="font-family: 'Poppins';">Try These On</h2>
        <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">Hover over any garment to reveal the "Try On" button</p>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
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
            
            <!-- Sample garment 5 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1562157873-818bc0726f68?w=400&h=600&fit=crop" 
                     alt="Gray Sweater" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Gray Sweater</p>
                    <p class="text-white/80 text-xs mt-1">Cozy knit, relaxed fit</p>
                </div>
            </div>
            
            <!-- Sample garment 6 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=400&h=600&fit=crop" 
                     alt="Striped Polo" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Striped Polo</p>
                    <p class="text-white/80 text-xs mt-1">Smart casual, classic stripes</p>
                </div>
            </div>
            
            <!-- Sample garment 7 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1620799139834-6b8f844fbe61?w=400&h=600&fit=crop" 
                     alt="Leather Jacket" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">Leather Jacket</p>
                    <p class="text-white/80 text-xs mt-1">Premium, edgy style</p>
                </div>
            </div>
            
            <!-- Sample garment 8 -->
            <div class="group relative aspect-[3/4] rounded-xl overflow-hidden border-2 border-zinc-200 dark:border-zinc-700 hover:border-primary-400 dark:hover:border-primary-500 hover:shadow-xl transition-all cursor-pointer">
                <img src="https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=400&h=600&fit=crop" 
                     alt="White Button-Up" 
                     class="w-full h-full object-cover"
                     data-anywear-product>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white text-sm font-semibold">White Button-Up</p>
                    <p class="text-white/80 text-xs mt-1">Crisp, professional</p>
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

<!-- Custom Garment Upload Handler -->
<script>
// Tab switching functionality
function switchTab(tabName) {
    // Update buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('border-primary-500', 'text-primary-600', 'dark:text-primary-400');
        btn.classList.add('border-transparent', 'text-zinc-600', 'dark:text-zinc-400');
    });
    
    document.getElementById('tab-' + tabName).classList.remove('border-transparent', 'text-zinc-600', 'dark:text-zinc-400');
    document.getElementById('tab-' + tabName).classList.add('border-primary-500', 'text-primary-600', 'dark:text-primary-400');
    
    // Update content
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    const activeContent = document.getElementById('content-' + tabName);
    activeContent.classList.remove('hidden');
    activeContent.classList.add('grid');
}

// Drag and drop support
document.addEventListener('DOMContentLoaded', function() {
    const uploadLabel = document.getElementById('upload-label');
    if (!uploadLabel) return;
    
    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadLabel.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });
    
    // Highlight drop area
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadLabel.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        uploadLabel.addEventListener(eventName, unhighlight, false);
    });
    
    // Handle dropped files
    uploadLabel.addEventListener('drop', handleDrop, false);
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    function highlight(e) {
        uploadLabel.classList.add('border-emerald-500', 'bg-emerald-100/70', 'dark:bg-emerald-900/50');
    }
    
    function unhighlight(e) {
        uploadLabel.classList.remove('border-emerald-500', 'bg-emerald-100/70', 'dark:bg-emerald-900/50');
    }
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            const input = document.getElementById('garment-upload');
            input.files = files;
            handleGarmentUpload({ target: input });
        }
    }
});

function handleGarmentUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    // Validate file
    if (!file.type.startsWith('image/')) {
        showNotification('Please upload an image file', 'error');
        return;
    }
    
    if (file.size > 10 * 1024 * 1024) {
        showNotification('File size must be less than 10MB', 'error');
        return;
    }
    
    // Show loading state
    showNotification('Processing your garment...', 'info');
    
    // Create preview
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('uploaded-garment-preview');
        const container = document.getElementById('uploaded-garment-container');
        
        preview.src = e.target.result;
        container.classList.remove('hidden');
        
        // Success notification
        showNotification('✓ Garment uploaded! Hover to try it on', 'success');
        
        // Scroll to preview
        setTimeout(() => {
            container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    };
    
    reader.onerror = function() {
        showNotification('Failed to load image. Please try again.', 'error');
    };
    
    reader.readAsDataURL(file);
}

function removeUploadedGarment() {
    const container = document.getElementById('uploaded-garment-container');
    const preview = document.getElementById('uploaded-garment-preview');
    const input = document.getElementById('garment-upload');
    
    container.classList.add('hidden');
    preview.src = '';
    input.value = '';
    
    showNotification('Garment removed', 'info');
}

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existing = document.querySelectorAll('.upload-notification');
    existing.forEach(el => el.remove());
    
    // Create notification
    const notification = document.createElement('div');
    notification.className = 'upload-notification fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transition-all transform translate-x-0';
    
    // Style based on type
    const styles = {
        success: 'bg-emerald-500 text-white',
        error: 'bg-red-500 text-white',
        info: 'bg-blue-500 text-white'
    };
    
    notification.className += ' ' + styles[type];
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 10);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<!-- Anywear Virtual Try-On Widget -->
<script>
// Widget activation status checker
let checkCount = 0;
const maxChecks = 10;

function checkWidgetStatus() {
    checkCount++;
    
    // Check if Anywear widget has loaded
    const hasAnywearButtons = document.querySelectorAll('[data-anywear-tryon], .anywear-button').length > 0;
    const hasAnywearScript = typeof window.Anywear !== 'undefined';
    
    if (hasAnywearButtons || hasAnywearScript) {
        // Widget is active!
        showActivationSuccess();
        return;
    }
    
    // Keep checking for 50 seconds (every 5 seconds)
    if (checkCount < maxChecks) {
        setTimeout(checkWidgetStatus, 5000);
    }
}

function showActivationSuccess() {
    const notice = document.createElement('div');
    notice.className = 'fixed top-4 right-4 max-w-md p-4 bg-green-50 dark:bg-green-900/20 border-2 border-green-300 dark:border-green-700 rounded-xl shadow-2xl z-50 animate-bounce';
    notice.innerHTML = `
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h3 class="text-sm font-bold text-green-900 dark:text-green-100">🎉 Widget Activated!</h3>
                <p class="text-xs text-green-700 dark:text-green-300 mt-1">Hover over garments to see the "Try On" button!</p>
                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="mt-2 text-xs text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-200 underline">
                    Got it!
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(notice);
    
    // Remove bounce animation after 2 seconds
    setTimeout(() => {
        notice.classList.remove('animate-bounce');
    }, 2000);
    
    // Auto-remove after 10 seconds
    setTimeout(() => {
        notice.style.opacity = '0';
        notice.style.transition = 'opacity 0.5s';
        setTimeout(() => notice.remove(), 500);
    }, 10000);
}

// Start checking 10 seconds after page load
window.addEventListener('load', function() {
    setTimeout(checkWidgetStatus, 10000);
});
</script>

<!-- Widget loading detection -->
<script>
// Check if Anywear widget loads successfully
window.addEventListener('load', function() {
    setTimeout(function() {
        // Check if Anywear script loaded
        const anywearLoaded = typeof window.Anywear !== 'undefined' || document.querySelector('[data-anywear]');
        
        if (!anywearLoaded) {
            console.warn('Anywear widget may not have loaded. This could be due to network issues or ad blockers.');
            
            // Show fallback message
            const notice = document.createElement('div');
            notice.className = 'fixed bottom-4 right-4 max-w-sm p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl shadow-lg z-50';
            notice.innerHTML = `
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-yellow-900 dark:text-yellow-100">Widget Loading</h3>
                        <p class="text-xs text-yellow-700 dark:text-yellow-300 mt-1">The Try-On widget is still loading or pending activation. Check back later or try refreshing.</p>
                        <button onclick="location.reload()" class="mt-2 text-xs font-semibold text-yellow-600 dark:text-yellow-400 hover:underline">Refresh Page</button>
                    </div>
                </div>
            `;
            document.body.appendChild(notice);
            
            // Auto-remove after 10 seconds
            setTimeout(() => notice.remove(), 10000);
        }
    }, 5000); // Check after 5 seconds
});
</script>
<script src="https://anywear.decart.ai/widget/latest/anywear.js?domain=tahiconnect.onrender.com" async defer></script>>
