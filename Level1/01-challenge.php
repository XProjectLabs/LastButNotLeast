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

abstract class Person
{
    protected string $name;
    protected int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    abstract public function getRole(): string;

    public function __toString(): string
    {
        return $this->name . " (" . $this->age . " years old)";
    }
}

class Teacher extends Person
{
    public function getRole(): string
    {
        return "Teacher";
    }
}

class Student extends Person
{
    public function getRole(): string
    {
        return "Student";
    }
}

class School
{
    private string $name;

    private array $teachers = [];
    private array $students = [];

    private static int $nbrSchools = 0;

    public function __construct(string $name)
    {
        $this->name = $name;
        self::$nbrSchools++;
    }

    public function addTeacher(Teacher $teacher): void
    {
        $this->teachers[] = $teacher;
    }

    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }

    public function removeTeacher(string $teacherName): void
    {
        foreach ($this->teachers as $key => $teacher) {
            if ($teacher->getName() === $teacherName) {
                unset($this->teachers[$key]);
                break;
            }
        }
    }

    public function removeStudent(string $studentName): void
    {
        foreach ($this->students as $key => $student) {
            if ($student->getName() === $studentName) {
                unset($this->students[$key]);
                break;
            }
        }
    }

    public function getTeachers(): array
    {
        return $this->teachers;
    }

    public function getStudents(): array
    {
        return $this->students;
    }

    public static function getNbrSchools(): int
    {
        return self::$nbrSchools;
    }

    public function getAverageTeacherAge(): float
    {
        $total = 0;

        foreach ($this->teachers as $teacher) {
            $total += $teacher->getAge();
        }

        if (count($this->teachers) == 0) {
            return 0;
        }

        return $total / count($this->teachers);
    }

    public function getAverageStudentAge(): float
    {
        $total = 0;

        foreach ($this->students as $student) {
            $total += $student->getAge();
        }

        if (count($this->students) == 0) {
            return 0;
        }

        return $total / count($this->students);
    }

    public function getAveragePersonAge(): float
    {
        $total = 0;
        $count = 0;

        foreach ($this->teachers as $teacher) {
            $total += $teacher->getAge();
            $count++;
        }

        foreach ($this->students as $student) {
            $total += $student->getAge();
            $count++;
        }

        if ($count == 0) {
            return 0;
        }

        return $total / $count;
    }

    public function __toString(): string
    {
        return "School : " . $this->name;
    }
}

$school = new School("YouCode");

$school->addTeacher(new Teacher("Ahmed", 40));
$school->addTeacher(new Teacher("Saara", 35));

$school->addStudent(new Student("Ali", 18));
$school->addStudent(new Student("Yassine", 20));

echo $school->getAverageTeacherAge();
echo "\n";

echo $school->getAverageStudentAge();
echo "\n";

echo $school->getAveragePersonAge();
echo "\n";

echo School::getNbrSchools();





