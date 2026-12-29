{{--
    Vista de KoreCalendar: el calendario con la barra en modo Livewire, la
    interacción (KoreCalendarInteraction) y sus capas:

    - [data-kore-calendar-overlay] con wire:ignore: la previsualización del gesto.
      El morph no la toca, así que un re-render a mitad del gesto no la borra.
    - una región aria-live para los anuncios (movido, cancelado…).
    - el texto de ayuda del teclado al que apuntan los eventos movibles (con un id
      propio de cada calendario: RenderedCalendar::keyboardHelpId()).

    Atajos dentro del calendario (si no hay un evento agarrado con el teclado):
    RePág / AvPág periodo anterior y siguiente, T hoy.
--}}
@php
    $settings = $koreCalendar->settings;
@endphp

{{-- La interacción es de esta vista: la agenda no declara el bundle, y abierta con ella el x-data no existiría. --}}
@assets
    <script src="{{ \KoreUi\Calendar\KoreCalendarServiceProvider::scriptUrl() }}" defer></script>
@endassets

<div
    x-data="KoreCalendarInteraction({{ Js::from([
        'snap' => $settings->snapSeconds,
        'selectable' => $settings->selectable,
        'defaultTimed' => $settings->defaultTimedSeconds,
        'locale' => $settings->locale,
        // Solo para marcar la previsualización fuera de horario; la regla la aplica el servidor.
        'constrainEvent' => $settings->eventConstraint === 'businessHours',
        'constrainSelect' => $settings->selectConstraint === 'businessHours',
        'texts' => [
            'grabbed' => $koreCalendar->text('kbd_grabbed'),
            'moving' => '',
            'cancelled' => $koreCalendar->text('kbd_cancelled'),
            // Plantilla de «ahora termina»: al redimensionar con el teclado se anuncia el nuevo fin, como al soltar.
            'resized' => $koreCalendar->text('event_resized', ['title' => ':title', 'date' => ':date']),
        ],
    ]) }})"
    class="relative"
    x-on:pointerdown="onPointerDown($event)"
    x-on:pointermove.window="onPointerMove($event)"
    x-on:pointerup.window="onPointerUp()"
    x-on:pointercancel.window="cancel()"
    x-on:click.capture="onClickCapture($event)"
    x-on:keydown="onKeydown($event)"
    x-on:keydown.page-up="if (! keyboard) { $event.preventDefault(); $wire.previous() }"
    x-on:keydown.page-down="if (! keyboard) { $event.preventDefault(); $wire.next() }"
    x-on:keydown.t="if (! keyboard && ! $event.target.closest('input, textarea, select, [contenteditable]') && ! $event.ctrlKey && ! $event.metaKey && ! $event.altKey) { $event.preventDefault(); $wire.today() }"
>
    <x-kore::calendar :calendar="$koreCalendar" :views="$koreViews" :mobile-view="$koreMobileView" mode="livewire" />

    <div wire:ignore data-kore-calendar-overlay class="pointer-events-none absolute inset-0 z-40" aria-hidden="true"></div>
    <div class="sr-only" aria-live="assertive" aria-atomic="true" x-text="announcement"></div>
    <p id="{{ $koreCalendar->keyboardHelpId() }}" class="sr-only">{{ $koreCalendar->text('kbd_help') }}</p>
</div>
