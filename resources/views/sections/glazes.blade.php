@php
    $s = $section->settings;
    $scheme = $section->colorScheme();
    $density = (string) $s->get('density', 'comfortable');
    $glazes = collect($s->get(\App\Sections\GlazesSection::SOURCE, []));
@endphp
<div @class([
        'ks-glazes px-6 lg:px-8',
        $scheme->classes(),
        'fc-pad-compact' => $density === 'compact',
        'fc-pad-comfortable' => $density === 'comfortable',
        'fc-pad-airy' => $density === 'airy',
    ])
    {!! $scheme->attributes() !!}
    style="background-color: var(--fc-color-background); color: var(--fc-color-on-background)">
    <div class="fc-container mx-auto">
        <div class="ks-glazes__head">
            <p {!! $section->liveUpdate('eyebrow') !!} data-fc-hide-empty class="fc-eyebrow fc-eyebrow--line" @if ((string) $s->get('eyebrow', '') === '') hidden @endif>{{ $s->get('eyebrow') }}</p>
            <h2 {!! $section->liveUpdate('heading') !!} data-fc-hide-empty class="fc-title" @if ((string) $s->get('heading', '') === '') hidden @endif>{{ $s->get('heading') }}</h2>
            <p {!! $section->liveUpdate('intro') !!} data-fc-hide-empty class="ks-glazes__intro" @if ((string) $s->get('intro', '') === '') hidden @endif>{{ $s->get('intro') }}</p>
        </div>

        @if ($glazes->isEmpty())
            @if ($section->designMode)
                <p class="ks-glazes__empty">No glazes on sale yet. Add one under Glazes in this section's settings.</p>
            @endif
        @else
            <ul class="ks-glazes__grid" role="list">
                @foreach ($glazes as $glaze)
                    <li class="ks-glaze">
                        <span class="ks-glaze__disc" style="--ks-glaze: {{ $glaze->color }}" aria-hidden="true"></span>
                        <div class="ks-glaze__body">
                            <h3 class="ks-glaze__name">{{ $glaze->name }}</h3>
                            @if (filled($glaze->description))
                                <p class="ks-glaze__note">{{ $glaze->description }}</p>
                            @endif
                            @if ($glaze->products_count > 0)
                                <p class="ks-glaze__count">{{ trans_choice('{1} :count piece in this glaze|[2,*] :count pieces in this glaze', $glaze->products_count, ['count' => $glaze->products_count]) }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <style>
        .ks-glazes__head { max-width: 40rem; display: grid; gap: .75rem; }
        .ks-glazes__intro { font-size: 1rem; line-height: 1.65; opacity: .72; }
        .ks-glazes__grid { list-style: none; margin: 2.5rem 0 0; padding: 0; display: grid; gap: 1rem; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .ks-glazes__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .ks-glazes__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; } }
        .ks-glaze { display: flex; gap: 1.125rem; align-items: flex-start; border-radius: var(--box-radius, 16px); background: var(--fc-color-surface); color: var(--fc-color-on-surface); border: 1px solid color-mix(in oklab, var(--fc-color-on-surface) 10%, transparent); transition: border-color .2s ease; }
        .ks-glaze:hover { border-color: color-mix(in oklab, var(--fc-color-on-surface) 22%, transparent); }
        .ks-glaze__disc { flex: none; width: 2.75rem; height: 2.75rem; border-radius: 50%; background: radial-gradient(circle at 32% 28%, color-mix(in oklab, var(--ks-glaze) 55%, #fff) 0%, var(--ks-glaze) 42%, color-mix(in oklab, var(--ks-glaze) 72%, #000) 100%); box-shadow: inset 0 -3px 6px rgb(0 0 0 / .18), 0 0 0 1px color-mix(in oklab, var(--fc-color-on-surface) 12%, transparent); }
        .ks-glaze__body { display: grid; gap: .35rem; min-width: 0; }
        .ks-glaze__name { font-family: var(--font-heading, inherit); font-size: 1.125rem; line-height: 1.3; margin: 0; }
        .ks-glaze__note { font-size: .9375rem; line-height: 1.55; opacity: .75; margin: 0; }
        .ks-glaze__count { font-size: .8125rem; font-weight: 600; letter-spacing: .01em; color: var(--fc-color-primary); margin: .25rem 0 0; }
        .ks-glaze { padding: 1rem 1.125rem; }
        @media (min-width: 640px) { .ks-glaze { padding: 1.25rem; } .ks-glaze__disc { width: 3.5rem; height: 3.5rem; } }
        .ks-glazes__empty { margin-top: 2rem; opacity: .7; }
    </style>
</div>
