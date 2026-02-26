<div id="error-alert" class="rounded-md bg-red-50 absolute hidden z-50 p-4 error-alert" style="transition: transform 0.5s ease-out, opacity 0.5s ease-out;">
  <div class="flex">
    <div class="shrink-0">
      <svg class="size-5 text-red-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-11.25a.75.75 0 0 0-1.5 0v4.5a.75.75 0 0 0 1.5 0v-4.5Zm-.75 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
      </svg>
    </div>
    <div class="ml-3">
      <p id="error-message" class="text-sm font-medium text-red-800">There was an error uploading</p>
    </div>
    <div class="ml-auto pl-3">
      <div class="-mx-1.5 -my-1.5">
        <button type="button" onclick="hideError()" class="inline-flex rounded-md bg-red-50 p-1.5 text-red-500 hover:bg-red-100 focus:ring-2 focus:ring-red-600 focus:ring-offset-2 focus:ring-offset-red-50 focus:outline-hidden">
          <span class="sr-only">Dismiss</span>
          <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</div>

<style>
.error-alert {
    top: 4%; /* Position from the top */
    left: 50%; /* Center horizontally */
    transform: translateX(-50%) translateY(-100%); /* Center precisely and start off-screen */
    opacity: 0; /* Start invisible */
    transition: transform 0.5s ease-out, opacity 0.5s ease-out; /* Smooth transition */
}

.error-alert.show {
    transform: translateX(-50%) translateY(0); /* Move into view */
    opacity: 1; /* Make visible */
}
</style>
