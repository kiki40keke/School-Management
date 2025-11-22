
<div class="row">
        <div class="form-group col-md-4">
            <label for="last_name_person">Prénom</label>
            <input type="text" class="form-control" id="last_name_person" name="last_name_person" value="<?= $personn->last_name_person ?>" placeholder="EX: Doe">
        </div>
        <div class="form-group col-md-4">
            <label for="first_name_person">Nom de famille</label>
            <input type="text" class="form-control" id="first_name_person" name="first_name_person" value="<?= $personn->first_name_person ?>" placeholder="Ex: Jhon">
        </div>
        <div class="form-group col-md-4">
            <label for="nif_or_cin_person">NIF/CIN</label>
            <input type="number" class="form-control" id="nif_or_cin_person" name="nif_or_cin_person" value="<?= $personn->nif_or_cin_person ?>">
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label>Sexe</label>
            <select class="form-control" id="sexe_person" name="sexe_person">
                <option value="">Sélectionner</option>
                <?= $this->generateOptionsFromConstantArray(SEX,$personn->sexe_person); ?>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label>Satut</label>
            <select class="form-control" id="civil_status_person" name="civil_status_person">
                <option value="">Sélectionner</option>
                <?= $this->generateOptionsFromConstantArray(STATUT,$personn->civil_status_person); ?>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label>Groupe sanguin</label>
            <select class="form-control" id="blood_type_person" name="blood_type_person">
                <option value="">Sélectionner</option>
                <?= $this->generateOptionsFromConstantArray(BLOOD,$personn->blood_type_person); ?>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-4">
            <label for="tel_person">Téléphone *</label>
            <input type="number" class="form-control" id="tel_person" name="tel_person" value="<?= $personn->tel_person ?>">
        </div>
        <div class="form-group col-md-4">
            <label for="segond_tel_person"> Autre Téléphone </label>
            <input type="number" class="form-control" id="segond_tel_person" name="segond_tel_person" value="<?= $personn->segond_tel_person ?>">
        </div>
        <div class="form-group col-md-4">
            <label for="tel_ref_person">Téléphone référence </label>
            <input type="number" class="form-control" id="tel_ref_person" name="tel_ref_person" value="<?= $personn->tel_ref_person ?>">
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label for="email_person">Courriel *</label>
            <input type="email" class="form-control" id="email_person" name="email_person" placeholder="Ex: jhondoe@domain.com" value="<?= $personn->email_person ?>">
        </div>
        <div class="form-group col-md-6">
            <label>Ville</label>
            <select class="form-control select2" id="city_person" name="city_person" style="width: 100%;">
                <?= $this->generateOptions($allcommune, 'id_commune', 'nom_commune',$city_person->id_commune); ?>
            </select>
        </div>
       
    </div>

    <div class="row">
        
        <div class="form-group col-md-12">
            <label for="address_person"> Adresse </label>
            <input type="text" class="form-control" id="address_person" name="address_person" placeholder="Ex: rue.#maison" value="<?= $personn->address_person ?>">
        </div>
       
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label>Ville de naissance</label>
            <select class="form-control select2" id="place_of_birth_person" name="place_of_birth_person" style="width: 100%;">
            <?= $this->generateOptions($allcommune, 'id_commune', 'nom_commune',$place_of_birth_person->id_commune); ?>
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="date_of_birth_person"> Date de naissance </label>
            <input type="date" class="form-control" id="date_of_birth_person" name="date_of_birth_person"  value="<?= $personn->date_of_birth_person ?>"
            min="<?php echo date('Y-m-d', strtotime('-100 years')); ?>" 
            max="<?php if($nav!="student"){ echo date('Y-m-d', strtotime('-5 years'));} else{echo date('Y-m-d', strtotime('-10 years'));}?>">
        </div>
       
    </div>

    <div class="row">
        <div class="form-group clearfix col-md-6">
            <label for="valid_passport_person"> Passeport Valide :</label>
            <?= $this->generateRadioFromConstantArray(PASSPORT, 'valid_passport_person',$personn->valid_passport_person); ?>
        </div>
        <div class="form-group col-md-6" id="country" >
            <label>Pays visités</label>
            <select class="select2" multiple="multiple" data-placeholder="Sélectionner " style="width: 100%;" id="id_country" name="id_country[]">
            
            <?= $this->generateOptionsMultiple($allcountry, 'id_country', 'country',$countrys); ?>
            </select>
        </div>
       
    </div>

    <div class="form-group">
        <div class="progress d-none">
            <div class="progress-bar" style="width:0%">0%</div>
        </div>
    </div>

    <input type="hidden" name="id_person" value="<?= $personn->id_person ?>">
    <input type="hidden" name="v_email_person" id="v_email_person" value="<?= $personn->email_person ?>">
    <input type="hidden" name="v_nif_or_cin_person" id="v_nif_or_cin_person" value="<?= $personn->nif_or_cin_person ?>">
