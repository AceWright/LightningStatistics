@props([
    'title' => '',
    'value' => '',
    'comparison' => 'last month',
    'increased_by' => 0,
    'icon' => '',

    '_tone' => null, // purple
])

<div class="border border-slate-200 rounded-md space-y-6">
    <div
            @class([
                'flex justify-between p-4',
                'rounded-t-md' => $_tone != null,
                'bg-purple-700 text-white' => $_tone === 'purple',
            ])
    >
        <p>{{$title}}</p>

        <div>
            {{$icon}}
        </div>
    </div>

    <div class="px-4">
        <p
                @class([
                    'font-medium text-4xl',
                    'text-purple-700' => $_tone === 'purple',
                ])
        >
            {{$value}}
        </p>
    </div>

    <div class="flex items-center space-x-4 text-sm p-4">
        <div class="flex items-center space-x-1 text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
            </svg>

            <p>{{$increased_by}}</p>
        </div>

        <p class="text-xs text-slate-500">Compared to {{$comparison}}</p>
    </div>
</div>
