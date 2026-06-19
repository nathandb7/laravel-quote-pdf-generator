@php($status = $status instanceof \App\Enums\QuoteStatus ? $status : \App\Enums\QuoteStatus::from($status))
<span class="status status-{{ $status->color() }}">{{ $status->label() }}</span>
