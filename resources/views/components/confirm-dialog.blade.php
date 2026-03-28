{{--
    Confirm Dialog — for destructive / important actions
    Props:
      $id          — unique id (matches open-modal event)
      $title       — dialog title
      $description — body text
      $actionLabel — confirm button text (default: تأكيد)
      $actionClass — button class (default: btn-destructive)
      $formAction  — Laravel route URL for the form POST
      $method      — HTTP method override (DELETE, PATCH, etc.)
--}}
@props([
    'id',
    'title'       => 'تأكيد الإجراء',
    'description' => 'هل أنت متأكد من تنفيذ هذا الإجراء؟',
    'actionLabel' => 'تأكيد',
    'actionClass' => 'btn-destructive',
    'formAction'  => '#',
    'method'      => 'POST',
])

<x-modal :id="$id" :title="$title" max-width="max-w-md">
    <p class="text-sm text-muted-foreground leading-relaxed">{{ $description }}</p>

    <x-slot:footer>
        <form method="POST" action="{{ $formAction }}" class="contents">
            @csrf
            @if(!in_array(strtoupper($method), ['GET', 'POST']))
                @method(strtoupper($method))
            @endif
            <button type="submit" class="{{ $actionClass }}">{{ $actionLabel }}</button>
        </form>
        <button
            type="button"
            class="btn-outline"
            @click="$dispatch('close-modal', '{{ $id }}')"
        >إلغاء</button>
    </x-slot:footer>
</x-modal>
