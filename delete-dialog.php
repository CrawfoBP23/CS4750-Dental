<?php
// Shared Delete Patient confirmation dialog (Veda). Any button with data-delete-id opens it.
?>
<style>
.filters{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:14px;align-items:end;margin:20px 0}
.filters .clear{padding-bottom:10px}
.notice{background:#e3f1ec;border:1px solid #9cc8b8;padding:10px 14px;border-radius:4px}
.count{color:#4b5d5b}
.actions{white-space:nowrap}.actions>*{margin-right:10px}
button.link{background:none;color:#205951;padding:0;text-decoration:underline}
button.link.danger,.danger{color:#9b2525}
button.danger-solid{background:#9b2525}
dialog{border:0;border-radius:8px;padding:24px;max-width:440px;box-shadow:0 10px 30px rgba(0,0,0,.25)}
dialog::backdrop{background:rgba(0,0,0,.4)}
dialog .buttons{display:flex;gap:10px;justify-content:flex-end;margin-top:20px}
button.secondary{background:#e4e9e8;color:#202e2d}
@media(max-width:800px){.filters{grid-template-columns:1fr 1fr}}
</style>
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
