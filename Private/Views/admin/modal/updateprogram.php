
<div class="modal fade" id="modal_update_program">
        <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <form id="form_update_program">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modification Programme</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>

            </div>
         
      
                <div class="modal-body">


                

                        <div class="row">
                            <div class=" form-group col-5">
                                
                                    <label>Type</label>
                                    <select class="form-control select2" style="width: 100%;" id="id_program_type"  name="id_program_type">
                                    <option selected value="">Choisir une type</option>
                                    <?php foreach($alltypeprogram as $typrogramme): ?> 
                                    <option <?php if($typrogramme->title_program_type==$program->title_program_type){echo 'selected';} ?> value="<?= $typrogramme->id_program_type ?>"><?= $typrogramme->title_program_type ?></option>
                                    <?php endforeach; ?>
                                    </select>
                                
                            </div>
                            <div class=" form-group col-3">
                            
                                    <label>Durée</label>
                                    <select class="form-control select2" style="width: 100%;" id="id_program_duration" name="id_program_duration">
                                    <option selected value="">Choisir une durée</option>
                                    <?php foreach($alltimeprogram as $durerprogramme): ?>
                                    <option <?php if($durerprogramme->range_program_duration==$program->range_program_duration){echo 'selected';} ?> value="<?= $durerprogramme->id_program_duration ?>"><?= $durerprogramme->range_program_duration?> mois</option>
                                    <?php endforeach; ?>
                                    </select>
                                
                            </div>
                            
                            <div class="form-group col-4">
                            
                                <label for="picture_program">Image</label>
                            
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="picture_program" name="picture_program">
                                    <label class="custom-file-label" for="picture_program">Choisir Image</label>
                                
                                </div>
                                                            <input type="hidden" name="vpicture_program" value="<?= $program->picture_program ?>">

                            </div>
                                
                        </div>

                        
                        <div class="row">
                            <div class="form-group col-6">
                            
                                <label for="name_program">Titre Formation</label>
                                <input type="text" class="form-control" id="name_program" value="<?= $program->name_program ?>" name="name_program" placeholder="Ex:Cuisine">
                                <input type="hidden" name="v_name_program" id="vname_program" value="<?= $program->name_program ?>">

                            </div>

                            <div class="form-group col-4">
                            
                                <label for="file_program">Brochure</label>
                            
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="file_program" name="file_program">
                                    <label class="custom-file-label" for="file_program">Choisir Brochure</label>
                                
                                </div>
                                <input type="hidden" name="vfile_program" value="<?= $program->file_program ?>">

                            </div>
                           
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-12">
                                <div class="card card-primary card-outline card-tabs">
                                <div class="card-header p-0 pt-1 border-bottom-0">
                                    <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-three-home-tab" data-toggle="pill" href="#custom-tabs-three-home" role="tab" aria-controls="custom-tabs-three-home" aria-selected="true">Presentation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-three-profile-tab" data-toggle="pill" href="#custom-tabs-three-profile" role="tab" aria-controls="custom-tabs-three-profile" aria-selected="false">Description</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-three-messages-tab" data-toggle="pill" href="#custom-tabs-three-messages" role="tab" aria-controls="custom-tabs-three-messages" aria-selected="false">Cours</a>
                                    </li>

                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content" id="custom-tabs-three-tabContent">
                                    <div class="tab-pane fade show active" id="custom-tabs-three-home" role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">
                                    <div class="col-12">
                                    <textarea class="form-control summernote" name="profile_program" id="profile_program" style="height: 250px"><?= htmlspecialchars($program->profile_program);?></textarea>
                                    </div>
                                    </div>
                                    <div class="tab-pane fade" id="custom-tabs-three-profile" role="tabpanel" aria-labelledby="custom-tabs-three-profile-tab">
                                    <div class="col-12">
                                    <textarea class="form-control summernote" name="description_program" id="description_program" style="height: 250px"><?= htmlspecialchars($program->description_program);?></textarea>
                                    </div>                                    </div>
                                    <div class="tab-pane fade" id="custom-tabs-three-messages" role="tabpanel" aria-labelledby="custom-tabs-three-messages-tab">
                                    <div class="col-12">
                                    <textarea class="form-control summernote" name="course_grid_program" id="course_grid_program" style="height: 250px"><?= htmlspecialchars($program->course_grid_program);?></textarea>
                                    </div>                                    </div>

                                    </div>
                                </div>
                                <!-- /.card -->
                                </div>
                            </div>

                        </div>
                        
                        <div class="row">
                            <div class="form-group col-12">
                            <label for="seo_program" class="form-label">SEO</label>

                                        <textarea class="form-control" name="seo_program" id="seo_program"  rows="4" cols="150"><?= $program->seo_program?></textarea>
                            </div>
                        </div>


                        <div class="form-group">
                                    <div class="progress d-none">
                                        <div class="progress-bar" style="width:0%">0%</div>
                                    </div>
                                </div>
                           


                    
                       
                </div>
                <div class="modal-footer justify-content-between">
                        <input type="hidden" name="updateprogram" value="5">

                                <input type="hidden" name="id_program" value="<?= $program->id_program?>">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                            Modifier
                        </button>
                </div>
               
          </div>
          <!-- /.modal-content -->
          </form>
        </div>
        <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="modal_affiliate_course" data-bs-backdrop="false">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Affiliation Cours</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form id="form_affiliate_course">
            <div class="modal-body">
                <div class="form-group">
                    <label>Session</label>
                    <select class="form-control" id="id_session_program" name="id_session_program">
                        <option value="">Sélectionner</option>
                        <?php foreach($allsession as $session): ?> 
                        <option value="<?= $session->id_session_program  ?>"><?= $session->number_session_program ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Cours</label>
                    <select class="form-control select2" id="id_course" name="id_course" style="width: 100%;">
                    <option value="">Sélectionner</option>
                    <?php foreach($allcourse as $course): ?> 
                        <option value="<?= $course->id_course ?>"><?= $course->name_course ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
               
                <div class="form-group">
                    <div class="progress d-none">
                        <div class="progress-bar" style="width:0%">0%</div>
                    </div>
                </div>
              
            </div>


            <div class="modal-footer justify-content-between">
                <input type="hidden" name="affiliate_course" value="5">
                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary">
                    <span class="spinner-border spinner-border-sm d-none" id="spinnerload" role="status" aria-hidden="true"></span>
                    Affilier
                </button>
            </div>
            </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
</div>