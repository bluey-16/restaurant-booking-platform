<x-public-layout>
    @foreach($sections as $section)
        @if($section->key === 'hero')
            <x-landing.hero :settings="$settings" :heroSlides="$heroSlides" />
        @elseif($section->key === 'menu_highlights')
            <x-landing.menu-highlights :highlights="$menuHighlights" />
        @elseif($section->key === 'story')
            <x-landing.story :settings="$settings" :storySlides="$storySlides" />
        @elseif($section->key === 'news')
            <x-landing.news :news="$news" />
        @elseif($section->key === 'testimonials')
            <x-landing.testimonials :testimonials="$testimonials" />
        @elseif($section->key === 'map')
            <x-landing.map :settings="$settings" />
        @endif
    @endforeach
</x-public-layout>