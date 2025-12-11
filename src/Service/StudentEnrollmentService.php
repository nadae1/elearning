<?php

namespace App\Service;

use App\Entity\Course;
use App\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;

class StudentEnrollmentService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function enroll(Student $student, Course $course): void
    {
        $course->addStudent($student);
        $this->em->persist($course);
        $this->em->flush();
    }
}
