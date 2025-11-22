<div class="modal fade" id="modal_add_administration">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
            <form id="form_add_administration">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Ajouter un administrateur</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        
                            <div class="card-body">
                                <?php
                                    include("modalperson.php"); 
                                ?>
                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="function_admin">Fonction</label>
                                        <input type="text" class="form-control" id="function_admin" name="function_admin" placeholder="EX: Doe">
                                    </div>
                                    
                                    <div class="form-group col-6">
                                        <label for="url_cv_admin">CURRICULUM VITAE</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="url_cv_admin" name="url_cv_admin">
                                                <label class="custom-file-label" for="url_cv_admin">Choisir CV</label>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-4">
                                        <label for="picture_admin">Photo</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="picture_admin" name="picture_admin">
                                                <label class="custom-file-label" for="picture_admin">Choisir image</label>
                                            </div>
                                            
                                        </div>
                                        <img id="previewImage" class="img-circle elevation-2" height="128px" width="128px" style="display: none;">
                                    </div>
                    
                                    <div class="form-group col-8">
                                        <label for="description_admin"> Courte description </label>
                                        <textarea name="description_admin" id="description_admin" class="form-control" rows="4" cols="150"  placeholder="Enter ..."></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="progress d-none">
                                        <div class="progress-bar" style="width:0%">0%</div>
                                    </div>
                                </div>
                            
                            
                        
                            
                            </div>
                            <!-- /.card-body -->
                    </div>
                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="add_administration" value="5">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            Ajouter
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
                
                
               
            </form>
            <!-- /.modal-dialog -->
        </div>
</div>

