@props(['status'])
{{-- $status adalah enum RentalStatus atau PaymentStatus; keduanya punya label() dan badge() --}}
<span {{ $attributes->class(['badge', $status->badge()]) }}>{{ $status->label() }}</span>
