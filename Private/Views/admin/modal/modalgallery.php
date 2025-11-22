<div class="modal fade" id="modal_add_gallery" data-bs-backdrop="false">
    <form id="form_add_gallery">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ajouter de nouvelle photo</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            
            <div class="modal-body">
                <div class="form-group">
                        <label for="title_picture_galery">Titre de l'image:</label>
                        <input type="text" class="form-control" name="title_picture_galery" id="title_picture_galery">
                </div>
                <div class="form-group">
                        <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                </div>
                <div class="form-group">
                      <label for="picture_galery">Choisissez une photo :</label>
                      <div class="custom-file">
                          <input type="file" class="custom-file-input" id="picture_galery" name="picture_galery">
                          <label class="custom-file-label" for="picture_galery">Sélectionner une image</label>
                      </div>
                      <img id="previewImage" class="img-fluid mt-3" style="display: none;">
                  </div>
              
            </div>


            <div class="modal-footer justify-content-between">
            <input type="hidden" name="add_gallery" value="5">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">
                                    <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                    Ajouter
                </button>
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>

<div class="modal fade" id="modal_edit_gallery" data-bs-backdrop="false">
    <form id="form_edit_gallery">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modifier le titre </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            
            <div class="modal-body">
                <div class="form-group">
                        <label for="title_picture_galery">Titre de l'image:</label>
                        <input type="text" class="form-control" name="title_picture_galery" id="title_picture_galerys">
                </div>
                <div class="form-group">
                        <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                </div>
                
              
            </div>


            <div class="modal-footer justify-content-between">
              <input type="hidden" name="edit_gallery" value="5">
              <input type="hidden" name="id_picture_galery" id="id_picture_galery">
              <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
              <button type="submit" class="btn btn-primary">
                    <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                    Ajouter
                </button>
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </form>
</div>