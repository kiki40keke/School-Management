<div class="modal fade" id="modal_add_register" data-bs-backdrop="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ajouter utlisateur</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="form_add_register">
            <div class="modal-body">
                <div class="form-group">
                    <label>Type d'utilisateur</label>
                    <select class="form-control select2" id="id_role" name="id_role"  onChange="getPerson(this.value);" style="width: 100%;">
                      <option  value="">-- Sélectionner --</option>
                      <?= $this->generateOptions($allrole, 'id_role', 'role'); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Utilisateur</label>
                    <select class="form-control select2" id="email_person" name="email_person"  style="width: 100%;">
                      <option  value="">-- Sélectionner --</option>
                    </select>
                </div>
                <div class="form-group">
                        <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                    </div>
                </div>

            <div class="modal-footer justify-content-between">
                <input type="hidden" name="add_classroom" value="5">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">
                    <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                    Inserer
                </button>
            </div>
            </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>