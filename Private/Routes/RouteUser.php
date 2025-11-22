<?php

namespace App\Routes;

use AltoRouter;
use Exception;

class RouteUser
{
    private AltoRouter $router;

    public function __construct(AltoRouter $router)
    {
        $this->router = $router;
    }

    /**
     * @throws Exception
     */
    public function define(): void
    {
        //register
        $this->router->map('GET', '/admin/register', 'UserC#viewRegister', 'admin-register');
        $this->router->map('POST', '/admin/register/email/check', 'UserC#checkRegister', 'check-register');
        $this->router->map('POST', '/admin/register/code/check', 'UserC#checkCodeRegister', 'check-register-code');
        $this->router->map('POST', '/admin/register/add', 'UserC#addRegister', 'add-register');
        $this->router->map('POST', '/admin/register/delete', 'UserC#deleteRegister', 'delete-register');

        //user

        $this->router->map('GET', '/auth/admin/register', 'UserC#viewAuthRegister', 'admin-auth');
        $this->router->map('GET', '/auth/admin/login', 'UserC#viewAuthUser', 'admin-login');
        $this->router->map('GET', '/auth/admin/forgot', 'UserC#viewForgotPassord', 'admin-forgot');
        $this->router->map('POST', '/admin/user/pseudo/check', 'UserC#checkPseudo', 'check-pseudo');
        $this->router->map('POST', '/admin/user/password/check', 'UserC#checkPass', 'check-password');
        $this->router->map('POST', '/admin/user/email/check', 'UserC#checkMailUser', 'check-email-user');
        $this->router->map('POST', '/admin/user/password/verif', 'UserC#verifPass', 'verif-password');
        $this->router->map('POST', '/admin/user/login', 'UserC#loginUser', 'login-user');
        $this->router->map('GET', '/admin/user/logout', 'UserC#logoutUser', 'logout-user');
        $this->router->map('POST', '/admin/user/add', 'UserC#addUser', 'add-user');
        $this->router->map('POST', '/admin/user/code/reset', 'UserC#sendCodeForget', 'reset-user');
        $this->router->map('POST', '/admin/user/code/reset/check', 'UserC#verifConfirmCode', 'check-reset-user');
        $this->router->map('GET', '/admin/user/update', 'UserC#viewUpdateUser', 'admin-user');
        $this->router->map('POST', '/admin/user/pseudo/update', 'UserC#updatePseudo', 'update-user-pseudo');
        $this->router->map('POST', '/admin/user/password/update', 'UserC#updatePassword', 'update-user-password');
        $this->router->map('POST', '/admin/user/password/update/reset', 'UserC#resetPassword', 'reset-user-password');


        $this->router->map('GET', '/admin/user', 'UserC#viewAllUser', 'admin-all-user');
        $this->router->map('GET', '/admin/user/single/[*:id_user]', 'UserC#showSingleUser', 'admin-user-single');
        $this->router->map('POST', '/admin/user/delete', 'UserC#deleteRegister', 'delete-user');
        $this->router->map('POST', '/admin/user/statut', 'UserC#updateStatutUser', 'update-user-statut');
        $this->router->map('POST', '/admin/user/permission/check', 'UserC#checkPermissionUser', 'chek-user-permission');
        $this->router->map('POST', '/admin/user/permission/add', 'UserC#addPermissionUser', 'add-user-permission');
        $this->router->map('POST', '/admin/user/permission/edit', 'UserC#editPermissionUser', 'edit-user-permission');
        $this->router->map('POST', '/admin/user/permission/delete', 'UserC#deletePermissionUser', 'delete-user-permission');

    }
}
