<div class="modal fade" id="modaldureprogrammes">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Inserer un intervalle</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="insert_duration_program">
            <div class="modal-body">
            <div class="form-group">
                    <label for="range_program_duration">Intervalle de Programme</label>
                    <input type="number" class="form-control" name="range_program_duration" id="range_program_duration">
            </div>
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
            </div>
              
            </div>


            <div class="modal-footer justify-content-between">
            <input type="hidden" name="insert_duration_program" value="5">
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

<div class="modal fade" id="modal_update_time">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modifier un intervalle</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="edit_duration_program">
            <div class="modal-body">
            <div class="form-group">
                    <label for="range_program_durations">Intervalle de Programme</label>
                    <input type="number" class="form-control" name="range_program_duration" id="range_program_durations">
            </div>
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
            </div>
              
            </div>


            <div class="modal-footer justify-content-between">
            <input type="hidden" name="edit_duration_program" value="5">
            <input type="hidden" name="id_program_duration" id="id_program_duration">
            <input type="hidden" name="v_range_program_duration" id="v_range_program_duration">


              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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

<div class="modal fade" id="modaltypeprogrammes" data-bs-backdrop="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Insertion Type</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="insert_type_program">
            <div class="modal-body">
            <div class="form-group">
                    <label for="title_program_type">Type du Programme:</label>
                    <input type="text" class="form-control" name="title_program_type" id="title_program_type">
            </div>
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
              </div>
              
            </div>


            <div class="modal-footer justify-content-between">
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

<div class="modal fade" id="modal_update_type" data-bs-backdrop="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modification Type</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="edit_type_program">
            <div class="modal-body">
            <div class="form-group">
                    <label for="title_program_types">Type du Programme:</label>
                    <input type="text" class="form-control" name="title_program_type" id="title_program_types">
            </div>
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
              </div>
              
            </div>


            <div class="modal-footer justify-content-between">
              <input type="hidden" name="id_program_type" id="id_program_type">
              <input type="hidden" name="v_title_program_type" id="v_title_program_type">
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