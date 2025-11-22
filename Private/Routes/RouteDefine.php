<?php

namespace App\Routes;

use AltoRouter;

abstract class RouteDefine
{
    protected AltoRouter $router;

    public function __construct(AltoRouter $router)
    {
        $this->router = $router;
    }

    public function defineRoutes(): void
    {
        // home
        $home = new RouteHome($this->router);
        $home->define();
        //program
        $program = new RouteProgram($this->router);
        $program->define();

        //course
        $course = new RouteCourse($this->router);
        $course->define();

        $academic = new RouteAcademic($this->router);
        $academic->define();

        //person
        $person = new RoutePerson($this->router);
        $person->define();

        //teacher
        $teacher = new RouteTeacher($this->router);
        $teacher->define();

        //schedule
        $schedule = new RouteSchedule($this->router);
        $schedule->define();

        //About
        $about = new RouteAbout($this->router);
        $about->define();

        //employee
        $employee = new RouteEmployee($this->router);
        $employee->define();

        //student
        $student = new RouteStudent($this->router);
        $student->define();

        //skill
        $skill = new RouteSkill($this->router);
        $skill->define();

        //user
        $user = new RouteUser($this->router);
        $user->define();
    }
}
