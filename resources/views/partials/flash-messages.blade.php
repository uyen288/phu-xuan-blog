{{-- resources/views/partials/flash-messages.blade.php --}

{{-- SUCCESS --}}

@if (session('success'))
     <div class="alert alert-success alert-dismissible fade show" style="border-left: 4px solid #16a34a;" role="alert">
          <div class="d-flex align-items-center gap-2">
               <span>{{ session('success') }}</span>
          </div>
          <button class="btn btn-sm btn-outline-success" disabled> Hoan tac</button>
     </div>
@endif

{{-- ERROR --}}

@if (session('error'))
     <div class="alert alert-danger alert-dismissible fade show" style="border-left: 4px solid #dc2626;" role="alert">
          <div class="d-flex align-items-center gap-2">
               <span>{{ session('error') }}</span>
          </div>
          <button class="btn btn-sm btn-outline-error" disabled> Hoan tac</button>
     </div>
@endif

{{-- WARNING --}}

@if (session('warning'))
     <div class="alert alert-warning alert-dismissible fade show" style="border-left: 4px solid #d97706;" role="alert">
          <div class="d-flex align-items-center gap-2">
               <span>{{ session('warning') }}</span>
          </div>
          <button class="btn btn-sm btn-outline-warning" disabled> Hoan tac</button>
     </div>
@endif

{{-- INFO --}}

@if (session('info'))
     <div class="alert alert-info alert-dismissible fade show" style="border-left: 4px solid #0891b2;" role="alert">
          <div class="d-flex align-items-center gap-2">
               <span>{{ session('info') }}</span>
          </div>
          <button class="btn btn-sm btn-outline-info" disabled> Hoan tac</button>
     </div>
@endif