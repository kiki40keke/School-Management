<?php
namespace App\Routes;

use AltoRouter;

class RouteProgram {
    private $router;

    public function __construct(AltoRouter $router) {
        $this->router = $router;
    }

    public function define() {
        //variantprogram
        $this->router->map('GET', '/admin/program/variation', 'VariationTrainingC#allVariation','admin-variation');
        $this->router->map('POST', '/admin/program/variation/time/add', 'VariationTrainingC#insertTime','insert-time');
        $this->router->map('POST', '/admin/program/variation/time/check', 'VariationTrainingC#checkTime','check-time');
        $this->router->map('POST', '/admin/program/variation/time/update', 'VariationTrainingC#updateTime','update-time');
        $this->router->map('POST', '/admin/program/variation/time/delete', 'VariationTrainingC#deleteTime','delete-time');
        $this->router->map('POST', '/admin/program/variation/type/add', 'VariationTrainingC#insertType','insert-type');
        $this->router->map('POST', '/admin/program/variation/type/check', 'VariationTrainingC#checkType','check-type');
        $this->router->map('POST', '/admin/program/variation/type/update', 'VariationTrainingC#updateType','update-type');
        $this->router->map('POST', '/admin/program/variation/type/delete', 'VariationTrainingC#deleteType','delete-type');

        //program
        $this->router->map('GET', '/admin/program', 'ProgramC#listAdminProgram','admin-program');
        $this->router->map('GET', '/program', 'ProgramC#viewClientPogram','client-program');
        $this->router->map('GET', '/admin/program/single/[*:id_program]','ProgramC#programAdminSingle','admin-program-single');
        $this->router->map('GET', '/program/single/[*:id_program]','ProgramC#viewClientProgramSingle','client-program-single');
        $this->router->map('POST', '/admin/program/add', 'ProgramC#saveProgram','insert-program');
        $this->router->map('POST', '/admin/program/check', 'ProgramC#checkProgram','check-program');
        $this->router->map('POST', '/admin/program/update', 'ProgramC#updateProgram','update-program');
        $this->router->map('POST', '/admin/program/delete', 'ProgramC#deleteProgram','delete-program');

        // session
        $this->router->map('POST', '/admin/program/session/add', 'ProgramC#incrementSession','insert-program-session');
        $this->router->map('POST', '/admin/program/session/delete', 'ProgramC#decrementSession','delete-program-session');

        //program fee
        $this->router->map('GET', '/admin/program/fee', 'ProgramC#listFee','admin-program-fee');
        $this->router->map('POST', '/admin/program/fee/search', 'ProgramC#searchFee','search-fee');
        $this->router->map('POST', '/admin/program/fee/add', 'ProgramC#saveFee','insert-fee');
        $this->router->map('POST', '/admin/program/fee/check', 'ProgramC#checkFee','check-fee');
        $this->router->map('POST', '/admin/program/fee/update', 'ProgramC#updateFee','update-fee');
        $this->router->map('POST', '/admin/program/fee/delete', 'ProgramC#deleteFee','delete-fee');
    }
}