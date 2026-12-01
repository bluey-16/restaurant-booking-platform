<x-admin-layout header="Site Settings">

    <!-- The invisible main form -->
    <form id="main-settings-form" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="hidden">
        @csrf
        @method('PUT')
    </form>

    {{-- Tab Navigation --}}
    <div x-data="{ tab: 'hero' }" class="space-y-6 mt-6">
        <div class="flex gap-1 bg-white rounded-xl border border-gray-200 p-1 w-fit shadow-sm text-sm font-medium">
            @foreach(['hero' => '🖼 Branding & Hero', 'story' => '📖 Story Slides', 'contact' => '📍 Contact', 'social' => '🌐 Social & Footer', 'seo' => '🔍 SEO'] as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}' ? 'bg-ethio-maroon text-white shadow' : 'text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 rounded-lg transition">{{ $label }}</button>
            @endforeach
        </div>

        {{-- HERO TAB --}}
        <div x-show="tab === 'hero'" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-700 border-b pb-3">Hero Text & Logos</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title (English)</label>
                    <input type="text" name="hero_title_en" value="{{ old('hero_title_en', $settings->hero_title_en) }}" form="main-settings-form"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title (Amharic)</label>
                    <input type="text" name="hero_title_am" value="{{ old('hero_title_am', $settings->hero_title_am) }}" form="main-settings-form"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle (English)</label>
                    <textarea name="hero_subtitle_en" rows="2" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">{{ old('hero_subtitle_en', $settings->hero_subtitle_en) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle (Amharic)</label>
                    <textarea name="hero_subtitle_am" rows="2" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">{{ old('hero_subtitle_am', $settings->hero_subtitle_am) }}</textarea>
                </div>
                
                <!-- Logos -->
                <div class="col-span-1 md:col-span-2 mt-4 pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-800 mb-4">Website Logos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Primary Header Logo</label>
                            @if($settings->logo_url) <img src="{{ $settings->logo_url }}" class="h-12 w-auto object-contain mb-3 bg-white p-1 rounded border border-gray-200" alt="Logo"> @endif
                            <input type="file" name="logo" accept="image/*" form="main-settings-form" class="w-full text-xs">
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Admin Panel Logo</label>
                            @if($settings->admin_logo_url) <img src="{{ $settings->admin_logo_url }}" class="h-12 w-auto object-contain mb-3 bg-white p-1 rounded border border-gray-200" alt="Admin Logo"> @endif
                            <input type="file" name="admin_logo" accept="image/*" form="main-settings-form" class="w-full text-xs">
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Footer Logo</label>
                            @if($settings->footer_logo_url) <img src="{{ $settings->footer_logo_url }}" class="h-12 w-auto object-contain mb-3 bg-ethio-dark p-1 rounded border border-gray-600" alt="Footer Logo"> @endif
                            <input type="file" name="footer_logo" accept="image/*" form="main-settings-form" class="w-full text-xs">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Slides Manager -->
            <div class="mt-8 pt-8 border-t-2 border-dashed border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Hero Background Slides</h2>
                </div>

                <!-- Add Hero Slide Form -->
                <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 rounded-xl p-4 border border-gray-200 flex flex-wrap items-end gap-4 mb-6">
                    @csrf
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Media (Image or Video)</label>
                        <input type="file" name="media_file" accept="image/*,video/mp4,video/webm" required class="w-full text-sm bg-white border border-gray-300 rounded p-1.5 focus:border-ethio-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" required class="bg-white border-gray-300 text-sm rounded focus:ring-ethio-gold focus:border-ethio-gold h-[38px]">
                            <option value="image">Image</option>
                            <option value="video">Video (MP4/WebM)</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-ethio-gold hover:bg-yellow-600 text-white font-medium px-4 py-2 rounded h-[38px] transition text-sm whitespace-nowrap">
                        + Add Slide
                    </button>
                </form>

                <!-- Hero Slides List -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <ul id="hero-slides-list" class="divide-y divide-gray-100">
                        @forelse($heroSlides as $slide)
                            <li data-id="{{ $slide->id }}" class="flex items-center justify-between p-4 bg-white hover:bg-gray-50 group cursor-move">
                                <div class="flex items-center gap-4 cursor-move">
                                    <svg class="w-5 h-5 text-gray-400 group-hover:text-ethio-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                    @if($slide->type === 'video')
                                        <div class="w-20 h-14 bg-gray-900 rounded overflow-hidden relative flex items-center justify-center border border-gray-200">
                                            <video src="{{ $slide->path }}" class="absolute inset-0 w-full h-full object-cover opacity-50"></video>
                                            <svg class="w-6 h-6 text-white relative z-10" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"/></svg>
                                        </div>
                                    @else
                                        <img src="{{ $slide->path }}" class="w-20 h-14 object-cover rounded border border-gray-200" alt="Slide">
                                    @endif
                                    
                                    <div>
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $slide->type === 'video' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }} uppercase tracking-wider">{{ $slide->type }}</span>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3">
                                    <!-- Toggle -->
                                    <form action="{{ route('admin.hero-slides.toggle', $slide) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs px-3 py-1.5 rounded-full font-medium transition {{ $slide->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                                            {{ $slide->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                    <!-- Delete -->
                                    <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-600 p-1.5 rounded transition hover:bg-red-50">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-gray-500 font-medium bg-gray-50 text-sm">No slides added yet. Upload an image or video above to create your hero carousel.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- STORY TAB --}}
        <div x-show="tab === 'story'" x-cloak class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            <div class="flex justify-between items-end border-b pb-3 mb-4">
                <h2 class="text-base font-semibold text-gray-700">Our Story Carousel Manager</h2>
            </div>
            
            <!-- Global Story Text Fields -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-5 pb-6 border-b border-gray-100">
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Static Story Header (English)</label>
                     <textarea name="story_text_en" rows="3" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold" placeholder="This text will stay static along side the slider.">{{ old('story_text_en', $settings->story_text_en) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Static Story Header (Amharic)</label>
                    <textarea name="story_text_am" rows="3" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold" placeholder="This text will stay static along side the slider.">{{ old('story_text_am', $settings->story_text_am) }}</textarea>
               </div>
            </div>

            <!-- Add Story Slide Form -->
            <form action="{{ route('admin.story-slides.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 rounded-xl p-6 border border-gray-200 mb-6">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-800 mb-2">Create New Story Slide</label>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slide Image <span class="text-red-500">*</span></label>
                        <input type="file" name="image" accept="image/*" required class="w-full text-sm bg-white border border-gray-300 rounded p-1.5 focus:border-ethio-gold">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1 uppercase tracking-wider">Title (EN)</label>
                        <input type="text" name="title_en" class="block w-full text-sm border-gray-300 rounded focus:border-ethio-gold focus:ring-ethio-gold">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1 uppercase tracking-wider">Title (AM)</label>
                        <input type="text" name="title_am" class="block w-full text-sm border-gray-300 rounded focus:border-ethio-gold focus:ring-ethio-gold">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1 uppercase tracking-wider">Content text (EN)</label>
                        <textarea name="text_en" rows="2" class="block w-full text-sm border-gray-300 rounded focus:border-ethio-gold focus:ring-ethio-gold"></textarea>
                    </div>
                     <div>
                        <label class="block text-xs text-gray-500 mb-1 uppercase tracking-wider">Content text (AM)</label>
                        <textarea name="text_am" rows="2" class="block w-full text-sm border-gray-300 rounded focus:border-ethio-gold focus:ring-ethio-gold"></textarea>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="bg-ethio-dark hover:bg-black text-white px-5 py-2 rounded text-sm font-medium transition shadow-sm">+ Add Story Slide</button>
                </div>
            </form>

            <!-- Story Slides List -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <ul id="story-slides-list" class="divide-y divide-gray-100">
                    @forelse($storySlides as $slide)
                        <li data-id="{{ $slide->id }}" class="flex items-start justify-between p-4 bg-white hover:bg-gray-50 group cursor-move">
                            <div class="flex items-start gap-4">
                                <div class="mt-3 text-gray-400 group-hover:text-ethio-gold">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                </div>
                                <img src="{{ $slide->image_path }}" class="w-24 h-24 object-cover rounded shadow-sm border border-gray-200" alt="Slide">
                                <div class="max-w-md">
                                    <p class="font-bold text-gray-800 text-sm">{{ $slide->title_en ?: 'No Title' }}</p>
                                    <p class="text-xs text-gray-500 line-clamp-2 mt-1">{{ $slide->text_en ?: 'No text.' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 mt-8">
                                <form action="{{ route('admin.story-slides.toggle', $slide) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs px-3 py-1.5 rounded-full font-medium transition {{ $slide->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                                        {{ $slide->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.story-slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600 p-1.5 rounded transition hover:bg-red-50">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="p-6 text-center text-gray-500 font-medium bg-gray-50 text-sm">No story slides added yet. Enhance your "Our Story" section with a carousel of photos.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- CONTACT TAB --}}
        <div x-show="tab === 'contact'" x-cloak class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-700 border-b pb-3">Contact & Hours</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address (English)</label>
                    <input type="text" name="address_en" value="{{ old('address_en', $settings->address_en) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address (Amharic)</label>
                    <input type="text" name="address_am" value="{{ old('address_am', $settings->address_am) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Opening Hours</label>
                    <input type="text" name="opening_hours" value="{{ old('opening_hours', $settings->opening_hours) }}" form="main-settings-form" placeholder="Mon-Thu: 11am-10pm, Fri-Sat: 11am-11pm" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Maps Embed Code</label>
                    <textarea name="google_maps_embed" rows="3" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold font-mono text-xs">{{ old('google_maps_embed', $settings->google_maps_embed) }}</textarea>
                </div>
            </div>
        </div>

        {{-- SOCIAL & SEO TABS (omitted long boilerplate internally for brevity, standard form mapping) --}}
        
        <div x-show="tab === 'social'" x-cloak class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-700 border-b pb-3">Social Media & Footer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">TikTok URL</label>
                    <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings->tiktok_url) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Footer Text (English)</label>
                    <input type="text" name="footer_text_en" value="{{ old('footer_text_en', $settings->footer_text_en) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Footer Text (Amharic)</label>
                    <input type="text" name="footer_text_am" value="{{ old('footer_text_am', $settings->footer_text_am) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
            </div>
        </div>

        <div x-show="tab === 'seo'" x-cloak class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-700 border-b pb-3">SEO Settings</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SEO Title</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $settings->seo_title) }}" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SEO Description</label>
                    <textarea name="seo_description" rows="3" form="main-settings-form" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">{{ old('seo_description', $settings->seo_description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Global Save Button for Main Form -->
        <div class="flex justify-end mt-8 border-t border-gray-200 pt-6">
            <button type="submit" form="main-settings-form" class="bg-ethio-maroon hover:bg-red-800 text-white font-bold px-10 py-3.5 rounded-lg shadow-md transition text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                Save All Global Settings
            </button>
        </div>
    </div>
    
    <!-- Sortable JS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Hero Slides Sortable
            var heroList = document.getElementById('hero-slides-list');
            if (heroList) {
                new Sortable(heroList, {
                    animation: 150,
                    handle: '.cursor-move',
                    onEnd: function () {
                        let order = Array.from(heroList.children).map(row => row.getAttribute('data-id'));
                        fetch('{{ route('admin.hero-slides.updateOrder') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ order: order })
                        });
                    }
                });
            }

            // Story Slides Sortable
            var storyList = document.getElementById('story-slides-list');
            if (storyList) {
                new Sortable(storyList, {
                    animation: 150,
                    handle: '.cursor-move',
                    onEnd: function () {
                        let order = Array.from(storyList.children).map(row => row.getAttribute('data-id'));
                        fetch('{{ route('admin.story-slides.updateOrder') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ order: order })
                        });
                    }
                });
            }
        });
    </script>
</x-admin-layout>