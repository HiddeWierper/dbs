<div id="success-alert" class="rounded-md bg-green-50 absolute hidden z-50 p-4 success-alert" style="transition: transform 0.5s ease-out, opacity 0.5s ease-out;">
  <div class="flex">
    <div class="shrink-0">
      <svg class="size-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
      </svg>
    </div>
    <div class="ml-3">
      <p id="success-message" class="text-sm font-medium text-green-800">Successfully Created Link</p>
    </div>
    <div class="ml-auto pl-3">
      <div class="-mx-1.5 -my-1.5">
        <button type="button" onclick="hideSuccess()" class="inline-flex rounded-md bg-green-50 p-1.5 text-green-500 hover:bg-green-100 focus:ring-2 focus:ring-green-600 focus:ring-offset-2 focus:ring-offset-green-50 focus:outline-hidden">
          <span class="sr-only">Dismiss</span>
          <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</div>

<style>
.success-alert {
    top: 4%; /* Position from the top */
    left: 50%; /* Center horizontally */
    transform: translateX(-50%) translateY(-100%); /* Center precisely and start off-screen */
    opacity: 0; /* Start invisible */
    transition: transform 0.5s ease-out, opacity 0.5s ease-out; /* Smooth transition */
}

.success-alert.show {
    transform: translateX(-50%) translateY(0); /* Move into view */
    opacity: 1; /* Make visible */
}
</style>
