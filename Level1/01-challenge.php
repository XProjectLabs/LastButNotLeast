<?php

// Respect :
// - OOP principles, SOLID, DRY
// - protected & public only if needed
// - getters/setters with control access logic
// - construct with type hinting for all the classes
// - toString method for all the classes
//
// 1. Make School
// 2. Make Person abstract with abstract method getRole()
// 3. Make Teacher, Student classes extends Person
// 4. Make School has many Teachers and many Students
// 5. Make School has method addTeacher(), addStudent(), removeTeacher(), removeStudent()
// 6. Make School has method getTeachers(), getStudents()
// 7. Make School class has nbrSchools static property
// 8. Make School class has method getnbrSchools() to get the number of schools
// 9. In School class, make a method to get the average age of all students
// 10. In School class, make a method to get the average age of all teachers
// 11. In School class, make a method to get the average age of all persons

abstract class Person {

    protected string $name;
    protected int $age;
    protected string $role;

    public function __construct(string $name, int $age, string $role)
    {
        $this->name = $name;
        $this->age = $age;
        $this->role = $role;
    }

    public function getName():string
    {
        return $this->name;
    }

    public function getAge():int
    {
        return $this->age;
    }
    public abstract  function getRole(): string; 
}

class Teacher extends Person
{
     public function getRole(): string
     {
        return $this->role;
     }
}

class student extends Person
{
     public function getRole(): string
     {
        return $this->role;
     }
}

 class School {

    public string $name;
    private array $Teachers = [];
    private array $Students = [];
    private static int $nbrSchools = 0;

    public function __construct(string $name)
    {
        $this->name = $name;
        self::$nbrSchools++;
    }

    public function addTeacher(Teacher $teacher)
    {
        $this->Teachers[] = $teacher;
    }

    public function addStuden(Student $student)
    {
        $this->Students[] = $student;
    }

    public function removeTeacher(string $teachertoremove)
    {
        foreach ($this->Teachers as $key => $teacher)
        {
            if($teacher->getName() === $teachertoremove)
            {
                unset($this->Teachers[$key]);
                break;
            }
        }
    }

    public function removeStudent(string $studenttoremove)
    {
        foreach ($this->Students as $key => $student)
        {
            if($student->getName() === $studenttoremove)
            {
                unset($this->Students[$key]);
                break;
            }
        }
    }

    public function getTeachers():array
    {
        return $this->Teachers;
    }

    public function getStudents():array
    {
        return $this->Students;
    }

    public static function getnbrSchools():int
    {
        return self::$nbrSchools;
    }


    public function getAverageStudentAge(): float
    {
        $total = 0;

        foreach ($this->Students as $student)
        {
            $total += $student->getAge();
        }

        return $total / Count($this->Students);
    }

    public function getAverageTeacherAge():float
    {
        $total = 0;

        foreach ($this->Teachers as $teacher)
        {
            $total += $teacher->getAge();
        }

        return $total / count($this->Students);
    }
 }


 $t1 = new Teacher('aziz',24,'teacher');
 $t2 = new Teacher('oussama',25,'teacher');
 $t3 = new Teacher('aziza',24,'teachera');

 $s1 = new student('adma',18,'student');
 $s2= new student('safaa',22,'student');
 $s3= new student('lokas',26,'student');

 $school = new School('youcode');
 $school->addStuden($s1);
 $school->addStuden($s2);
 $school->addStuden($s3);

 $school->addTeacher($t1);
 $school->addTeacher($t2);
 $school->addTeacher($t3);


print_r($school->getStudents());
print_r($school->getTeachers());
$school->removeStudent('adma');
print_r($school->getStudents());
echo $school->getAverageStudentAge();
echo "\n";
echo $school->getAverageTeacherAge();
echo "\n";
echo $school::getnbrSchools();


