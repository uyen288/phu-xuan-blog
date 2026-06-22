{{-- resources/views/components/badge.blade.php --}}
@props([
     'status' => 'draft',
])
@php
     $config = match ($status) {
          'published' => [
               'class' => 'bg-success',
               'label' => 'Đã xuất bản'
          ],
          'draft' => [
               'class' => 'bg-warning text-dark',
               'label' => 'Bản nháp'
          ],
          'archived' => [
               'class' => 'bg-secondary',
               'label' => 'Lưu trữ'
          ],
          default => [
               'class' => 'bg-light text-dark',
               'label' => '? ' . $status
          ],
     };
@endphp
    
<span class="badge {{ $config['class'] }}"> {{ $config['label'] }} </span>