@if(session('success'))
    <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl" role="alert" id="alert-success">
        <i class="fas fa-check-circle text-lg"></i>
        <div class="text-sm font-medium">
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 flex items-center gap-3 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl" role="alert" id="alert-error">
        <i class="fas fa-exclamation-circle text-lg"></i>
        <div class="text-sm font-medium">
            {{ session('error') }}
        </div>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl" role="alert" id="alert-errors">
        <div class="flex items-center gap-3 mb-2">
            <i class="fas fa-exclamation-circle text-lg"></i>
            <div class="text-sm font-semibold">Terdapat beberapa kesalahan input:</div>
        </div>
        <ul class="list-disc list-inside text-xs space-y-1 pl-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
