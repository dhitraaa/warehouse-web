@props(['title', 'breadcrumbs' => []])

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div class="space-y-1.5">
        <h1 class="text-3xl font-extrabold tracking-tight text-white">{{ $title }}</h1>
        @if(!empty($breadcrumbs))
            <nav class="flex text-sm text-slate-400 font-medium" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-2">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-white transition-colors duration-200">
                            <i class="fas fa-home mr-2 text-xs"></i>Dashboard
                        </a>
                    </li>
                    @foreach($breadcrumbs as $label => $url)
                        <li class="inline-flex items-center">
                            <i class="fas fa-chevron-right text-[10px] mx-1 text-slate-600"></i>
                            @if($url)
                                <a href="{{ $url }}" class="hover:text-white transition-colors duration-200">{{ $label }}</a>
                            @else
                                <span class="text-slate-500 cursor-default">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
    
    @if(isset($actions))
        <div class="flex items-center gap-3">
            {{ $actions }}
        </div>
    @endif
</div>
