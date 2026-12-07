@if(session('success') || session('error') || $errors->any())
    <div class="mx-auto max-w-6xl px-4 pt-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div data-flash class="mb-3 rounded-xl border border-lime/30 bg-lime/10 px-4 py-3 text-sm text-lime transition duration-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div data-flash class="mb-3 rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-300 transition duration-300">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div data-flash class="mb-3 rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-300 transition duration-300">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
