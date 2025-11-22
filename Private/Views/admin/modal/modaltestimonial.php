<div class="modal fade" id="modal_insert_testimonial">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ajouter Témoignage</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
               <!-- general form elements -->
            <div class="card card-primary">
              
              <!-- form start -->
              <form id="form_insert_testimonial">
                <div class="card-body">
                  <div class="form-group">
                    <label for="name_testimonial">Nom de l'étudiant</label>
                    <input type="text" class="form-control" id="name_testimonial" name="name_testimonial" placeholder="Ex: Jhon Doe">
                  </div>

                  <div class="form-group">
                    <label for="profession_testimonial">Profession</label>
                    <input type="text" class="form-control" id="profession_testimonial" name="profession_testimonial" placeholder="Ex: Bio">
                  </div>

                  <div class="form-group">
                    <label for="description_testimonial">Témoignage</label>
                    <textarea id="description_testimonial" name="description_testimonial"  class="form-control" rows="4"></textarea>
                  </div>
                  <div class="form-group">
                      <label for="image_testimonial">Choisissez une photo :</label>
                      <div class="custom-file">
                          <input type="file" class="custom-file-input" id="image_testimonial" name="image_testimonial">
                          <label class="custom-file-label" for="image_testimonial">Sélectionner une image</label>
                      </div>
                      <img id="previewImage" class="img-fluid mt-3" style="display: none;">
                  </div>
                </div>
                <!-- /.card-body -->

                
              
            </div>
            <!-- /.card -->
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                 </div>
            </div>
            <div class="modal-footer justify-content-between">
                <input type="hidden" name="insert_testimonial" value="5">
                <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary">
                    <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                    Ajouter
                </button>
            </div>
            </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_view_testimonial">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="title_testi"></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="descript_testi"></p>
            </div>
            <div class="modal-footer justify-content-between">
                <button  class="btn btn-default" data-dismiss="modal">Fermer</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_edit_testimonial">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modifier Témoignage</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
               <!-- general form elements -->
            <div class="card card-primary">
              
              <!-- form start -->
              <form id="form_edit_testimonial">
                <div class="card-body">
                  <div class="form-group">
                    <label for="name_testimonials">Nom de l'étudiant</label>
                    <input type="text" class="form-control" id="name_testimonials" name="name_testimonial" placeholder="Ex: Jhon Doe">
                  </div>

                  <div class="form-group">
                    <label for="profession_testimonials">Profession</label>
                    <input type="text" class="form-control" id="profession_testimonials" name="profession_testimonial" placeholder="Ex: Bio">
                  </div>

                  <div class="form-group">
                    <label for="description_testimonials">Témoignage</label>
                    <textarea id="description_testimonials" name="description_testimonial"  class="form-control" rows="4"></textarea>
                  </div>
                  <div class="form-group">
                      <label for="image_testimonials">Choisissez une photo :</label>
                      <div class="custom-file">
                          <input type="file" class="custom-file-input" id="image_testimonials" name="image_testimonial">
                          <label class="custom-file-label" for="image_testimonials">Sélectionner une image</label>
                      </div>
                      <img id="previewImage" class="img-fluid mt-3" style="display: none;">
                  </div>
                </div>
                <!-- /.card-body -->

                
              
            </div>
            <!-- /.card -->
            <div class="form-group">
                    <div class="progress d-none">
                    <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                 </div>
            </div>
            <div class="modal-footer justify-content-between">
                <input type="hidden" name="edit_testimonial" value="5">
                <input type="hidden" name="id_testimonial" id="id_testimonial">
                <input type="hidden" name="v_image_testimonial" id="v_image_testimonial">
                <input type="hidden" name="v_name_testimonial" id="v_name_testimonial">

                <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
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

