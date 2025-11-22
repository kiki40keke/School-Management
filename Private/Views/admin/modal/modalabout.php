<div class="modal fade" id="modal_update_objective">
        <div class="modal-dialog modal-lg">
            <form id="form_update_objective">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Mise à jour  l'objectif</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="objective"> Objectif </label>
                                <textarea name="objective" id="objective" class="form-control summernote" rows="4" cols="150"><?= $about->objective ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="update_objective" value="5">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Mise à jour 
                        </button>
                    </div>
                </div>
            </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_update_mission">
        <div class="modal-dialog modal-lg">
            <form id="form_update_mission">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Mise à jour  la mission</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="mission">Mission </label>
                                <textarea name="mission" id="mission" class="form-control summernote" rows="4" cols="150"><?= $about->mission ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="update_mission" value="5">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                                Mise à jour 
                        </button>
                    </div>
                </div>
            </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_update_vision">
        <div class="modal-dialog modal-lg">
            <form id="form_update_vision">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Mise à jour  la vision</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="vision">Vision </label>
                                <textarea name="vision" id="vision" class="form-control summernote" rows="4" cols="150"><?= $about->vision ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="update_vision" value="5">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            Mise à jour 
                        </button>
                    </div>
                </div>
            </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_update_presentation">
        <div class="modal-dialog modal-lg">
            <form id="form_update_presentation">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Mise à jour  la présentation</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="presentation">Présentation </label>
                                <textarea name="presentation" id="presentation" class="form-control summernote" rows="4" cols="150"><?= $about->presentation ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="image_presentation">Choisissez une photo :</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="image_presentation" name="image_presentation">
                                    <label class="custom-file-label" for="image_presentation">Sélectionner un fichier</label>
                                </div>
                                <img id="previewImage" class="img-fluid mt-3" style="display: none;">
                                <input type="hidden" name="v_image_presentation" value="<?= $about->image_presentation ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="update_presentation" value="5">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            Mise à jour 
                        </button>
                    </div>
                </div>
            </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_update_philosophy">
        <div class="modal-dialog modal-lg">
            <form id="form_update_philosophy">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Mise à jour  la philisophie </h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="philosophy">Philisophie  </label>
                                <textarea name="philosophy" id="philosophy" class="form-control summernote" rows="4" cols="150"><?= $about->philosophy ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="image_philosophie">Choisissez une photo :</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="image_philosophie" name="image_philosophie">
                                    <label class="custom-file-label" for="image_philosophie">Sélectionner un fichier</label>
                                </div>
                                <img id="previewImage" class="img-fluid mt-3" style="display: none;">
                                <input type="hidden" name="v_image_philosophie" value="<?= $about->image_philosophie ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="progress d-none">
                                <div class="progress-bar" style="width:0%">0%</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <input type="hidden" name="update_philosophy" value="5">
                        <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            Mise à jour 
                        </button>
                    </div>
                </div>
            </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="modal_update_contact">
    <div class="modal-dialog modal-lg">
        <form id="form_update_contact">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title">Mettre à jour les contacts</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                    <div class="form-group col-6">
                        <label for="phone">Téléphone *</label>
                        <input type="number" class="form-control" id="phone"  name="phone" value="<?= $contact->phone ?>" placeholder="Ex: ########">
                    </div>
                    
                    <div class="form-group col-6">
                        <label for="segond_phone"> Autre téléphone *</label>
                        <input type="number" class="form-control" id="segond_phone" name="segond_phone" value="<?= $contact->segond_phone ?>" placeholder="Ex: ########">
                    </div>
                    </div>
                    <div class="row">
                    <div class="form-group col-6">
                        <label for="email_domain">Courriel principale*</label>
                        <input type="email" class="form-control" id="email_domain" name="email_domain" value="<?= $contact->email_domain ?>" placeholder="Ex: jhondoe@domain.com">
                    </div>
                    <div class="form-group col-6">
                        <label for="email_gmail">Courriel secondaire*</label>
                        <input type="email" class="form-control" id="email_gmail" name="email_gmail" value="<?= $contact->email_gmail ?>" placeholder="Ex: jhondoe@gmail.com">
                    </div>
                    </div>
                    <div class="row">
                    <div class="form-group col-12">
                        <label for="adress"> Adresse </label>
                        <textarea name="adress" id="adress" class="form-control" rows="4" cols="150"  placeholder="Entrer ..."><?= $contact->adress ?></textarea>
                    </div>
                    </div>
                    <div class="form-group">
                        <div class="progress d-none">
                            <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                    </div>
                    

                </div>
                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="update_contact" value="5">
                    <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                        Mise à jour 
                    </button>
                </div>
            </div>
          <!-- /.modal-content -->
        </form>
    </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_update_socialmedia">
    <div class="modal-dialog modal-lg">
        <form id="form_update_socialmedia">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title">Mettre à jour les réseaux sociaux</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-6">
                            <label for="url_facebook">Facebook *</label>
                            <input type="url" name="url_facebook" id="url_facebook"  class="form-control" value="<?= $socialmedia->url_facebook ?>"  placeholder="https://web.facebook.com/">
                        </div>
                        
                        <div class="form-group col-6">
                            <label for="url_instagram"> Instagram *</label>
                            <input type="url" name="url_instagram" id="url_instagram" value="<?= $socialmedia->url_instagram ?>"  class="form-control"  placeholder="https://www.instagram.com">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-6">
                            <label for="url_twitter">Twitter*</label>
                            <input type="url" name="url_twitter" id="url_twitter" value="<?= $socialmedia->url_twitter ?>"  class="form-control"  placeholder="https://twitter.com/home?lang=fr">
                        </div>
                        <div class="form-group col-6">
                            <label for="url_linkedin">Linkedin*</label>
                            <input type="url" name="url_linkedin" id="url_linkedin" value="<?= $socialmedia->url_linkedin ?>"  class="form-control"  placeholder="https://www.linkedin.com/feed/">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-6">
                            <label for="url_youtube">YouTube *</label>
                            <input type="url" name="url_youtube" id="url_youtube" value="<?= $socialmedia->url_youtube ?>"  class="form-control"  placeholder="https://www.youtube.com/">
                        </div>
                        
                        <div class="form-group col-6">
                            <label for="url_github">Github *</label>
                            <input type="url" name="url_github" id="url_github" value="<?= $socialmedia->url_github ?>"  class="form-control"  placeholder="https://github.com/">
                        </div>
                    </div>
                    <div class="row">
                    <div class="form-group col-12">
                        <label for="url_vimeo"> Vimeo </label>
                        <input type="url" name="url_vimeo" id="url_vimeo" value="<?= $socialmedia->url_vimeo ?>"  class="form-control"  placeholder="https://vimeo.com/fr/">
                    </div>
                    </div>
                    <div class="form-group">
                        <div class="progress d-none">
                            <div class="progress-bar" style="width:0%">0%</div>
                        </div>
                    </div>
                    

                </div>
                <div class="modal-footer justify-content-between">
                    <input type="hidden" name="update_socialmedia" value="5">
                    <button type="reset" class="btn btn-default" data-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                        Metrre à jour 
                    </button>
                </div>
            </div>
          <!-- /.modal-content -->
        </form>
    </div>
        <!-- /.modal-dialog -->
</div>




