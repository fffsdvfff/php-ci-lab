<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Group;
use App\Models\StudentProfile;
use App\Models\Submission;
use App\Models\TeacherProfile;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $groups = Group::factory()->count(5)->create();
        $types = AssignmentType::factory()->count(5)->create();
        $teachers = TeacherProfile::factory()->count(3)->create();

        foreach ($groups as $group) {
            StudentProfile::factory()->count(5)->create([
                'group_id' => $group->id,
            ]);
        }

        foreach ($teachers as $teacher) {
            $course = Course::factory()->create([
                'teacher_id' => $teacher->id,
            ]);

            $course->groups()->attach($groups->random(2)->pluck('id'));

            foreach ($course->groups as $group) {
                $assignments = Assignment::factory()->count(4)->create([
                    'course_id' => $course->id,
                    'group_id' => $group->id,
                    'type_id' => $types->random()->id,
                ]);

                foreach ($assignments as $assignment) {
                    $submission = Submission::factory()->create([
                        'assignment_id' => $assignment->id,
                        'student_id' => $group->students()->inRandomOrder()->first()->id,
                        'status' => 'graded',
                    ]);

                    Grade::factory()->create([
                        'submission_id' => $submission->id,
                        'teacher_id' => $teacher->id,
                    ]);
                }
            }
        }
    }
}
