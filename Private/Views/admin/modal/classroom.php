<div class="modal fade" id="modal_add_classroom" data-bs-backdrop="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ajouter salle de classe</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="form_add_classroom">
            <div class="modal-body">
            <div class="form-group">
                    <label for="name_classroom">Nom de la salle:</label>
                    <input type="text" class="form-control" name="name_classroom" id="name_classroom">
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

<div class="modal fade" id="modal_edit_classroom" data-bs-backdrop="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modifier salle de classe</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="form_edit_classroom">
            <div class="modal-body">
            <div class="form-group">
                    <label for="name_classrooms">Nom de la salle:</label>
                    <input type="text" class="form-control" name="name_classroom" id="name_classrooms">
            </div>
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                 </div>
            </div>


            <div class="modal-footer justify-content-between">
            <input type="hidden" name="edit_classroom" value="5">
            <input type="hidden" name="v_name_classroom" id="v_name_classroom">
            <input type="hidden" name="id_classroom" id="id_classroom">
              <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
              <button type="submit" class="btn btn-primary">
                  <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                  Modifier
                </button>
            </div>
            </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>