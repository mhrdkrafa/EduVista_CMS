<x-layouts.public :title="$post->seo_title ?? $post->title" :description="$post->seo_description ?? $post->excerpt" :image="$post->featured_image_path ? asset('storage/' . $post->featured_image_path) : null">
    <article class="py-12 sm:py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                <a href="{{ route('posts.index') }}" class="hover:text-brand-600">Berita</a>
                <span>/</span>
                <span class="text-brand-600">{{ $post->category?->name ?? ucfirst($post->type) }}</span>
            </div>

            <!-- Title & Meta Header -->
            <div class="space-y-4">
                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-slate-900 leading-tight">
                    {{ $post->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-500 pb-6 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-bold text-xs">
                            {{ substr($post->author?->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="font-semibold text-slate-800">{{ $post->author?->name ?? 'Tim Redaksi' }}</span>
                    </div>
                    <span>&bull;</span>
                    <time datetime="{{ $post->published_at?->toIso8601String() }}">
                        {{ $post->published_at?->format('d F Y, H:i') }} WIB
                    </time>
                    @if($post->institution)
                        <span>&bull;</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-brand-50 text-brand-700 font-semibold text-xs border border-brand-200">
                            {{ $post->institution->name }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Featured Image -->
            @if($post->featured_image_path)
                <div class="rounded-3xl overflow-hidden shadow-lg border border-slate-100 max-h-[480px]">
                    <img src="{{ asset('storage/' . $post->featured_image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <!-- Excerpt Callout -->
            @if($post->excerpt)
                <div class="p-6 rounded-2xl bg-slate-50 border-l-4 border-brand-500 text-base text-slate-700 italic leading-relaxed">
                    {{ $post->excerpt }}
                </div>
            @endif

            <!-- Body Rich Text -->
            <div class="prose prose-lg prose-slate max-w-none leading-relaxed text-slate-800">
                {!! $post->body !!}
            </div>

            <!-- Tags -->
            @if($post->tags->isNotEmpty())
                <div class="pt-6 border-t border-slate-100 space-y-3">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Tag Terkait</span>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('posts.index', ['tag' => $tag->slug]) }}" class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-brand-50 hover:text-brand-600 text-xs font-semibold text-slate-700 transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Related Posts -->
            @if($relatedPosts->isNotEmpty())
                <div class="pt-12 border-t border-slate-200 space-y-6">
                    <h3 class="text-2xl font-bold text-slate-900">Artikel Terkait Lainnya</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        @foreach($relatedPosts as $rel)
                            <div class="p-4 rounded-2xl border border-slate-200 bg-white space-y-2 hover:shadow-md transition">
                                <span class="text-xs text-slate-400">{{ $rel->published_at?->format('d M Y') }}</span>
                                <h4 class="font-bold text-slate-900 text-sm line-clamp-2 hover:text-brand-600">
                                    <a href="{{ route('posts.show', $rel->slug) }}">{{ $rel->title }}</a>
                                </h4>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
</x-layouts.public>
