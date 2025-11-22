<?php
namespace App\Controllers;

use App\Lib\GeneratePdf;
use App\Models\Award;
use App\Models\Course;
use App\Models\Program;
use App\Models\Session;
use App\Models\Student;
use App\Models\Evaluation;

class ReportC extends EvaluationC{
    //get
    public function viewSingleReport(): void
    {
        $programRepository=new Program($this->getDB());
        $allprogram=$programRepository->findAllProgram();

        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();
        $allvacation=$sessionRepository->listVacation();

         $this->view('admin.reportIndiviual',compact('allprogram','allsession','allvacation'));
    }

    public function viewGroupReport()
    {
        $programRepository=new Program($this->getDB());
        $allprogram=$programRepository->findAllProgram();

        $sessionRepository=new Session($this->getDB());
        $allsession=$sessionRepository->findAllSession();
        $allvacation=$sessionRepository->listVacation();

        $this->view('admin.reportGroup',compact('allprogram','allsession','allvacation'));
    }


    //post
    function checkReportSingle()
    {
        $errorMSG = "";

        $errorMSG= $this->verifAffiliation_student($errorMSG);

        if(!empty($errorMSG)){
            echo json_encode(['code'=>404, 'msg'=>$errorMSG]);
        }
        else{
            $listSession=$this->listAllSessionByProgram($_POST["id_program"]);

            $listStudent=$this->listAllAffiliationStudentByGroup($_POST["id_program"],$_POST["id_group_session"]);
            echo json_encode(['code'=>0, 'listSession'=>$listSession,'listStudent'=>$listStudent]);
        }

    }
    
    function verifAffiliation_student($errorMSG){

        if (empty($_POST["id_program"])) {
            $errorMSG .= "<li>Sélectionner un programme</li>";
        }
    
        if (empty($_POST["id_group_session"])) {
            $errorMSG .= "<li>Sélectionner un groupe</li>";
        }
    
        if (!empty($_POST["id_program"])  && !empty($_POST["id_group_session"])) {
            $errorMSG .=$this->checkExistAffiliation_student($_POST["id_program"],$_POST["id_group_session"]);
        }
    
        return $errorMSG;
    
    }

    function checkExistAffiliation_student($id_program,$id_group_session)
    {
        $studentRepository=new Student($this->getDB());
        $verif= $studentRepository->countStudentAffiliationBygroup($id_program,$id_group_session);

        if($verif==0){
            return  "<li>aucun étudiant n'est affecté selon vos critères de sélection</li>";
        }
        else{
            return "";
        }
    }

    function reportSingle(){
        $errorMSG = "";
    
        $errorMSG= $this->verifReportSingle($errorMSG);
    
        if(!empty($errorMSG)){
            echo json_encode(['code'=>404, 'msg'=>$errorMSG]);
        }
        else{
            $infoReport='';
            $infoMention='';
            $infoStudent=$this->ViewHtmlStudentAssignationSingle($_POST["id_student"],$_POST["id_program"],$_POST["id_group_session"],$_POST["id_session_program"]);
            if($_POST["type_evaluation"]=='Intra' || $_POST["type_evaluation"]=='Final'){
                $infoReport=$this->ViewHtmlReportSingleEvaluation($_POST["id_session_program"],$_POST["id_group_session"],$_POST["type_evaluation"],$_POST["id_student"]);
                $infoMention=$this->ViewHtmlReportSingleEvaluationTotal($_POST["id_session_program"],$_POST["id_group_session"],$_POST["type_evaluation"],$_POST["id_student"]);
            }
            else  if($_POST["type_evaluation"]=='Palmarès'){
                $infoReport=$this->ViewHtmlReportSingleAward($_POST["id_session_program"],$_POST["id_group_session"],$_POST["id_student"]);
                $infoMention=$this->ViewHtmlReportSingleAwardTotal($_POST["id_session_program"],$_POST["id_group_session"],$_POST["id_student"]);
            }
            else  if($_POST["type_evaluation"]=='Bulletin'){
                $infoReport=$this->ViewHtmlReportSingle($_POST["id_session_program"],$_POST["id_group_session"],$_POST["id_student"]);
                $infoMention=$this->ViewHtmlReportSingleAwardTotal($_POST["id_session_program"],$_POST["id_group_session"],$_POST["id_student"]);
            }
           
            echo json_encode(['code'=>0, 'infoStudent'=>$infoStudent,'infoReport'=>$infoReport,'infoMention'=>$infoMention]);
        }
    }

    function reportGroup(){
        $errorMSG = "";
    
        $errorMSG= $this->verifReportGroup($errorMSG);
    
        if(!empty($errorMSG))
        {
            echo json_encode(['code'=>404, 'msg'=>$errorMSG]);
        }
        else
        {
            $infoStudent=$this->ViewHtmlStudentAssignationGroup($_POST["id_program"],$_POST["id_group_session"],$_POST["id_session_program"],$_POST["type_evaluation"]);
            if($_POST["type_evaluation"]=='Intra' || $_POST["type_evaluation"]=='Final'){
                $infoReport=  $this->ViewHtmlReportGroupEvaluation($_POST["id_program"],$_POST["id_session_program"],$_POST["id_group_session"],$_POST["type_evaluation"]);
            }
            else{
                $infoReport=  $this->ViewHtmlReportGroupAward($_POST["id_program"],$_POST["id_session_program"],$_POST["id_group_session"]);
            }
    
            echo json_encode(['code'=>0,'infoStudent'=>$infoStudent,'infoReport'=>$infoReport]);
        }
    }

    function verifReportSingle($errorMSG){

        if (empty($_POST["id_session_program"])) {
            $errorMSG .= "<li>Sélectionner une session</li>";
        }
    
        if (empty($_POST["id_student"])) {
            $errorMSG .= "<li>Sélectionner un étudiant</li>";
        }
    
        if (empty($_POST["type_evaluation"])) {
            $errorMSG .= "<li>Sélectionner un type d'évaluation</li>";
        }

        return $errorMSG;
    }

    function verifReportGroup($errorMSG){

        if (empty($_POST["id_session_program"])) {
            $errorMSG .= "<li>Sélectionner une session</li>";
        }
    
        if (empty($_POST["type_evaluation"])) {
            $errorMSG .= "<li>Sélectionner un type d'évaluation</li>";
        }
    
    
        return $errorMSG;
    }

    function searchAffiliationSingle($id_student,$id_program,$id_group_session)
    {
        $studentRepository=new Student($this->getDB());
         return $studentRepository->findStudentByaffiliation($id_student,$id_program,$id_group_session);
    }

    function searchAffiliationGroup($id_program,$id_group_session)
    {
        $studentRepository=new Student($this->getDB());
        return $studentRepository->findAffiliationByGroup($id_program,$id_group_session);
    }

    function searchNumberSession($id_session_program)
    {
        $programRepository=new Program($this->getDB());
        $session=$programRepository->findSessionProgrambyID($id_session_program);
    
        if($session==null)
        {
            $number_session_program=''; 
        }
        else{
            $number_session_program=$session->number_session_program;
        }
    
        return  $number_session_program;
    }

    function ListReportSingleEvaluation($id_session_program,$id_group_session,$type_evaluation,$id_student){
        $courseRepository=new Course($this->getDB());
        $allcourse=$courseRepository->findAllCourseBySessionProgram($id_session_program);
        $student = [];
    
        $awardRepository=new Award($this->getDB());
        $evaluationRepository=new Evaluation($this->getDB());
    
        $ratingCount = 0;
        $ratingSum = 0;
     
    
        foreach($allcourse as $course){
            $name_course=$course->name_course;
            $id_course_program=$course->id_course_program;
    
            $award=$awardRepository->findAwardByCourseGroup($id_course_program,$id_group_session);
            if($award!=null){
                $id_awards=$award->id_awards;
    
                $rating = $evaluationRepository->findRatingByEvaluation($id_awards,$type_evaluation,$id_student);
    
                
    
                if ($rating !== null) {
                
                    $ratingSum += $rating->value_rating;
                }
    
                $ratingCount++;
    
                $student[] = [
                    'name_course' => $name_course,
                    'rating' => ($rating !== null) ? $rating->value_rating : '-',
                    'ratingSum' => $ratingSum,
                    'ratingCount' => $ratingCount,
                ];
            }
            else{
                $ratingCount++;
    
                $student[] = [
                    'name_course' => $name_course,
                    'rating' => '-',
                    'ratingSum' => $ratingSum,
                    'ratingCount' => $ratingCount,
                ];
            }
    
        }
    
        return $student;
    
    }

    function ListReportSingleAward($id_session_program,$id_group_session,$id_student){
        $courseRepository=new Course($this->getDB());
        $allcourse=$courseRepository->findAllCourseBySessionProgram($id_session_program);
        $student = [];
    
        $awardRepository=new Award($this->getDB());

        $ratingCount = 0;
            $ratingSum = 0;
     
    
        foreach($allcourse as $course){
            $ratingCount++;
            $name_course=$course->name_course;
            $id_course_program=$course->id_course_program;
    
            $award=$awardRepository->findAwardByCourseGroup($id_course_program,$id_group_session);
    
            if($award!=null){
                $id_awards=$award->id_awards;
                $studentRatings = $this->calculateStudentRatings($id_awards, $id_student);

                if($studentRatings['ratingTotal']!='-'){
                    $ratingSum += $studentRatings['ratingTotal'];
                }
                    
    
                $student[] = [
                    'name_course' => $name_course,
                    'ratingIntra' => $studentRatings['ratingIntraExamen'],
                    'ratingFinal' => $studentRatings['ratingFinalExamen'],
                    'ratingTotal' => $studentRatings['ratingTotal'],
                    'ratingSum' => $ratingSum,
                    'ratingCount' => $ratingCount,
                ];
            }
            else{
                $student[] = [
                    'name_course' => $name_course,
                    'ratingIntra' =>  '-',
                    'ratingFinal' => '-',
                    'ratingTotal' => '-',
                    'ratingSum' => $ratingSum,
                    'ratingCount' => $ratingCount,
                ];
    
            }
    
        }
    
        return $student;
    
    }

    function listAllSessionByProgram($id_program){
        $programRepository=new Program($this->getDB());
        $allsession=$programRepository->listSessionByProgram($id_program);
            $list='<option  value="">Sélectionner une session</option>';
        foreach($allsession as $session){
            $list.='<option value="'.$session->id_session_program.'"> Session '.$session->number_session_program.'</option>';
            
        }
    
        return $list;
    
    }

    function listAllAffiliationStudentByGroup($id_program,$id_group_session){
        $studentRepository = new Student($this->getDB());
        $allstudent= $studentRepository->findAllAffiliationStudentByGroup($id_program,$id_group_session);
    
        $list='<option  value="">-- Sélectionner un étudiant --</option>';
        foreach($allstudent as $student){
            $list.='<option value="'.$student->id_student.'">'.$student->student_name.' ('.$student->id_student.')'.'</option>';
            
        }
    
        return $list;
    }

    function ListReportGroupEvaluation($id_program, $id_session_program, $id_group_session, $type_evaluation)
    {
        $studentRepository = new Student($this->getDB());
        $allstudent = $studentRepository->findAllAffiliationStudentByGroup($id_program, $id_group_session);
        $students = [];
    
        foreach ($allstudent as $student) {
            $id_student = $student->id_student;
            $student_name = $student->student_name;
    
            $singleStudent = $this->ListReportSingleEvaluation($id_session_program, $id_group_session, $type_evaluation, $id_student);
    
            $name_courseStudent = [];
    
            foreach ($singleStudent as $singleEvaluation) {
                $name_course = $singleEvaluation['name_course'];
                $rating = $singleEvaluation['rating'];
    
                $name_courseStudent[] = [
                    'name_course' => $name_course,
                    'rating' => $rating,
                ];
            }


            $student = $this->getStudents($id_student, $student_name, $name_courseStudent, $singleStudent);
            $students[] = [
                'id_student' => $student['id_student'],
                'student_name' => $student['student_name'],
                'name_courseStudent' => $student['name_courseStudent'],
                'ratingSum' => $student['ratingSum'],
                'ratingAverage' => $student['ratingAverage'],
                'mentions' => $student['mentions'],
            ];

        }

        
   
      
    
        return $students;
    }

    

    function ListReportGroupAward($id_program, $id_session_program, $id_group_session)
    {
        $studentRepository = new Student($this->getDB());
        $allstudent = $studentRepository->findAllAffiliationStudentByGroup($id_program, $id_group_session);
        $students = [];

        foreach ($allstudent as $student) {
            $id_student = $student->id_student;
            $student_name = $student->student_name;

            $singleStudent = $this->ListReportSingleAward($id_session_program,$id_group_session,$id_student);

            $name_courseStudent = [];

            foreach ($singleStudent as $singleEvaluation) {
                $name_course = $singleEvaluation['name_course'];
                $ratingTotals= $singleEvaluation['ratingTotal'];

                $name_courseStudent[] = [
                    'name_course' => $name_course,
                    'ratingTotals' => $ratingTotals,
                ];
            }


            $student = $this->getStudents($id_student, $student_name, $name_courseStudent, $singleStudent);
            $students[] = [
                'id_student' => $student['id_student'],
                'student_name' => $student['student_name'],
                'name_courseStudent' => $student['name_courseStudent'],
                'ratingSum' => $student['ratingSum'],
                'ratingAverage' => $student['ratingAverage'],
                'mentions' => $student['mentions'],
            ];
        }

        return $students;
    }

    function ViewHtmlStudentAssignationSingle($id_student,$id_program,$id_group_session,$id_session_program){
   
        $student=$this->searchAffiliationSingle($id_student,$id_program,$id_group_session);
        if($student==null)
        {
            return '';
        }
        else
        {
            
            $number_session_program=$this->searchNumberSession($id_session_program);
            $id_student=$student->id_student;
            $student_name=$student->student_name;
            $name_program=$student->name_program;
            $start_session=$student->start_session;
            $name_vaction=$student->name_vaction;
            $group_session_number=$student->group_session_number;

            $info = '<dt class="col-sm-6">Code</dt> <dd class="col-sm-6">' . $id_student . '</dd>';
            $info.='<dt class="col-sm-6">Nom</dt> <dd class="col-sm-6">'.$student_name.'</dd>';
            $info.='<dt class="col-sm-6">Programme</dt> <dd class="col-sm-6">'.$name_program.'</dd>';
            $info.='<dt class="col-sm-6">Session</dt> <dd class="col-sm-6">'.$number_session_program.'</dd>';
            $info.='<dt class="col-sm-6">Promotion</dt> <dd class="col-sm-6">'.$start_session.'</dd>';
            $info.='<dt class="col-sm-6">Vacation</dt> <dd class="col-sm-6">'.$name_vaction.'</dd>';
            $info.='<dt class="col-sm-6">Groupe</dt> <dd class="col-sm-6">'.$group_session_number.'</dd>';
    
            return $info;
        }
    }

    function ViewHtmlStudentAssignationGroup($id_program,$id_group_session,$id_session_program,$type_evaluation){
   
        $student=$this->searchAffiliationGroup($id_program,$id_group_session);
        if($student==null)
        {
            return '';
        }
        else
        {
            
            $number_session_program=$this->searchNumberSession($id_session_program);
            $name_program=$student->name_program;
            $start_session=$student->start_session;
            $name_vaction=$student->name_vaction;
            $group_session_number=$student->group_session_number;
    
            $info='';
    
            if($type_evaluation=='Intra'){
                $info.='<h3>Résultat des Examens-Intra</h3>';
            }
            else if($type_evaluation=='Final'){
                $info.='<h3>Résultat des Examens-Final</h3>';
            }
            else if($type_evaluation=='Bulletin'){
                $info.='<h3>Résultat de Bulletin</h3>';
            }
            
            $info.='<h3>Promotion : '.$start_session.'</h3>';
            $info.='<h3>Options : '.$name_program.' Session : '.$number_session_program.' </h3>';
            $info.='<h3>Vacation : '.$name_vaction.' Groupe : '.$group_session_number.' </h3>';
            return $info;
        }
    }

    function ViewHtmlReportSingleEvaluation($id_session_program,$id_group_session,$type_evaluation,$id_student){

        $students=$this->ListReportSingleEvaluation($id_session_program,$id_group_session,$type_evaluation,$id_student);

        $report = '<table class="table table-bordered table-responsive">';
    
        $report.='<thead>
        <tr>
          <th>Matières</th>
          <th>Note sur 100</th>
        </tr>
        </thead>';
    
        $report.='<tbody>';
    
        
       
        foreach($students as $student){
            $report.='<tr>
            <td>'.$student['name_course'].'</td>
            <td class="text-center">'.$student['rating'].'</td>
          </tr>';
        }
    
        $report.='</tbody>';
        $report.='</table>';
    
        return $report;
    
    }

    function ViewHtmlReportSingleAward($id_session_program,$id_group_session,$id_student){

        $students=$this->ListReportSingleAward($id_session_program,$id_group_session,$id_student);

        $report = '<table class="table table-bordered table-responsive">';
    
        $report.='<thead>
        <tr>
          <th>Matières</th>
          <th>Intra sur 100</th>
          <th>Final sur 100</th>
          <th>Resultat sur 100</th>
        </tr>
        </thead>';
    
        $report.='<tbody>';
    
        
       
        foreach($students as $student){
            $report.='<tr>
            <td>'.$student['name_course'].'</td>
            <td class="text-center">'.$student['ratingIntra'].'</td>
            <td class="text-center">'.$student['ratingFinal'].'</td>
            <td class="text-center">'.$student['ratingTotal'].'</td>
    
          </tr>';
        }
    
        $report.='</tbody>';
        $report.='</table>';
    
        return $report;
    
    }

    function ViewHtmlReportSingle($id_session_program,$id_group_session,$id_student){

        $students=$this->ListReportSingleAward($id_session_program,$id_group_session,$id_student);

        $report = '<table class="table table-bordered table-responsive">';
    
        $report.='<thead>
        <tr>
          <th>Matières</th>
          <th>Note sur 100</th>
        </tr>
        </thead>';
    
        $report.='<tbody>';
    
        
       
        foreach($students as $student){
            $report.='<tr>
            <td>'.$student['name_course'].'</td>
            <td class="text-center">'.$student['ratingTotal'].'</td>
    
          </tr>';
        }
    
        $report.='</tbody>';
        $report.='</table>';
    
        return $report;
    
    }

    function ViewHtmlReportSingleEvaluationTotal($id_session_program,$id_group_session,$type_evaluation,$id_student){
        $students=$this->ListReportSingleEvaluation($id_session_program,$id_group_session,$type_evaluation,$id_student);

        return $this->extracted($students);

    }

    function ViewHtmlReportSingleAwardTotal($id_session_program,$id_group_session,$id_student){
        $students=$this->ListReportSingleAward($id_session_program,$id_group_session,$id_student);

        return $this->extracted($students);

    }

    function ViewHtmlReportGroupEvaluation($id_program, $id_session_program, $id_group_session, $type_evaluation)
    {
        $students = $this->ListReportGroupEvaluation($id_program, $id_session_program, $id_group_session, $type_evaluation);
     

        $report=$this->HtmlReportBodyGroupAward($students);

        foreach ($students as $student) {
            $report .= '<tr>';
            $report .= '<td>' . $student['id_student'] . '</td>';
            $report .= '<td>' . $student['student_name'] . '</td>';

            foreach ($student['name_courseStudent'] as $name_courseStudent) {
                $report .= '<td>' . $name_courseStudent['rating'] . '</td>';
            }

            $report .= '<td>' . $student['ratingSum'] . '</td>';
            $report .= '<td>' . $student['ratingAverage'] . '</td>';
            $report .= '<td>' . $student['mentions'] . '</td>';
            $report .= '</tr>';
        }

        $report .= '</tbody>';
        $report .= '</table>';

        return $report;
    }

    private function HtmlReportBodyGroupAward($students) :string{

        $report = '<table class="table table-bordered table-responsive">';
        $report .= '<thead>';
        $report .= '<tr>';
        $report .= '<th>Code</th>';
        $report .= '<th>Nom</th>';

        foreach ($students[0]['name_courseStudent'] as $name_courseStudent) {
            $report .= '<th>' . $name_courseStudent['name_course'] . '</th>';
        }

        $report .= '<th>Total</th>';
        $report .= '<th>Moyenne</th>';
        $report .= '<th>Mentions</th>';

        $report .= '</tr>';
        $report .= '</thead>';

        $report .= '<tbody>';

        return  $report;
    }

    function ViewHtmlReportGroupAward($id_program, $id_session_program, $id_group_session)
    {
        $students = $this->ListReportGroupAward($id_program, $id_session_program, $id_group_session);

        $report=$this->HtmlReportBodyGroupAward($students);

        foreach ($students as $student) {
            $report .= '<tr>';
            $report .= '<td>' . $student['id_student'] . '</td>';
            $report .= '<td>' . $student['student_name'] . '</td>';

            foreach ($student['name_courseStudent'] as $name_courseStudent) {
                $report .= '<td>' . $name_courseStudent['ratingTotals'] . '</td>';
            }

            $report .= '<td>' . $student['ratingSum'] . '</td>';
            $report .= '<td>' . $student['ratingAverage'] . '</td>';
            $report .= '<td>' . $student['mentions'] . '</td>';
            $report .= '</tr>';
        }
        $report .= '</tbody>';
        $report .= '</table>';
        return $report;
    }

    private function mention($ratingAverage):string{
        if($ratingAverage < 60){
            $mention='Très Mauvais';
        }
        else if($ratingAverage < 70){
            $mention='Mauvais';
        }
        else if($ratingAverage < 75){
            $mention='Bien';
        }
        else if($ratingAverage < 85){
            $mention='Très Bien';
        }
        else{
            $mention='Excellent';
        }
    
        return $mention;
    }

    public function generatePdfReportSingle(){
        $id_group_session=$_POST["id_group_session"];
        $id_session_program=$_POST["id_session_program"];
        $id_student=$_POST["id_student"];
        $type_evaluation=$_POST["type_evaluation"];
        $id_program=$_POST["id_program"];

        $student=$this->searchAffiliationSingle($id_student,$id_program,$id_group_session);
        $number_session_program=$this->searchNumberSession($id_session_program);
        $id_student=$student->id_student;
        $student_name=$student->student_name;
        $name_program=$student->name_program;
        $start_session=$student->start_session;
        $name_vaction=$student->name_vaction;
        $group_session_number=$student->group_session_number;

        $reportthead='';

        $report='';


        if($type_evaluation=='Intra' || $type_evaluation=='Final'){
            $students=$this->ListReportSingleEvaluation($id_session_program,$id_group_session,$type_evaluation,$id_student);
            $reportthead.='<th>Matière</th>
                        <th>Note</th>';
            foreach($students as $studen){
                $report.='<tr>
            <td>'.$studen['name_course'].'</td>
            <td>'.$studen['rating'].'</td>
          </tr>';
            }
        }
        else  if($type_evaluation=='Palmarès'){
            $students=$this->ListReportSingleAward($id_session_program,$id_group_session,$id_student);
            $reportthead.=' <th>Matières</th>
              <th>Intra sur 100</th>
              <th>Final sur 100</th>
              <th>Resultat sur 100</th>';

            foreach($students as $studen){
                $report.='<tr>
                <td>'.$studen['name_course'].'</td>
                <td class="text-center">'.$studen['ratingIntra'].'</td>
                <td class="text-center">'.$studen['ratingFinal'].'</td>
                <td class="text-center">'.$studen['ratingTotal'].'</td>
                </tr>';
            }
        }
        else  if($type_evaluation=='Bulletin'){
            $students=$this->ListReportSingleAward($id_session_program,$id_group_session,$id_student);
            $reportthead.='<th>Matière</th>
                        <th>Note</th>';

            foreach($students as $studen){
                $report.='<tr>
            <td>'.$studen['name_course'].'</td>
            <td class="text-center">'.$studen['ratingTotal'].'</td>
    
          </tr>';
            }
        }

        $calculRating=$this->sumRating($students);

      $html= $this->generateHtmlReportSingle($id_student,$student_name,$name_program,$start_session,$group_session_number,$name_vaction,$number_session_program,
          $reportthead,$report,$calculRating['ratingSum'],$calculRating['ratingTotal'],$calculRating['ratingAverage'],$calculRating['mentions'],$type_evaluation);
      $filename='Report'.$type_evaluation.$student_name;
      $orientation='portrait';

        $this->generateReportPdf($html,$filename,$orientation);
    }

    private function sumRating($students) :array{
        foreach($students as $studen){
            $ratingSum=$studen['ratingSum'];
            $ratingCount=$studen['ratingCount'];
        }

        $ratingTotal=$ratingCount*100;
        $ratingAverage=$ratingSum*100/$ratingTotal;

        $ratingAverage = number_format($ratingAverage, 2);

        $mentions=$this->mention($ratingAverage);

        return compact('ratingSum','ratingTotal','ratingAverage','mentions');
    }

    public  function generatePdfreportGroup():void{
        $id_group_session=$_POST["id_group_session"];
        $id_session_program=$_POST["id_session_program"];
        $type_evaluation=$_POST["type_evaluation"];
        $id_program=$_POST["id_program"];
        $student=$this->searchAffiliationGroup($id_program,$id_group_session);
        $number_session_program=$this->searchNumberSession($id_session_program);
        $name_program=$student->name_program;
        $start_session=$student->start_session;
        $name_vaction=$student->name_vaction;
        $group_session_number=$student->group_session_number;

        if($type_evaluation=='Intra' || $type_evaluation=='Final'){
            $report=$this->ViewHtmlReportGroupEvaluation($id_program, $id_session_program, $id_group_session, $type_evaluation);
        }
        else{
            $report=$this->ViewHtmlReportGroupAward($id_program, $id_session_program, $id_group_session);
        }

        $html=$this->generateHtmlReportGroup($name_program,$start_session,$group_session_number,$name_vaction,$number_session_program, $report,$type_evaluation);

        $filename='Report'.$type_evaluation.$name_program.$start_session;
        $orientation='landscape';
        $this->generateReportPdf($html,$filename,$orientation);
    }

    public function generateHtmlReportSingle($id_student,$student_name,$name_program,$start_session,$group_session_number,$name_vaction,$number_session_program,$reportthead,
                                             $report,$ratingSum,$ratingTotal,$ratingAverage,$mentions,$type_evaluation) :string
    {
        return <<<HTML
            <!DOCTYPE html>
            <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>$type_evaluation</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }

            .container {
                max-width: 800px;
                background-color: #fff;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
                display: flex;
                flex-direction: column;
                padding: 20px;
                width: 100%;
            }

            h1 {
                text-align: center;
                color: #333;
            }

            .student-info {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                padding: 10px;
                border-radius: 5px;
                margin: 10px 0;
            }

            .student-info p {
                margin: 0;
            }

            .student-info strong {
                font-weight: bold;
            }

            .result {
                margin-top: 20px;
                align-self: flex-end;
            }

            .result p {
                font-weight: bold;
            }

            .subject-table {
                margin-top: 20px;
            }

            .subject-table table {
                width: 100%;
                border-collapse: collapse;
            }

            .subject-table th, .subject-table td {
                border: 1px solid #333;
                padding: 10px;
                text-align: left;
            }

            .subject-table th {
                background-color: #333;
                color: #fff;
            }

            .subject-table tr:nth-child(even) {
                background-color: #f2f2f2;
            }

        </style>
    </head>
    <body>
        <div class="container">
            <h1>ETA</h1>
            <h1>$type_evaluation Session $group_session_number</h1>

            <div class="student-info">
                <div>
                    <p><strong>Code :</strong> $id_student</p>
                    <p><strong>Nom :</strong> $student_name</p>
                    <p><strong>Programme :</strong> $name_program</p>
                </div>
                <div>
                    <p><strong>Promotion :</strong> $start_session</p>
                    <p><strong>Vacation :</strong> $name_vaction</p>
                    <p><strong>Groupe :</strong> $number_session_program</p>
                </div>
            </div>

            <div class="subject-table">
                <table>
                    <tr>
                        $reportthead
                    </tr>
                   $report
                </table>
            </div>

            <div class="result">
                <p><strong>Total des Notes :</strong> $ratingSum sur $ratingTotal</p>
                <p><strong>Moyenne :</strong> $ratingAverage sur 100</p>
                <p><strong>Mention :</strong> $mentions</p>
            </div>
        </div>
    </body>
</html>
HTML;
    }

    public function generateHtmlReportGroup($name_program,$start_session,$group_session_number,$name_vaction,$number_session_program, $report,$type_evaluation):string
    {
        return <<<HTML
            <!DOCTYPE html>
            <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Bulletin Scolaire</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }

            .container {
                max-width: 80%;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
                display: flex;
                flex-direction: column;
                padding: 20px;
                width: 100%;
            }

            h1 {
                text-align: center;
                color: #333;
            }

            .student-info {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                background-color: #f2f2f2;
                padding: 10px;
                border-radius: 5px;
                margin: 10px 0;
            }

            .student-info p {
                margin: 0;
            }

            .student-info strong {
                font-weight: bold;
            }

            .result {
                margin-top: 20px;
                align-self: flex-end;
            }

            .result p {
                font-weight: bold;
            }

            .subject-table {
                margin-top: 20px;
            }

            .subject-table table {
                width: 100%;
                border-collapse: collapse;
            }

            .subject-table th, .subject-table td {
                border: 1px solid #333;
                padding: 10px;
                text-align: left;
            }

            .subject-table th {
                background-color: #333;
                color: #fff;
            }

            .subject-table tr:nth-child(even) {
                background-color: #f2f2f2;
            }

        </style>
    </head>
    <body>
        <div class="container">
            <h1>ETA</h1>
            <h1>$type_evaluation Session $group_session_number</h1>

            <div class="student-info">
                <div>
                    <p><strong>Programme :</strong> $name_program</p>
                     <p><strong>Promotion :</strong> $start_session</p>
                </div>
                <div>
                    <p><strong>Vacation :</strong> $name_vaction</p>
                    <p><strong>Groupe :</strong> $number_session_program</p>
                </div>
            </div>

            <div class="subject-table">
                    $report
            </div>
        </div>
    </body>
</html>
HTML;
    }


    public function generateReportPdf($html,$filename,$orientation):void{
        $pdf=new GeneratePdf('A4',$orientation);
        $pdf->generatePDF($html,$filename);
    }

    /**
     * @param array $singleStudent
     * @param $id_student
     * @param $student_name
     * @param array $name_courseStudent
     * @param array $students
     * @return array
     */
    public function getStudents($id_student, $student_name, array $name_courseStudent, array $students): array
    {
        $calculRating=$this->sumRating($students);

        $student[] = [
            'id_student' => $id_student,
            'student_name' => $student_name,
            'name_courseStudent' => $name_courseStudent,
            'ratingSum' => $calculRating['ratingSum'],
            'ratingAverage' => $calculRating['ratingAverage'],
            'mentions' => $calculRating['mentions'],
        ];

        $ratingSum= $calculRating['ratingSum'];
        $ratingAverage= $calculRating['ratingAverage'];
        $mentions =$calculRating['mentions'];

        return compact('id_student','student_name','name_courseStudent','ratingSum','ratingAverage','mentions');
    }

    /**
     * @param array $students
     * @return string
     */
    public function extracted(array $students): string
    {
        $calculRating=$this->sumRating($students);

        $report = '<dt class="col-sm-6">Total Notes</dt>';
        $report .= '<dd class="col-sm-6">' . $calculRating['ratingSum'] . ' sur ' . $calculRating['ratingTotal'] . '</dd>';
        $report .= '<dt class="col-sm-6">Moyenne</dt>';
        $report .= ' <dd class="col-sm-6">' . $calculRating['ratingAverage'] . ' sur 100</dd>';
        $report .= '<dt class="col-sm-6">Mention</dt>';
        $report .= '<dd class="col-sm-6">' . $calculRating['mentions'] . '</dd>';

        return $report;
    }
}