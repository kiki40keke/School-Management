<div class="modal fade" id="modal_insert_course" data-bs-backdrop="false">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Insertion Cours</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="form_insert_course">
            <div class="modal-body">
                <div class="form-group">
                        <label for="name_course">Nom du cours:</label>
                        <input type="text" class="form-control" name="name_course" id="name_course">
                </div>
                <div class="form-group">
                    <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                </div>
            </div>


            <div class="modal-footer justify-content-between">
                <input type="hidden" name="insert_course" value="5">
                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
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

<div class="modal fade" id="modal_edit_course" data-bs-backdrop="false">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modification Cours</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="form_edit_course">
            <div class="modal-body">
            
                <div class="form-group">
                        <label for="name_courses">Nom du cours:</label>
                        <input type="text" class="form-control" name="name_course" id="name_courses">
                </div>
                <div class="form-group">
                    <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                </div>
              
            </div>


            <div class="modal-footer justify-content-between">
                <input type="hidden" name="edit_course" value="5">
                <input type="hidden" name="id_course" id="id_course">
                <input type="hidden" name="v_name_course" id="v_name_course">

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