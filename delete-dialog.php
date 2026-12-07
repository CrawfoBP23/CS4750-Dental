<?php
// Shared Delete Patient confirmation dialog (Veda). Any button with data-delete-id opens it.
?>

<dialog id="deleteDialog">
  <form method="post" action="?page=patient-delete">
    <h2>Delete patient?</h2>
    <p>This permanently deletes <strong id="deleteName"></strong> along with their allergies, conditions, appointments, and insurance policies. It cannot be undone.</p>
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
    <input type="hidden" name="patientID" id="deleteId">
    <div class="buttons">
      <button type="button" class="secondary" id="deleteCancel">Cancel</button>
      <button type="submit" class="danger-solid">Delete patient</button>
    </div>
  </form>
</dialog>
<script>
(() => {
  const dialog = document.getElementById('deleteDialog');
  document.addEventListener('click', e => {
    const btn = e.target.closest('[data-delete-id]');
    if (!btn) return;
    document.getElementById('deleteId').value = btn.dataset.deleteId;
    document.getElementById('deleteName').textContent = btn.dataset.deleteName;
    dialog.showModal();
  });
  document.getElementById('deleteCancel').addEventListener('click', () => dialog.close());
})();
</script>
