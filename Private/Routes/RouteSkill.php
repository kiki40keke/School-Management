<?php
namespace App\Routes;

use AltoRouter;

class RouteSkill {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define(){
        //award
        $this->router->map('GET', '/admin/award', 'AwardC#listAllAward','admin-awards');
        $this->router->map('POST','/admin/award/check', 'AwardC#checkAward','check-award');
        $this->router->map('POST','/admin/award/check/criteria', 'AwardC#searchAwardByCriteria','check-award-critearia');
        $this->router->map('POST','/admin/award/check/code', 'AwardC#searchAwardByCode','check-award-code');
        $this->router->map('POST','/admin/award/add', 'AwardC#insertAward','add-award');
        $this->router->map('POST','/admin/award/delete', 'AwardC#deleteAward','delete-award');

        //evaluation
        $this->router->map('GET', '/admin/evaluation', 'EvaluationC#singleAward','admin-evaluation');
        $this->router->map('GET', '/admin/award/single/[*:id_awards]', 'EvaluationC#singleAward','admin-award-single');
        $this->router->map('POST','/admin/evaluation/check', 'EvaluationC#searchEvaluationByCode','check-evaluation-code');
        $this->router->map('POST','/admin/evaluation/add', 'EvaluationC#insertEvaluation','add-evaluation');
        $this->router->map('POST','/admin/evaluation/delete', 'EvaluationC#deleteEvaluation','delete-evaluation');

        //rating
        $this->router->map('GET', '/admin/rating', 'RatingC#singleEvaluation','admin-rating');
        $this->router->map('GET', '/admin/evaluation/single/[*:id_evaluation]', 'RatingC#singleEvaluation','admin-evaluation-single');
        $this->router->map('POST','/admin/rating/manage', 'RatingC#manageRating','manage-rating');
        $this->router->map('POST','/admin/rating/delete', 'RatingC#deleteRating','delete-rating');

        //report
        $this->router->map('GET', '/admin/report/single', 'ReportC#viewSingleReport','admin-report-single');
        $this->router->map('GET', '/admin/report/group', 'ReportC#viewGroupReport','admin-report-group');
        $this->router->map('POST','/admin/report/affiliation/check', 'ReportC#checkReportSingle','check-report');
        $this->router->map('POST','/admin/report/view/single', 'ReportC#reportSingle','view-report-single');
        $this->router->map('POST','/admin/report/view/group', 'ReportC#reportGroup','view-report-group');
        $this->router->map('POST','/admin/report/single/generate', 'ReportC#generatePdfReportSingle','generate-report-single');
        $this->router->map('POST','/admin/report/group/generate', 'ReportC#generatePdfreportGroup','generate-report-group');
    }
}