function showToast(message, type = "success") {
  const toastId = "toast-" + Date.now();
  const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
          <div class="d-flex">
            <div class="toast-body">
              ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
    `;
  $("#toast-container").append(toastHtml);

  const toastEl = new bootstrap.Toast(document.getElementById(toastId), {
    delay: 3000,
  });
  toastEl.show();
  document
    .getElementById(toastId)
    .addEventListener("hidden.bs.toast", function () {
      $(this).remove();
    });
}
